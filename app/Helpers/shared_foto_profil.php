<?php
/**
 * Hotelku: foto profil staf (admin, resepsionis, karyawan).
 * Foto disimpan sebagai JPEG persegi 320px di karyawan/uploads/avatar (folder terlindung .htaccess)
 * dan jalurnya dicatat di profil_karyawan.avatar, sehingga semua staf memakai satu penyimpanan.
 */

const HK_FOTO_MAKS_BYTE = 2097152;

function hk_foto_folder()
{
    return KARYAWAN_STORAGE . '/uploads/avatar';
}

function hk_foto_path_valid($path)
{
    return is_string($path) && preg_match('#^uploads/avatar/[A-Za-z0-9_\-]+\.(jpg|png|webp)$#', $path) === 1;
}

/** Jalur foto milik staf, atau string kosong bila belum ada / berkas hilang. */
function hk_foto_path(PDO $pdo, $idKaryawan)
{
    $st = $pdo->prepare('SELECT avatar FROM profil_karyawan WHERE id_karyawan = :id');
    $st->execute(['id' => (int) $idKaryawan]);
    $path = $st->fetchColumn();

    return (hk_foto_path_valid($path) && hk_foto_berkas($path) !== '') ? $path : '';
}

/** Jalur lengkap berkas di server, atau string kosong. */
function hk_foto_berkas($path)
{
    if (!hk_foto_path_valid($path)) {
        return '';
    }
    $penuh = KARYAWAN_STORAGE . '/' . $path;

    return is_file($penuh) ? $penuh : '';
}

/** Angka versi (waktu ubah berkas) untuk pembaruan cache gambar. */
function hk_foto_versi($path)
{
    $penuh = hk_foto_berkas($path);

    return $penuh !== '' ? (int) filemtime($penuh) : 0;
}

function hk_foto_hapus_berkas($path)
{
    $penuh = hk_foto_berkas($path);
    if ($penuh !== '') {
        @unlink($penuh);
    }
}

/** Memvalidasi unggahan lalu mengubahnya menjadi JPEG persegi 320px. Mengembalikan jalur relatif. */
function hk_foto_proses(array $berkas, $idKaryawan)
{
    if (($berkas['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Pilih foto terlebih dahulu. Pastikan ukurannya tidak lebih dari 2 MB.');
    }
    if ((int) $berkas['size'] > HK_FOTO_MAKS_BYTE) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }
    if (!is_uploaded_file($berkas['tmp_name'])) {
        throw new RuntimeException('Berkas unggahan tidak valid.');
    }
    $info = @getimagesize($berkas['tmp_name']);
    $tipeOk = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];
    if (defined('IMAGETYPE_WEBP')) {
        $tipeOk[IMAGETYPE_WEBP] = 'webp';
    }
    if (!$info || !isset($tipeOk[$info[2]])) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }
    if ($info[0] > 6000 || $info[1] > 6000) {
        throw new RuntimeException('Dimensi foto terlalu besar (maksimal 6000 piksel).');
    }

    $folder = hk_foto_folder();
    if (!is_dir($folder) && !@mkdir($folder, 0755, true)) {
        throw new RuntimeException('Folder unggahan belum dapat dibuat. Hubungi administrator.');
    }
    $acak = bin2hex(random_bytes(6));

    if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
        $mentah = @file_get_contents($berkas['tmp_name']);
        $sumber = $mentah !== false ? @imagecreatefromstring($mentah) : false;
        if (!$sumber) {
            throw new RuntimeException('Foto tidak dapat dibaca. Coba foto lain.');
        }
        $w = imagesx($sumber);
        $h = imagesy($sumber);
        $sisi = min($w, $h);
        $tujuan = imagecreatetruecolor(320, 320);
        imagecopyresampled($tujuan, $sumber, 0, 0, (int) (($w - $sisi) / 2), (int) (($h - $sisi) / 2), 320, 320, $sisi, $sisi);
        $nama = 'ky' . (int) $idKaryawan . '_' . $acak . '.jpg';
        $ok = imagejpeg($tujuan, $folder . '/' . $nama, 86);
        imagedestroy($sumber);
        imagedestroy($tujuan);
        if (!$ok) {
            throw new RuntimeException('Foto belum dapat disimpan. Hubungi administrator.');
        }
    } else {
        $nama = 'ky' . (int) $idKaryawan . '_' . $acak . '.' . $tipeOk[$info[2]];
        if (!move_uploaded_file($berkas['tmp_name'], $folder . '/' . $nama)) {
            throw new RuntimeException('Foto belum dapat disimpan. Hubungi administrator.');
        }
    }

    return 'uploads/avatar/' . $nama;
}

/** Mengganti foto: berkas baru disimpan, jalur dicatat di database, berkas lama dihapus. */
function hk_foto_ganti(PDO $pdo, $idKaryawan, array $berkas)
{
    $lama = hk_foto_path($pdo, $idKaryawan);
    $baru = hk_foto_proses($berkas, $idKaryawan);

    try {
        $pdo->prepare(
            'INSERT INTO profil_karyawan (id_karyawan, avatar, diperbarui)
             VALUES (:id, :avatar, NOW())
             ON CONFLICT (id_karyawan) DO UPDATE SET avatar = EXCLUDED.avatar, diperbarui = NOW()'
        )->execute(['id' => (int) $idKaryawan, 'avatar' => $baru]);
    } catch (PDOException $ex) {
        hk_foto_hapus_berkas($baru);
        error_log('[foto_profil] ' . $ex->getMessage());
        throw new RuntimeException('Foto belum dapat disimpan. Silakan coba lagi.');
    }

    if ($lama !== '' && $lama !== $baru) {
        hk_foto_hapus_berkas($lama);
    }
}

/** Menghapus foto profil (kolom dikosongkan, berkas dihapus). */
function hk_foto_hapus(PDO $pdo, $idKaryawan)
{
    $lama = hk_foto_path($pdo, $idKaryawan);
    if ($lama === '') {
        throw new RuntimeException('Belum ada foto profil yang dapat dihapus.');
    }

    $pdo->prepare('UPDATE profil_karyawan SET avatar = NULL, diperbarui = NOW() WHERE id_karyawan = :id')
        ->execute(['id' => (int) $idKaryawan]);

    hk_foto_hapus_berkas($lama);
}
