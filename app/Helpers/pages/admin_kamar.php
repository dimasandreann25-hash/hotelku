<?php
/** Fungsi bantu halaman admin/kamar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function hitungData($pdo, $query)
{
    try {
        return (int) $pdo->query($query)->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}
