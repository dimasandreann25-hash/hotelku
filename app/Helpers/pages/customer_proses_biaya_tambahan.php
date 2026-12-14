<?php
/** Fungsi bantu halaman customer/proses_biaya_tambahan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function gagalBiaya($pesan)
{
    hk_flash_set('bad', $pesan);
    redirect_to('customer/biaya_tambahan');
}
