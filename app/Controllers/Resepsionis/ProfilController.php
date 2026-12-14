<?php
namespace App\Controllers\Resepsionis;

use App\Core\Database;
use PDO;
use PDOException;
use Exception;
use Throwable;
use DateTime;
use DateTimeImmutable;
use DateInterval;
use InvalidArgumentException;
use RuntimeException;

final class ProfilController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/profil.php */
    public function index(): void
    {
        extract($this->boot());

/**
 * Profil resepsionis: data akun dan foto profil.
 */

$idStaf = (int) ($_SESSION['id_karyawan'] ?? 0);
if ($idStaf <= 0) {
    $this->redirect('auth/login');
}

$tokenAksi = rsToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_profil'])) {
    $aksi = (string) $_POST['aksi_profil'];

    try {
        if (!in_array($aksi, ['foto_unggah', 'foto_hapus'], true) || !rsCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        if ($aksi === 'foto_unggah') {
            hk_foto_ganti($pdo, $idStaf, $_FILES['foto'] ?? []);
            rsFlash('ok', 'Foto profil Anda berhasil diperbarui.');
        } else {
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }
            hk_foto_hapus($pdo, $idStaf);
            rsFlash('ok', 'Foto profil dihapus. Avatar kembali memakai inisial.');
        }
    } catch (RuntimeException $ex) {
        rsFlash('err', $ex->getMessage());
    } catch (PDOException $ex) {
        error_log('[resepsionis/profil] ' . $ex->getMessage());
        rsFlash('err', 'Foto profil belum dapat diproses. Silakan coba lagi.');
    }

    $this->redirect('resepsionis/profil');
}

$flash = rsAmbilFlash();
$staf = null;
$fotoPath = '';

try {
    $st = $pdo->prepare(
        'SELECT nama, jabatan, email, no_telepon, tanggal_masuk
         FROM karyawan
         WHERE id_karyawan = :id'
    );
    $st->execute(['id' => $idStaf]);
    $staf = $st->fetch(PDO::FETCH_ASSOC);
    $fotoPath = hk_foto_path($pdo, $idStaf);
} catch (PDOException $ex) {
    error_log('[resepsionis/profil] ' . $ex->getMessage());
}

if (!$staf) {
    $this->redirect('auth/logout');
}

        $this->view('resepsionis/profil', get_defined_vars());
    }
}
