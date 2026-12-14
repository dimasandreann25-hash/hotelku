<?php
namespace App\Controllers\Karyawan;

use App\Core\Controller;
use App\Core\Database;
use PDOException;


/** Controller dasar area Karyawan: memuat helper area dan menyiapkan variabel bersama. */
abstract class BaseKaryawanController extends Controller
{
    protected function boot(): array
    {
        require_once BASE_PATH . '/app/Helpers/shared_foto_profil.php';
        require_once BASE_PATH . '/app/Helpers/karyawan.php';
        require_once BASE_PATH . '/app/Helpers/karyawan_fungsi.php';
        $pdo = Database::connection();
        kyPastikanTabel($pdo);
        $profil = kyProfil($pdo);
        $namaKaryawan = $profil['nama'] !== '' ? $profil['nama'] : ($_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Karyawan');
        $jabatan = $profil['jabatan'] !== '' ? $profil['jabatan'] : trim((string) ($_SESSION['jabatan'] ?? 'Karyawan'));
        return compact('pdo', 'profil', 'namaKaryawan', 'jabatan');
    }

    protected function layoutData(): array
    {
        return ['tugas' => kyHitungTugas(Database::connection())];
    }
}
