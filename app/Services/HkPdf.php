<?php
namespace App\Services;

/**
 * HOTELKU - pembuat PDF sederhana (tanpa library eksternal).
 * Dipakai oleh invoice_unduh.php (use case: Mengunduh Invoice).
 *
 * Koordinat memakai satuan poin dengan titik (0,0) di KIRI ATAS halaman,
 * ukuran halaman A4 (595.28 x 841.89).
 *
 * Font bawaan PDF: 1 = Helvetica, 2 = Helvetica-Bold,
 *                  3 = Courier,   4 = Courier-Bold.
 */

class HkPdf
{
    const LEBAR = 595.28;
    const TINGGI = 841.89;

    private static $lebarHelvetica = [
        278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278, 278,
        556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584, 584, 556,
        1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556, 833, 722, 778,
        667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278, 278, 278, 469, 556,
        333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222, 500, 222, 833, 556, 556,
        556, 556, 333, 500, 278, 556, 500, 722, 500, 500, 500, 334, 260, 334, 584,
    ];

    private $halaman = [];
    private $isi = '';

    /** Ubah teks UTF-8 menjadi byte Windows-1252 yang aman untuk PDF. */
    public static function bersih($teks)
    {
        $teks = (string) $teks;
        $teks = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $teks);
        $teks = str_replace(["\r", "\n", "\t"], ' ', $teks);

        $hasil = false;
        if (function_exists('iconv')) {
            $hasil = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $teks);
        }
        if ($hasil === false && function_exists('mb_convert_encoding')) {
            $hasil = @mb_convert_encoding($teks, 'Windows-1252', 'UTF-8');
        }
        if ($hasil === false || $hasil === null) {
            $hasil = preg_replace('/[^\x20-\x7E]/', '?', $teks);
        }

        return $hasil;
    }

    /** Lebar teks Helvetica reguler dalam poin. */
    public static function lebarTeks($teks, $ukuran)
    {
        $teks = self::bersih($teks);
        $total = 0;
        $panjang = strlen($teks);

        for ($i = 0; $i < $panjang; $i++) {
            $kode = ord($teks[$i]);
            $total += ($kode >= 32 && $kode <= 126)
                ? self::$lebarHelvetica[$kode - 32]
                : 556;
        }

        return $total * $ukuran / 1000;
    }

    /** Pecah teks menjadi beberapa baris agar muat dalam lebar tertentu. */
    public static function bungkus($teks, $ukuran, $lebarMaks)
    {
        $kata = preg_split('/\s+/', trim((string) $teks));
        $baris = [];
        $saatIni = '';

        foreach ($kata as $k) {
            $coba = $saatIni === '' ? $k : $saatIni . ' ' . $k;

            if ($saatIni !== '' && self::lebarTeks($coba, $ukuran) > $lebarMaks) {
                $baris[] = $saatIni;
                $saatIni = $k;
            } else {
                $saatIni = $coba;
            }
        }

        if ($saatIni !== '') {
            $baris[] = $saatIni;
        }

        return $baris === [] ? [''] : $baris;
    }

    private static function angka($nilai)
    {
        return sprintf('%.2F', $nilai);
    }

    private static function escape($teks)
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $teks);
    }

    public function halamanBaru()
    {
        $this->halaman[] = $this->isi;
        $this->isi = '';
    }

    /** Warna isi (nilai 0-255). */
    public function warnaIsi($r, $g, $b)
    {
        $this->isi .= self::angka($r / 255) . ' ' . self::angka($g / 255) . ' '
            . self::angka($b / 255) . " rg\n";
    }

    /** Warna garis (nilai 0-255). */
    public function warnaGaris($r, $g, $b)
    {
        $this->isi .= self::angka($r / 255) . ' ' . self::angka($g / 255) . ' '
            . self::angka($b / 255) . " RG\n";
    }

    /** Kotak terisi. $x,$y = pojok kiri atas. */
    public function kotak($x, $y, $lebar, $tinggi)
    {
        $yBawah = self::TINGGI - $y - $tinggi;
        $this->isi .= self::angka($x) . ' ' . self::angka($yBawah) . ' '
            . self::angka($lebar) . ' ' . self::angka($tinggi) . " re f\n";
    }

    public function garis($x1, $y1, $x2, $y2, $tebal = 0.6)
    {
        $this->isi .= self::angka($tebal) . " w\n"
            . self::angka($x1) . ' ' . self::angka(self::TINGGI - $y1) . " m\n"
            . self::angka($x2) . ' ' . self::angka(self::TINGGI - $y2) . " l S\n";
    }

    /** Teks rata kiri. $y = garis dasar teks, dihitung dari atas halaman. */
    public function teks($x, $y, $teks, $ukuran = 10, $font = 1)
    {
        $font = ($font >= 1 && $font <= 4) ? (int) $font : 1;
        $this->isi .= "BT /F{$font} " . self::angka($ukuran) . ' Tf '
            . self::angka($x) . ' ' . self::angka(self::TINGGI - $y) . ' Td ('
            . self::escape(self::bersih($teks)) . ") Tj ET\n";
    }

    /**
     * Teks rata kanan. Font Helvetica; $tebal = true memakai Helvetica-Bold
     * (lebarnya diperkirakan sedikit lebih besar dari versi reguler).
     */
    public function teksKanan($xKanan, $y, $teks, $ukuran = 10, $tebal = false)
    {
        $lebar = self::lebarTeks($teks, $ukuran) * ($tebal ? 1.07 : 1);
        $this->teks($xKanan - $lebar, $y, $teks, $ukuran, $tebal ? 2 : 1);
    }

    /** Hasilkan isi file PDF (string biner). */
    public function hasilkan()
    {
        $semua = $this->halaman;
        $semua[] = $this->isi;

        $objek = [];
        $objek[1] = '<< /Type /Catalog /Pages 2 0 R >>';

        $fontDasar = ['Helvetica', 'Helvetica-Bold', 'Courier', 'Courier-Bold'];
        foreach ($fontDasar as $indeks => $nama) {
            $objek[3 + $indeks] = '<< /Type /Font /Subtype /Type1 /BaseFont /' . $nama
                . ' /Encoding /WinAnsiEncoding >>';
        }

        $nomor = 7;
        $anak = [];

        foreach ($semua as $konten) {
            $idKonten = $nomor++;
            $idHalaman = $nomor++;

            $objek[$idKonten] = '<< /Length ' . strlen($konten) . " >>\nstream\n"
                . $konten . "\nendstream";
            $objek[$idHalaman] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '
                . self::angka(self::LEBAR) . ' ' . self::angka(self::TINGGI) . '] '
                . '/Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >> >> '
                . '/Contents ' . $idKonten . ' 0 R >>';
            $anak[] = $idHalaman . ' 0 R';
        }

        $objek[2] = '<< /Type /Pages /Kids [' . implode(' ', $anak) . '] /Count '
            . count($anak) . ' >>';

        ksort($objek);

        $pdf = "%PDF-1.4\n";
        $posisi = [];

        foreach ($objek as $no => $isiObjek) {
            $posisi[$no] = strlen($pdf);
            $pdf .= $no . " 0 obj\n" . $isiObjek . "\nendobj\n";
        }

        $mulaiXref = strlen($pdf);
        $jumlah = max(array_keys($objek)) + 1;

        $pdf .= "xref\n0 " . $jumlah . "\n0000000000 65535 f \n";
        for ($i = 1; $i < $jumlah; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $posisi[$i]);
        }

        $pdf .= "trailer\n<< /Size " . $jumlah . " /Root 1 0 R >>\nstartxref\n"
            . $mulaiXref . "\n%%EOF";

        return $pdf;
    }
}
