<?php
/**
 * Fungsi domain karyawan: tabel pendukung, profil, antrean pekerjaan.
 * Wajib di-require setelah koneksi database tersedia ($pdo).
 */

const KY_CEK_SIAPKAN = [
    'lantai' => 'Lantai, meja, dan permukaan bersih',
    'linen' => 'Sprei, bantal, dan handuk bersih serta rapi',
    'amenities' => 'Amenities lengkap (sabun, sampo, sikat gigi, tisu)',
    'elektronik' => 'AC, lampu, TV, dan colokan berfungsi',
    'kamar_mandi' => 'Kamar mandi bersih dan air mengalir lancar',
    'minibar' => 'Minibar dan air minum sudah terisi',
    'aroma' => 'Ruangan segar dan tidak berbau',
];

const KY_CEK_BERSIH = [
    'sampah' => 'Sampah dikosongkan dan tempat sampah dilapisi baru',
    'linen' => 'Sprei, sarung bantal, dan handuk diganti',
    'kamar_mandi' => 'Kamar mandi disikat dan dikeringkan',
    'debu' => 'Debu, kaca, dan furnitur dilap',
    'lantai' => 'Lantai disapu dan dipel',
    'amenities' => 'Amenities diisi ulang',
    'pewangi' => 'Pewangi ruangan disemprot',
];

const KY_ITEM_PERIKSA = [
    'tempat_tidur' => 'Tempat tidur dan linen',
    'kamar_mandi' => 'Kamar mandi dan sanitasi',
    'pendingin' => 'AC dan pendingin ruangan',
    'elektronik' => 'TV, lampu, dan elektronik',
    'furnitur' => 'Furnitur dan dekorasi',
    'minibar' => 'Minibar dan perlengkapan',
    'dinding' => 'Lantai, dinding, dan tirai',
    'handuk' => 'Handuk dan amenities',
];

/**
 * Membuat tabel pendukung bila belum ada (dicek sekali per sesi login).
 * Struktur tabel yang sama sudah ada di pg_adminku.sql, jadi fungsi ini hanya pengaman.
 */
function kyPastikanTabel(PDO $pdo)
{
    if (!empty($_SESSION['ky_tabel_siap'])) {
        return;
    }

    $perintah = [
        "CREATE TABLE IF NOT EXISTS persiapan_kamar (
            id_persiapan BIGSERIAL PRIMARY KEY,
            id_reservasi INTEGER,
            id_kamar INTEGER NOT NULL,
            checklist TEXT,
            catatan TEXT,
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE INDEX IF NOT EXISTS idx_persiapan_kamar_res ON persiapan_kamar (id_reservasi, id_kamar)",
        "CREATE TABLE IF NOT EXISTS pelayanan_layanan (
            id_pelayanan BIGSERIAL PRIMARY KEY,
            sumber VARCHAR(12) NOT NULL,
            id_sumber BIGINT NOT NULL,
            id_reservasi INTEGER,
            status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
            catatan TEXT,
            petugas VARCHAR(100),
            mulai_pada TIMESTAMP,
            selesai_pada TIMESTAMP,
            UNIQUE (sumber, id_sumber)
        )",
        "CREATE TABLE IF NOT EXISTS pemeriksaan_kamar (
            id_pemeriksaan BIGSERIAL PRIMARY KEY,
            id_kamar INTEGER NOT NULL,
            id_reservasi INTEGER,
            hasil TEXT NOT NULL,
            ada_kerusakan BOOLEAN NOT NULL DEFAULT FALSE,
            catatan TEXT,
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS kerusakan_kamar (
            id_kerusakan BIGSERIAL PRIMARY KEY,
            id_pemeriksaan BIGINT,
            id_kamar INTEGER NOT NULL,
            id_reservasi INTEGER,
            item VARCHAR(80) NOT NULL,
            jenis VARCHAR(10) NOT NULL DEFAULT 'Rusak',
            deskripsi TEXT,
            denda NUMERIC(14,2) NOT NULL DEFAULT 0,
            status_tagihan VARCHAR(20) NOT NULL DEFAULT 'Belum Ditagih',
            status_perbaikan VARCHAR(25) NOT NULL DEFAULT 'Menunggu Perbaikan',
            petugas VARCHAR(100),
            waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE INDEX IF NOT EXISTS idx_kerusakan_kamar_res ON kerusakan_kamar (id_reservasi)",
        "CREATE TABLE IF NOT EXISTS pembersihan_kamar (
            id_pembersihan BIGSERIAL PRIMARY KEY,
            id_kamar INTEGER NOT NULL,
            id_reservasi INTEGER,
            status VARCHAR(20) NOT NULL DEFAULT 'Dikerjakan',
            checklist TEXT,
            status_akhir VARCHAR(20),
            catatan TEXT,
            petugas VARCHAR(100),
            mulai_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            selesai_pada TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS profil_karyawan (
            id_karyawan INTEGER PRIMARY KEY,
            nama_panggilan VARCHAR(60),
            bio VARCHAR(200),
            shift_kerja VARCHAR(20),
            aksen VARCHAR(20) NOT NULL DEFAULT 'senja',
            motif VARCHAR(20) NOT NULL DEFAULT 'kawung',
            avatar VARCHAR(200),
            avatar_emblem VARCHAR(20) NOT NULL DEFAULT 'garuda',
            tema VARCHAR(10) NOT NULL DEFAULT 'terang',
            diperbarui TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )",
    ];

    try {
        foreach ($perintah as $sql) {
            $pdo->exec($sql);
        }
        $_SESSION['ky_tabel_siap'] = true;
    } catch (Throwable $ex) {
        error_log('Gagal menyiapkan tabel karyawan: ' . $ex->getMessage());
    }
}

/* ------------------------------------------------------------------ */
/* Profil                                                              */
/* ------------------------------------------------------------------ */
/** Mencari baris karyawan yang sedang login (id session, lalu email, lalu nama). */
function kyAmbilKaryawan(PDO $pdo)
{
    static $cache = null;
    if ($cache !== null) {
        return $cache ?: null;
    }
    $cache = false;

    $kolom = 'id_karyawan, nama, jabatan, email, no_telepon, tanggal_masuk';
    try {
        foreach (['id_karyawan', 'karyawan_id', 'id_user', 'user_id'] as $kunci) {
            if (!empty($_SESSION[$kunci]) && ctype_digit((string) $_SESSION[$kunci])) {
                $st = $pdo->prepare("SELECT $kolom FROM karyawan WHERE id_karyawan = :id");
                $st->execute([':id' => (int) $_SESSION[$kunci]]);
                $row = $st->fetch(PDO::FETCH_ASSOC);
                if ($row) {
                    return $cache = $row;
                }
            }
        }
        if (!empty($_SESSION['email'])) {
            $st = $pdo->prepare("SELECT $kolom FROM karyawan WHERE LOWER(email) = LOWER(:e) LIMIT 1");
            $st->execute([':e' => (string) $_SESSION['email']]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return $cache = $row;
            }
        }
        $nama = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? '';
        if ($nama !== '') {
            $st = $pdo->prepare("SELECT $kolom FROM karyawan WHERE nama = :n ORDER BY id_karyawan ASC LIMIT 2");
            $st->execute([':n' => (string) $nama]);
            $rows = $st->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) === 1) {
                return $cache = $rows[0];
            }
        }
    } catch (Throwable $ex) {
        error_log('Data karyawan tidak terbaca: ' . $ex->getMessage());
    }
    return null;
}

/** Gabungan data akun karyawan dan preferensi tampilan (selalu mengembalikan nilai bawaan yang aman). */
function kyProfil(PDO $pdo)
{
    $profil = [
        'id' => 0,
        'nama' => trim((string) ($_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? '')),
        'jabatan' => trim((string) ($_SESSION['jabatan'] ?? '')),
        'email' => (string) ($_SESSION['email'] ?? ''),
        'no_telepon' => '',
        'tanggal_masuk' => '',
        'nama_panggilan' => '',
        'bio' => '',
        'shift_kerja' => '',
        'aksen' => 'senja',
        'motif' => 'kawung',
        'avatar' => '',
        'avatar_emblem' => 'garuda',
        'tema' => 'terang',
        'ditemukan' => false,
    ];

    $k = kyAmbilKaryawan($pdo);
    if (!$k) {
        return $profil;
    }
    $profil['ditemukan'] = true;
    $profil['id'] = (int) $k['id_karyawan'];
    $profil['nama'] = (string) $k['nama'];
    $profil['jabatan'] = (string) $k['jabatan'];
    $profil['email'] = (string) $k['email'];
    $profil['no_telepon'] = (string) ($k['no_telepon'] ?? '');
    $profil['tanggal_masuk'] = (string) ($k['tanggal_masuk'] ?? '');

    try {
        $st = $pdo->prepare("SELECT * FROM profil_karyawan WHERE id_karyawan = :id");
        $st->execute([':id' => $profil['id']]);
        $p = $st->fetch(PDO::FETCH_ASSOC);
        if ($p) {
            $aksenOk = ['senja', 'matahari', 'terakota', 'kunyit'];
            $motifOk = ['kawung', 'parang', 'megamendung', 'truntum', 'sekarjagad'];
            $emblemOk = ['garuda', 'kawung', 'parang', 'melati', 'bambu', 'padi'];
            $profil['nama_panggilan'] = (string) ($p['nama_panggilan'] ?? '');
            $profil['bio'] = (string) ($p['bio'] ?? '');
            $profil['shift_kerja'] = (string) ($p['shift_kerja'] ?? '');
            $profil['aksen'] = in_array($p['aksen'], $aksenOk, true) ? $p['aksen'] : 'senja';
            $profil['motif'] = in_array($p['motif'], $motifOk, true) ? $p['motif'] : 'kawung';
            $profil['avatar_emblem'] = in_array($p['avatar_emblem'], $emblemOk, true) ? $p['avatar_emblem'] : 'garuda';
            $profil['tema'] = $p['tema'] === 'gelap' ? 'gelap' : 'terang';
            $berkas = (string) ($p['avatar'] ?? '');
            if ($berkas !== '' && preg_match('#^uploads/avatar/[A-Za-z0-9_\-]+\.(jpg|png|webp)$#', $berkas) && is_file(KARYAWAN_STORAGE . '/' . $berkas)) {
                $profil['avatar'] = $berkas;
            }
        }
    } catch (Throwable $ex) {
        error_log('Profil karyawan tidak terbaca: ' . $ex->getMessage());
    }

    return $profil;
}

/* ------------------------------------------------------------------ */
/* Antrean pekerjaan                                                   */
/* ------------------------------------------------------------------ */
/** Kamar untuk tamu yang akan check-in (hari ini, besok, atau terlambat) beserta status persiapannya. */
function kyDaftarPersiapan(PDO $pdo)
{
    $st = $pdo->prepare("
        SELECT r.id_reservasi, r.tanggal_checkin, r.tanggal_checkout, p.nama_pelanggan,
               k.id_kamar, k.nomor_kamar, k.lantai, k.status_kamar, tk.nama_tipe,
               (SELECT MAX(ps.waktu) FROM persiapan_kamar ps WHERE ps.id_reservasi = r.id_reservasi AND ps.id_kamar = k.id_kamar) AS siap_pada,
               (SELECT ps.petugas FROM persiapan_kamar ps WHERE ps.id_reservasi = r.id_reservasi AND ps.id_kamar = k.id_kamar ORDER BY ps.id_persiapan DESC LIMIT 1) AS siap_oleh
        FROM reservasi r
        INNER JOIN detail_reservasi dr ON dr.id_reservasi = r.id_reservasi
        INNER JOIN kamar k ON k.id_kamar = dr.id_kamar
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        WHERE r.status_reservasi = 'Dikonfirmasi' AND r.tanggal_checkin <= :besok
        ORDER BY r.tanggal_checkin ASC, k.nomor_kamar ASC
    ");
    $st->execute([':besok' => date('Y-m-d', strtotime('+1 day'))]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Antrean layanan tambahan: gabungan catatan resepsionis (pemakaian_layanan) dan pesanan layanan (detail_service). */
function kyAntreanLayanan(PDO $pdo)
{
    $hasil = [];
    $hariIni = date('Y-m-d');
    $kamarSql = "COALESCE((SELECT STRING_AGG(k.nomor_kamar, ', ') FROM detail_reservasi dr INNER JOIN kamar k ON k.id_kamar = dr.id_kamar WHERE dr.id_reservasi = r.id_reservasi), '-')";

    try {
        $st = $pdo->prepare("
            SELECT 'pemakaian' AS sumber, pl.id_pemakaian AS id_sumber, pl.id_reservasi, pl.nama_service, pl.jumlah,
                   pl.catatan AS catatan_tamu, pl.dicatat_pada AS waktu,
                   COALESCE(pv.status, 'Menunggu') AS status, pv.petugas, pv.mulai_pada, pv.selesai_pada,
                   p.nama_pelanggan, $kamarSql AS nomor_kamar
            FROM pemakaian_layanan pl
            INNER JOIN reservasi r ON r.id_reservasi = pl.id_reservasi
            LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
            LEFT JOIN pelayanan_layanan pv ON pv.sumber = 'pemakaian' AND pv.id_sumber = pl.id_pemakaian
            WHERE pl.status_tagihan <> 'Dibatalkan'
              AND ((COALESCE(pv.status, 'Menunggu') <> 'Selesai' AND r.status_reservasi = 'Check-in')
                   OR (pv.status = 'Selesai' AND CAST(pv.selesai_pada AS DATE) = :h))
        ");
        $st->execute([':h' => $hariIni]);
        $hasil = array_merge($hasil, $st->fetchAll(PDO::FETCH_ASSOC));
    } catch (Throwable $ex) {
        error_log('Antrean layanan (pemakaian) gagal: ' . $ex->getMessage());
    }

    try {
        $st = $pdo->prepare("
            SELECT 'detail' AS sumber, ds.id_detail_service AS id_sumber, ds.id_reservasi,
                   COALESCE(ls.nama_service, 'Layanan hotel') AS nama_service, ds.jumlah,
                   NULL AS catatan_tamu, NULL AS waktu,
                   COALESCE(pv.status, 'Menunggu') AS status, pv.petugas, pv.mulai_pada, pv.selesai_pada,
                   p.nama_pelanggan, $kamarSql AS nomor_kamar
            FROM detail_service ds
            INNER JOIN reservasi r ON r.id_reservasi = ds.id_reservasi
            LEFT JOIN layanan_service ls ON ls.id_service = ds.id_service
            LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
            LEFT JOIN pelayanan_layanan pv ON pv.sumber = 'detail' AND pv.id_sumber = ds.id_detail_service
            WHERE ((COALESCE(pv.status, 'Menunggu') <> 'Selesai'
                    AND (r.status_reservasi = 'Check-in' OR (r.status_reservasi = 'Dikonfirmasi' AND r.tanggal_checkin <= :h)))
                   OR (pv.status = 'Selesai' AND CAST(pv.selesai_pada AS DATE) = :h2))
        ");
        $st->execute([':h' => $hariIni, ':h2' => $hariIni]);
        $hasil = array_merge($hasil, $st->fetchAll(PDO::FETCH_ASSOC));
    } catch (Throwable $ex) {
        error_log('Antrean layanan (detail_service) gagal: ' . $ex->getMessage());
    }

    $urut = ['Dilayani' => 0, 'Menunggu' => 1, 'Selesai' => 2];
    usort($hasil, static function ($a, $b) use ($urut) {
        $sa = $urut[$a['status']] ?? 9;
        $sb = $urut[$b['status']] ?? 9;
        if ($sa !== $sb) {
            return $sa <=> $sb;
        }
        return strcmp((string) $b['waktu'], (string) $a['waktu']);
    });
    return $hasil;
}

/** Kamar yang perlu diperiksa: jadwal check-out hari ini/terlewat dan kamar yang baru ditinggalkan tamu. */
function kyKamarPeriksa(PDO $pdo)
{
    $st = $pdo->prepare("
        SELECT * FROM (
            SELECT k.id_kamar, k.nomor_kamar, k.lantai, k.status_kamar, tk.nama_tipe,
                   r.id_reservasi, r.status_reservasi, r.tanggal_checkout, p.nama_pelanggan,
                   (SELECT MAX(pk.waktu) FROM pemeriksaan_kamar pk WHERE pk.id_kamar = k.id_kamar AND pk.id_reservasi = r.id_reservasi) AS diperiksa_pada,
                   (SELECT COUNT(*) FROM kerusakan_kamar kk WHERE kk.id_kamar = k.id_kamar AND kk.id_reservasi = r.id_reservasi) AS jumlah_kerusakan
            FROM reservasi r
            INNER JOIN detail_reservasi dr ON dr.id_reservasi = r.id_reservasi
            INNER JOIN kamar k ON k.id_kamar = dr.id_kamar
            LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
            LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
            WHERE (r.status_reservasi = 'Check-in' AND r.tanggal_checkout <= :h)
               OR (r.status_reservasi = 'Selesai' AND r.tanggal_checkout >= :kemarin)
        ) x
        ORDER BY (x.diperiksa_pada IS NOT NULL) ASC, x.tanggal_checkout ASC, x.nomor_kamar ASC
    ");
    $st->execute([':h' => date('Y-m-d'), ':kemarin' => date('Y-m-d', strtotime('-1 day'))]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Semua kamar (untuk pemeriksaan manual). */
function kySemuaKamar(PDO $pdo)
{
    return $pdo->query("
        SELECT k.id_kamar, k.nomor_kamar, k.lantai, k.status_kamar, tk.nama_tipe
        FROM kamar k LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
        ORDER BY k.lantai ASC, k.nomor_kamar ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
}

/** Antrean pembersihan kamar. */
function kyAntreanBersih(PDO $pdo)
{
    $st = $pdo->prepare("
        WITH terakhir AS (
            SELECT DISTINCT ON (id_kamar) id_kamar, status, mulai_pada, selesai_pada, petugas
            FROM pembersihan_kamar
            ORDER BY id_kamar, id_pembersihan DESC
        ),
        keluar AS (
            SELECT dr.id_kamar, MAX(r.tanggal_checkout) AS tgl_keluar, MAX(r.id_reservasi) AS id_res
            FROM detail_reservasi dr
            INNER JOIN reservasi r ON r.id_reservasi = dr.id_reservasi
            WHERE r.status_reservasi = 'Selesai' AND r.tanggal_checkout >= :kemarin
            GROUP BY dr.id_kamar
        )
        SELECT k.id_kamar, k.nomor_kamar, k.lantai, k.status_kamar, tk.nama_tipe,
               c.tgl_keluar, c.id_res, t.status AS status_bersih, t.mulai_pada, t.selesai_pada, t.petugas,
               (SELECT COUNT(*) FROM kerusakan_kamar kk WHERE kk.id_kamar = k.id_kamar AND kk.status_perbaikan = 'Menunggu Perbaikan') AS kerusakan_terbuka
        FROM kamar k
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
        LEFT JOIN terakhir t ON t.id_kamar = k.id_kamar
        LEFT JOIN keluar c ON c.id_kamar = k.id_kamar
        WHERE LOWER(TRIM(k.status_kamar)) = 'perawatan'
           OR (c.tgl_keluar IS NOT NULL AND LOWER(TRIM(k.status_kamar)) = 'tersedia'
               AND (t.selesai_pada IS NULL OR CAST(t.selesai_pada AS DATE) < c.tgl_keluar))
        ORDER BY (CASE WHEN t.status = 'Dikerjakan' AND t.selesai_pada IS NULL THEN 0 ELSE 1 END), k.lantai ASC, k.nomor_kamar ASC
    ");
    $st->execute([':kemarin' => date('Y-m-d', strtotime('-1 day'))]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Jumlah tugas untuk lencana sidebar dan lonceng. */
function kyHitungTugas(PDO $pdo)
{
    $hasil = ['siapkan' => 0, 'layanan' => 0, 'periksa' => 0, 'bersihkan' => 0, 'kerusakan' => 0];
    try {
        $belum = [];
        foreach (kyDaftarPersiapan($pdo) as $r) {
            if (empty($r['siap_pada'])) {
                $belum[$r['id_reservasi'] . '-' . $r['id_kamar']] = true;
            }
        }
        $hasil['siapkan'] = count($belum);
    } catch (Throwable $ex) {
        error_log('Hitung tugas siapkan gagal: ' . $ex->getMessage());
    }
    try {
        foreach (kyAntreanLayanan($pdo) as $l) {
            if ($l['status'] !== 'Selesai') {
                $hasil['layanan']++;
            }
        }
    } catch (Throwable $ex) {
        error_log('Hitung tugas layanan gagal: ' . $ex->getMessage());
    }
    try {
        foreach (kyKamarPeriksa($pdo) as $p) {
            if (empty($p['diperiksa_pada'])) {
                $hasil['periksa']++;
            }
        }
    } catch (Throwable $ex) {
        error_log('Hitung tugas periksa gagal: ' . $ex->getMessage());
    }
    try {
        foreach (kyAntreanBersih($pdo) as $b) {
            $hasil['bersihkan']++;
        }
        $hasil['kerusakan'] = (int) $pdo->query("SELECT COUNT(*) FROM kerusakan_kamar WHERE status_perbaikan = 'Menunggu Perbaikan'")->fetchColumn();
    } catch (Throwable $ex) {
        error_log('Hitung tugas bersihkan gagal: ' . $ex->getMessage());
    }
    return $hasil;
}

/** Aktivitas terbaru milik petugas (linimasa dashboard). */
function kyAktivitasSaya(PDO $pdo, $namaPetugas, $batas = 8)
{
    $st = $pdo->prepare("
        SELECT * FROM (
            SELECT 'siapkan' AS jenis, ps.waktu AS waktu, 'Menyiapkan kamar ' || k.nomor_kamar AS judul, 'Kamar siap untuk tamu' AS ket
            FROM persiapan_kamar ps INNER JOIN kamar k ON k.id_kamar = ps.id_kamar WHERE ps.petugas = :p1
            UNION ALL
            SELECT 'layanan', COALESCE(pv.selesai_pada, pv.mulai_pada), 'Layanan ' || LOWER(pv.status) || ' (RES-' || COALESCE(pv.id_reservasi, 0) || ')', 'Permintaan tamu'
            FROM pelayanan_layanan pv WHERE pv.petugas = :p2 AND COALESCE(pv.selesai_pada, pv.mulai_pada) IS NOT NULL
            UNION ALL
            SELECT 'periksa', pk.waktu, 'Memeriksa kamar ' || k.nomor_kamar, CASE WHEN pk.ada_kerusakan THEN 'Ada kerusakan tercatat' ELSE 'Kondisi baik' END
            FROM pemeriksaan_kamar pk INNER JOIN kamar k ON k.id_kamar = pk.id_kamar WHERE pk.petugas = :p3
            UNION ALL
            SELECT 'bersih', COALESCE(pb.selesai_pada, pb.mulai_pada), 'Membersihkan kamar ' || k.nomor_kamar, CASE WHEN pb.status = 'Selesai' THEN 'Status kamar: ' || COALESCE(pb.status_akhir, '-') ELSE 'Sedang dikerjakan' END
            FROM pembersihan_kamar pb INNER JOIN kamar k ON k.id_kamar = pb.id_kamar WHERE pb.petugas = :p4
        ) a
        ORDER BY a.waktu DESC
        LIMIT " . (int) $batas . "
    ");
    $st->execute([':p1' => $namaPetugas, ':p2' => $namaPetugas, ':p3' => $namaPetugas, ':p4' => $namaPetugas]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Statistik singkat pekerjaan petugas (untuk profil). */
function kyStatistikSaya(PDO $pdo, $namaPetugas)
{
    $hasil = ['kamar' => 0, 'layanan' => 0, 'periksa' => 0];
    try {
        $st = $pdo->prepare("SELECT (SELECT COUNT(*) FROM pembersihan_kamar WHERE petugas = :a AND status = 'Selesai') + (SELECT COUNT(*) FROM persiapan_kamar WHERE petugas = :b)");
        $st->execute([':a' => $namaPetugas, ':b' => $namaPetugas]);
        $hasil['kamar'] = (int) $st->fetchColumn();
        $st = $pdo->prepare("SELECT COUNT(*) FROM pelayanan_layanan WHERE petugas = :a AND status = 'Selesai'");
        $st->execute([':a' => $namaPetugas]);
        $hasil['layanan'] = (int) $st->fetchColumn();
        $st = $pdo->prepare("SELECT COUNT(*) FROM pemeriksaan_kamar WHERE petugas = :a");
        $st->execute([':a' => $namaPetugas]);
        $hasil['periksa'] = (int) $st->fetchColumn();
    } catch (Throwable $ex) {
        error_log('Statistik karyawan gagal: ' . $ex->getMessage());
    }
    return $hasil;
}

/** Ungkapan bijak Nusantara untuk hiasan halaman. */
function kyPetuah()
{
    $daftar = [
        ['Berat sama dipikul, ringan sama dijinjing.', 'Peribahasa Indonesia'],
        ['Di mana bumi dipijak, di situ langit dijunjung.', 'Peribahasa Indonesia'],
        ['Sedikit demi sedikit, lama-lama menjadi bukit.', 'Peribahasa Indonesia'],
        ['Tamu adalah raja, layani dengan senyum dan hati.', 'Falsafah keramahan Nusantara'],
        ['Bersih pangkal sehat, rapi pangkal nyaman.', 'Pepatah kerja'],
        ['Gotong royong membuat yang berat jadi ringan.', 'Semangat Nusantara'],
    ];
    return $daftar[(int) date('z') % count($daftar)];
}

/** Panjang teks yang aman walau ekstensi mbstring tidak aktif. */
function kyPanjang($teks)
{
    return function_exists('mb_strlen') ? mb_strlen((string) $teks, 'UTF-8') : strlen((string) $teks);
}
