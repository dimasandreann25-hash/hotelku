<?php
/**
 * Fungsi domain untuk use case resepsionis:
 * verifikasi identitas, serah kunci, tolak check-in, layanan tambahan,
 * biaya tambahan, total tagihan, dan pembaruan invoice.
 * Wajib di-require setelah _layout.php.
 */

/**
 * Membuat tabel pendukung bila belum ada (hanya dicek sekali per sesi login).
 * Struktur tabel yang sama sudah ada di pg_adminku.sql, jadi fungsi ini hanya pengaman.
 */
function rsPastikanTabel(PDO $pdo)
{
    if (!empty($_SESSION['rs_tabel_siap2'])) {
        return;
    }

    $perintah = [
        "CREATE TABLE IF NOT EXISTS pemakaian_layanan (
            id_pemakaian BIGSERIAL PRIMARY KEY,
            id_reservasi INTEGER NOT NULL,
            id_service INTEGER,
            nama_service VARCHAR(150) NOT NULL,
            harga_satuan NUMERIC(14,2) NOT NULL DEFAULT 0,
            jumlah INTEGER NOT NULL DEFAULT 1 CHECK (jumlah > 0),
            catatan TEXT,
            status_tagihan VARCHAR(20) NOT NULL DEFAULT 'Belum Ditagih',
            dicatat_oleh VARCHAR(100),
            dicatat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE INDEX IF NOT EXISTS idx_pemakaian_layanan_reservasi ON pemakaian_layanan (id_reservasi)",
        "CREATE TABLE IF NOT EXISTS checkin_log (
            id_checkin BIGSERIAL PRIMARY KEY,
            id_reservasi INTEGER NOT NULL,
            jenis_identitas VARCHAR(20) NOT NULL,
            nomor_identitas VARCHAR(40) NOT NULL,
            nama_sesuai BOOLEAN NOT NULL DEFAULT TRUE,
            nomor_kamar VARCHAR(20),
            jumlah_kunci INTEGER NOT NULL DEFAULT 1,
            catatan TEXT,
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS penolakan_checkin (
            id_penolakan BIGSERIAL PRIMARY KEY,
            id_reservasi INTEGER NOT NULL,
            alasan VARCHAR(120) NOT NULL,
            catatan TEXT,
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS checkout_log (
            id_checkout BIGSERIAL PRIMARY KEY,
            id_reservasi INTEGER NOT NULL,
            total_awal NUMERIC(14,2) NOT NULL DEFAULT 0,
            layanan_tambahan NUMERIC(14,2) NOT NULL DEFAULT 0,
            biaya_lain NUMERIC(14,2) NOT NULL DEFAULT 0,
            ket_biaya_lain TEXT,
            pajak NUMERIC(14,2) NOT NULL DEFAULT 0,
            biaya_service NUMERIC(14,2) NOT NULL DEFAULT 0,
            total_tambahan NUMERIC(14,2) NOT NULL DEFAULT 0,
            total_akhir NUMERIC(14,2) NOT NULL DEFAULT 0,
            metode_tagih VARCHAR(30),
            status_tagih VARCHAR(20) NOT NULL DEFAULT 'Tidak Ada',
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "ALTER TABLE checkout_log ADD COLUMN IF NOT EXISTS denda_kerusakan NUMERIC(14,2) NOT NULL DEFAULT 0",
    ];

    try {
        foreach ($perintah as $sql) {
            $pdo->exec($sql);
        }
        $_SESSION['rs_tabel_siap2'] = true;
    } catch (Throwable $ex) {
        error_log('Gagal menyiapkan tabel resepsionis: ' . $ex->getMessage());
    }
}

/** Memeriksa keberadaan tabel tanpa menimbulkan error (aman di dalam transaksi). */
function rsTabelAda(PDO $pdo, $nama)
{
    static $cache = [];
    if (!isset($cache[$nama])) {
        $st = $pdo->prepare("SELECT to_regclass(:n) IS NOT NULL");
        $st->execute([':n' => $nama]);
        $cache[$nama] = (bool) $st->fetchColumn();
    }
    return $cache[$nama];
}

/** Pengaturan hotel (jam check-out, pajak, biaya service). Aman bila tabel belum ada. */
function rsPengaturan(PDO $pdo)
{
    $default = [
        'nama_hotel' => 'Hotelku',
        'tagline' => 'Hotel & Resort',
        'alamat' => '',
        'telepon' => '',
        'email' => '',
        'jam_checkin' => '14:00',
        'jam_checkout' => '12:00',
        'pajak_persen' => 0.0,
        'biaya_service_persen' => 0.0,
    ];

    try {
        $baris = $pdo->query("SELECT * FROM pengaturan_hotel WHERE id_pengaturan = 1")->fetch(PDO::FETCH_ASSOC);
        if ($baris) {
            foreach ($default as $kunci => $nilai) {
                if (isset($baris[$kunci]) && $baris[$kunci] !== '') {
                    $default[$kunci] = $baris[$kunci];
                }
            }
            $default['jam_checkin'] = substr((string) $default['jam_checkin'], 0, 5);
            $default['jam_checkout'] = substr((string) $default['jam_checkout'], 0, 5);
            $default['pajak_persen'] = (float) $default['pajak_persen'];
            $default['biaya_service_persen'] = (float) $default['biaya_service_persen'];
        }
    } catch (Throwable $ex) {
        error_log('Pengaturan hotel tidak terbaca: ' . $ex->getMessage());
    }

    return $default;
}

/** Daftar layanan dari katalog admin (layanan_service). */
function rsKatalogLayanan(PDO $pdo)
{
    try {
        return $pdo->query("SELECT id_service, nama_service, harga_service, deskripsi FROM layanan_service ORDER BY nama_service ASC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $ex) {
        error_log('Katalog layanan tidak terbaca: ' . $ex->getMessage());
        return [];
    }
}

/** Mengirim notifikasi ke pelanggan (tabel notifikasi milik sistem). */
function rsKirimNotifikasi(PDO $pdo, $idPelanggan, $judul, $pesan)
{
    $st = $pdo->prepare("INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori) VALUES (:p, :j, :m, 'reservasi')");
    $st->execute([':p' => $idPelanggan, ':j' => $judul, ':m' => $pesan]);
}

/** Layanan tambahan yang dicatat untuk satu reservasi. */
function rsLayananReservasi(PDO $pdo, $idReservasi)
{
    $st = $pdo->prepare("
        SELECT id_pemakaian, id_service, nama_service, harga_satuan, jumlah,
               (harga_satuan * jumlah) AS subtotal, catatan, status_tagihan, dicatat_oleh, dicatat_pada
        FROM pemakaian_layanan
        WHERE id_reservasi = :id
        ORDER BY dicatat_pada ASC, id_pemakaian ASC
    ");
    $st->execute([':id' => $idReservasi]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Detail lengkap satu reservasi: tamu, kamar, invoice, pembayaran, layanan tambahan.
 * Mengembalikan null bila reservasi tidak ditemukan.
 */
function rsDetailReservasi(PDO $pdo, $idReservasi)
{
    $st = $pdo->prepare("
        SELECT r.id_reservasi, r.id_pelanggan, r.tanggal_checkin, r.tanggal_checkout,
               r.lama_menginap, r.status_reservasi,
               p.nama_pelanggan, p.email, p.no_telepon,
               tk.nama_tipe, tk.harga_permalam
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
        WHERE r.id_reservasi = :id
    ");
    $st->execute([':id' => $idReservasi]);
    $res = $st->fetch(PDO::FETCH_ASSOC);
    if (!$res) {
        return null;
    }

    // Kamar yang dipakai
    $st = $pdo->prepare("
        SELECT k.id_kamar, k.nomor_kamar, k.status_kamar, dr.harga_permalam, dr.jumlah_malam
        FROM detail_reservasi dr
        INNER JOIN kamar k ON k.id_kamar = dr.id_kamar
        WHERE dr.id_reservasi = :id
        ORDER BY dr.id_detail_reservasi ASC
    ");
    $st->execute([':id' => $idReservasi]);
    $res['kamar'] = $st->fetchAll(PDO::FETCH_ASSOC);
    $nomor = [];
    foreach ($res['kamar'] as $k) {
        $nomor[] = $k['nomor_kamar'];
    }
    $res['nomor_kamar'] = $nomor ? implode(', ', $nomor) : '—';

    $st = $pdo->prepare("
        SELECT COUNT(*) AS jumlah_baris,
               COALESCE(SUM(total_kamar), 0) AS total_kamar,
               COALESCE(SUM(total_service), 0) AS total_service,
               COALESCE(SUM(total_tagihan), 0) AS total_tagihan
        FROM invoice
        WHERE id_reservasi = :id
    ");
    $st->execute([':id' => $idReservasi]);
    $inv = $st->fetch(PDO::FETCH_ASSOC) ?: [];
    $res['invoice'] = [
        'baris' => (int) ($inv['jumlah_baris'] ?? 0),
        'total_kamar' => (float) ($inv['total_kamar'] ?? 0),
        'total_service' => (float) ($inv['total_service'] ?? 0),
        'total_tagihan' => (float) ($inv['total_tagihan'] ?? 0),
    ];

    // Pembayaran terverifikasi
    $st = $pdo->prepare("
        SELECT COALESCE(SUM(total_bayar) FILTER (WHERE LOWER(TRIM(status_pembayaran)) = 'terverifikasi'), 0) AS terbayar,
               COUNT(*) FILTER (WHERE LOWER(TRIM(status_pembayaran)) = 'terverifikasi') AS jumlah_terverifikasi,
               STRING_AGG(DISTINCT metode_pembayaran, ', ') AS metode
        FROM transaksi
        WHERE id_reservasi = :id
    ");
    $st->execute([':id' => $idReservasi]);
    $bayar = $st->fetch(PDO::FETCH_ASSOC) ?: [];
    $res['terbayar'] = (float) ($bayar['terbayar'] ?? 0);
    $res['pembayaran_terverifikasi'] = (int) ($bayar['jumlah_terverifikasi'] ?? 0) > 0;
    $res['metode_bayar'] = $bayar['metode'] ?? '';

    // Layanan tambahan
    $res['layanan'] = rsLayananReservasi($pdo, $idReservasi);
    $belum = 0.0;
    $sudah = 0.0;
    foreach ($res['layanan'] as $l) {
        if ($l['status_tagihan'] === 'Belum Ditagih') {
            $belum += (float) $l['subtotal'];
        } elseif ($l['status_tagihan'] !== 'Dibatalkan') {
            $sudah += (float) $l['subtotal'];
        }
    }
    $res['layanan_belum_ditagih'] = $belum;
    $res['layanan_sudah_ditagih'] = $sudah;

    // Denda kerusakan yang dicatat karyawan saat memeriksa kamar (modul karyawan)
    $res['denda'] = [];
    $res['denda_belum_ditagih'] = 0.0;
    $res['denda_sudah_ditagih'] = 0.0;
    if (rsTabelAda($pdo, 'kerusakan_kamar')) {
        $st = $pdo->prepare("
            SELECT id_kerusakan, item, jenis, deskripsi, denda, status_tagihan
            FROM kerusakan_kamar
            WHERE id_reservasi = :id AND status_tagihan IN ('Belum Ditagih', 'Ditagih') AND denda > 0
            ORDER BY id_kerusakan ASC
        ");
        $st->execute([':id' => $idReservasi]);
        $res['denda'] = $st->fetchAll(PDO::FETCH_ASSOC);
        foreach ($res['denda'] as $dk) {
            if ($dk['status_tagihan'] === 'Belum Ditagih') {
                $res['denda_belum_ditagih'] += (float) $dk['denda'];
            } else {
                $res['denda_sudah_ditagih'] += (float) $dk['denda'];
            }
        }
    }

    // Jam check-out terlambat?
    $res['tanggal_checkout_valid'] = !empty($res['tanggal_checkout']);
    return $res;
}

/** Hitung rincian tagihan tambahan. Semua nilai dibulatkan ke rupiah. */
function rsHitungTagihan($totalAwal, $layananBelumDitagih, $biayaLain, $pajakPersen, $servicePersen, $denda = 0)
{
    $totalAwal = (float) $totalAwal;
    $dasar = max(0.0, (float) $layananBelumDitagih) + max(0.0, (float) $biayaLain);
    $pajak = round($dasar * (float) $pajakPersen / 100);
    $service = round($dasar * (float) $servicePersen / 100);
    $denda = max(0.0, (float) $denda);
    $totalTambahan = $dasar + $pajak + $service + $denda;

    return [
        'total_awal' => $totalAwal,
        'layanan' => max(0.0, (float) $layananBelumDitagih),
        'biaya_lain' => max(0.0, (float) $biayaLain),
        'dasar' => $dasar,
        'pajak' => $pajak,
        'service' => $service,
        'denda' => $denda,
        'total_tambahan' => $totalTambahan,
        'total_akhir' => $totalAwal + $totalTambahan,
    ];
}

/** Apakah check-out sudah melewati jam check-out pada tanggal check-out? */
function rsTerlambatCheckout($tanggalCheckout, $jamCheckout)
{
    if (empty($tanggalCheckout)) {
        return false;
    }
    $batas = strtotime($tanggalCheckout . ' ' . $jamCheckout . ':00');
    return $batas !== false && time() > $batas;
}
