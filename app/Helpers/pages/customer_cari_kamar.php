<?php
/** Fungsi bantu halaman customer/cari_kamar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function tanggalYmdValid($value): ?DateTimeImmutable {
    if (!is_string($value) || $value === '') {
        return null;
    }

    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();

    if (
        $tanggal === false ||
        ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
        $tanggal->format('Y-m-d') !== $value
    ) {
        return null;
    }

    return $tanggal;
}
