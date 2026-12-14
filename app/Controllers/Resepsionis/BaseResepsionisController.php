<?php
namespace App\Controllers\Resepsionis;

use App\Core\Controller;
use App\Core\Database;
use PDOException;


/** Controller dasar area Resepsionis: memuat helper area dan menyiapkan variabel bersama. */
abstract class BaseResepsionisController extends Controller
{
    protected function boot(): array
    {
        require_once BASE_PATH . '/app/Helpers/shared_foto_profil.php';
        require_once BASE_PATH . '/app/Helpers/resepsionis.php';
        require_once BASE_PATH . '/app/Helpers/resepsionis_billing.php';
        $namaResepsionis = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? $_SESSION['nama_resepsionis'] ?? 'Resepsionis';
        return ['pdo' => Database::connection(), 'namaResepsionis' => $namaResepsionis];
    }

    protected function layoutData(): array
    {
        $pdo = Database::connection();
        try {
            $fotoRs = hk_foto_path($pdo, (int) ($_SESSION['id_karyawan'] ?? 0));
        } catch (PDOException $ex) {
            error_log('[resepsionis] foto profil gagal dimuat: ' . $ex->getMessage());
            $fotoRs = '';
        }
        return ['fotoRs' => $fotoRs, 'notif' => rsAmbilNotifikasi($pdo)];
    }
}
