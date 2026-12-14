<?php
/** Fungsi bantu halaman admin/profil (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function ambilAdmin(PDO $pdo, $idAdmin)
{
    $st = $pdo->prepare(
        'SELECT id_karyawan, nama, jabatan, email, no_telepon, tanggal_masuk
         FROM karyawan
         WHERE id_karyawan = :id'
    );
    $st->execute(['id' => $idAdmin]);

    return $st->fetch(PDO::FETCH_ASSOC);
}
