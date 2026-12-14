<?php
namespace App\Models;

use App\Core\Model;

/** Model tabel karyawan (admin, resepsionis, karyawan operasional). */
final class Karyawan extends Model
{
    /** Data login karyawan berdasarkan email (tidak peka huruf besar/kecil). */
    public function cariUntukLogin(string $email): ?array
    {
        return $this->one(
            'SELECT id_karyawan AS id, nama, email, password, jabatan
               FROM karyawan
              WHERE LOWER(email) = LOWER(:email)
              LIMIT 1',
            ['email' => $email]
        );
    }

    /** True bila email sudah dipakai pelanggan maupun karyawan. */
    public function emailSudahTerdaftar(string $email): bool
    {
        return (bool) $this->scalar(
            'SELECT 1 FROM pelanggan WHERE LOWER(email) = LOWER(:e1)
             UNION ALL
             SELECT 1 FROM karyawan WHERE LOWER(email) = LOWER(:e2)
             LIMIT 1',
            ['e1' => $email, 'e2' => $email]
        );
    }
}
