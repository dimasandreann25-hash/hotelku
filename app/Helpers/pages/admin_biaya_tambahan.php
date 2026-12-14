<?php
/** Fungsi bantu halaman admin/biaya_tambahan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function potongTeks($teks, $maks)
{
    $teks = trim((string) $teks);

    return function_exists('mb_substr') ? mb_substr($teks, 0, $maks) : substr($teks, 0, $maks);
}

function kelasStatusBiaya($status)
{
    if ($status === 'Lunas') {
        return 'status-konfirmasi';
    }

    if ($status === 'Ditolak') {
        return 'status-ditolak';
    }

    return $status === 'Menunggu Verifikasi' ? 'status-selesai' : 'status-menunggu';
}

function namaBuktiValid($bukti)
{
    $nama = basename(str_replace('\\', '/', (string) $bukti));
    $folder = realpath(PUBLIC_PATH . '/uploads/bukti_biaya_tambahan');

    if ($nama === '' || $nama === '.' || $folder === false) {
        return null;
    }

    $file = realpath($folder . DIRECTORY_SEPARATOR . $nama);

    if (
        $file !== false
        && is_file($file)
        && dirname($file) === $folder
        && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true)
    ) {
        return $nama;
    }

    return null;
}
