<?php
namespace App\Models;

use App\Core\Model;

/** Model tabel pelanggan. */
final class Pelanggan extends Model
{
    /** Data login pelanggan berdasarkan email (tidak peka huruf besar/kecil). */
    public function cariUntukLogin(string $email): ?array
    {
        return $this->one(
            'SELECT id_pelanggan AS id, nama_pelanggan AS nama, email, password
               FROM pelanggan
              WHERE LOWER(email) = LOWER(:email)
              LIMIT 1',
            ['email' => $email]
        );
    }

    /** Daftarkan pelanggan baru; $passwordHash sudah berupa hash. */
    public function daftar(string $nama, string $email, string $telepon, string $alamat, string $passwordHash): void
    {
        $this->exec(
            'INSERT INTO pelanggan (nama_pelanggan, email, no_telepon, alamat, password)
             VALUES (:nama, :email, :telepon, :alamat, :password)',
            ['nama' => $nama, 'email' => $email, 'telepon' => $telepon, 'alamat' => $alamat, 'password' => $passwordHash]
        );
    }
}
