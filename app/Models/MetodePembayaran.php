<?php
namespace App\Models;

/**
 * Daftar metode pembayaran manual hotel. Tidak ada payment gateway: pelanggan membayar
 * ke tujuan di bawah ini, mengunggah bukti, lalu petugas memverifikasi di sisi server.
 */
final class MetodePembayaran
{
    /** Nama penerima yang ditampilkan pada semua metode pembayaran. */
    public const ATAS_NAMA = 'Sunsea Paradise';

    /** Nilai lama yang tetap diterima agar data transaksi lama tetap valid. */
    private const LEGACY = ['Transfer Bank'];

    public static function semua(): array
    {
        return [
            [
                'kode'    => 'Bank BCA',
                'nama'    => 'Bank BCA',
                'jenis'   => 'bank',
                'singkat' => 'BCA',
                'warna'   => '#0060AF',
                'label'   => 'Nomor rekening',
                'nomor'   => '8980817611',
                'ikon'    => 'bi-bank',
                'catatan' => 'Transfer antarbank atau BCA ke rekening di atas.',
            ],
            [
                'kode'    => 'Bank BRI',
                'nama'    => 'Bank BRI',
                'jenis'   => 'bank',
                'singkat' => 'BRI',
                'warna'   => '#00529C',
                'label'   => 'Nomor rekening',
                'nomor'   => '0172101140804503',
                'ikon'    => 'bi-bank2',
                'catatan' => 'Transfer antarbank atau BRI ke rekening di atas.',
            ],
            [
                'kode'    => 'DANA',
                'nama'    => 'DANA',
                'jenis'   => 'ewallet',
                'singkat' => 'DANA',
                'warna'   => '#118EEA',
                'label'   => 'Nomor DANA',
                'nomor'   => '089504967530',
                'ikon'    => 'bi-wallet2',
                'catatan' => 'Kirim saldo DANA ke nomor di atas.',
            ],
            [
                'kode'    => 'QRIS',
                'nama'    => 'QRIS',
                'jenis'   => 'qris',
                'singkat' => 'QRIS',
                'warna'   => '#D7261E',
                'label'   => 'Pindai kode QRIS',
                'nomor'   => '',
                'ikon'    => 'bi-qr-code',
                'catatan' => 'Pindai dengan aplikasi bank atau dompet digital apa pun yang mendukung QRIS.',
                'nmid'     => 'ID1026634182913',
                'kategori' => 'A01',
            ],
        ];
    }

    /** Kode metode yang boleh dipilih pelanggan pada form baru. */
    public static function kodeBaru(): array
    {
        return array_column(self::semua(), 'kode');
    }

    /** Validasi sisi server. Nilai lama ("Transfer Bank") tetap sah untuk data lama. */
    public static function sah(string $kode): bool
    {
        return in_array($kode, array_merge(self::kodeBaru(), self::LEGACY), true);
    }

    /** Hanya metode baru yang boleh dikirim pelanggan sekarang. */
    public static function sahUntukPelanggan(string $kode): bool
    {
        return in_array($kode, self::kodeBaru(), true);
    }

    /** "8980817611" => "8980 8176 11" (hanya tampilan; salin memakai angka polos). */
    public static function format(string $nomor): string
    {
        return trim(chunk_split($nomor, 4, ' '));
    }

    /** URL gambar QRIS asli (berkas apa adanya, tidak diubah); null bila belum diletakkan. */
    public static function urlQris(): ?string
    {
        foreach (['QRIS.webp', 'QRIS.jpeg', 'QRIS.jpg', 'QRIS.png'] as $nama) {
            $path = PUBLIC_PATH . '/assets/payment/' . $nama;
            if (is_file($path)) {
                return asset('assets/payment/' . $nama) . '?v=' . (int) @filemtime($path);
            }
        }
        return null;
    }
}
