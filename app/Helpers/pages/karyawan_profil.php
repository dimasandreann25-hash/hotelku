<?php
/** Fungsi bantu halaman karyawan/profil (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function kySimpanPreferensi(PDO $pdo, $idKaryawan, array $kolom)
{
    $izin = ['nama_panggilan', 'bio', 'shift_kerja', 'aksen', 'motif', 'avatar_emblem', 'tema', 'avatar'];
    $nama = [];
    $param = [':id' => $idKaryawan];
    $set = [];
    foreach ($kolom as $k => $v) {
        if (!in_array($k, $izin, true)) {
            continue;
        }
        $nama[] = $k;
        $param[':' . $k] = $v;
        $set[] = $k . ' = EXCLUDED.' . $k;
    }
    if (!$nama) {
        return;
    }
    $sql = 'INSERT INTO profil_karyawan (id_karyawan, ' . implode(', ', $nama) . ', diperbarui) VALUES (:id, :' . implode(', :', $nama) . ', NOW())'
        . ' ON CONFLICT (id_karyawan) DO UPDATE SET ' . implode(', ', $set) . ', diperbarui = NOW()';
    $pdo->prepare($sql)->execute($param);
}
