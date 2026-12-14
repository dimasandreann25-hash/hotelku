<?php
/** Fungsi bantu halaman customer/tambah_favorit (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function hk_balas($wantsJson, array $data, $redirect = 'customer/favorit')
{
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
    } else {
        hk_flash_set(!empty($data['ok']) ? 'success' : 'warning', $data['pesan'] ?? '');
        redirect_to('' . $redirect);
    }
    exit;
}
