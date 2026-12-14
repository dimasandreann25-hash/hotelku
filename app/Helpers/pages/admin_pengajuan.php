<?php
/** Fungsi bantu halaman admin/pengajuan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function kelasStatusPengajuan($status)
{
    if ($status === 'Disetujui') {
        return 'status-konfirmasi';
    }

    return $status === 'Ditolak' ? 'status-ditolak' : 'status-menunggu';
}
