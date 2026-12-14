<?php
namespace App\Controllers\Admin;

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

final class ProfilController extends BaseAdminController
{
    /** Halaman lama: admin/profil.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_profil.php';

/**
 * Profil Admin.
 * Use case Admin: Mengelola Profil -> include: Mengubah Data Profil.
 * Data admin disimpan di tabel karyawan (jabatan admin / general manager).
 */

// ========================================
// CEK HAK AKSES ADMIN
// ========================================

$idAdmin = (int) $_SESSION['id_karyawan'];
$namaAdmin = $_SESSION['nama'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

$token = admin_csrf();
$pesan = '';
$jenisPesan = 'success';



try {
    $admin = ambilAdmin($pdo, $idAdmin);
} catch (PDOException $ex) {
    error_log('Profil admin gagal dimuat: ' . $ex->getMessage());
    $admin = false;
}

if (!$admin) {
    $this->redirect('auth/logout');
}

// ========================================
// PROSES UBAH DATA PROFIL
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'ubah_profil') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $telepon = trim((string) ($_POST['no_telepon'] ?? ''));

    if (!admin_csrf_valid($_POST['csrf_token'] ?? '')) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $jenisPesan = 'danger';
    } elseif ($nama === '' || mb_strlen($nama) > 100) {
        $pesan = 'Nama wajib diisi dan maksimal 100 karakter.';
        $jenisPesan = 'danger';
    } elseif ($email === '' || mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'danger';
    } elseif ($telepon !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $telepon)) {
        $pesan = 'Nomor telepon hanya boleh berisi angka, spasi, tanda + atau -, sepanjang 8 sampai 20 karakter.';
        $jenisPesan = 'danger';
    } else {
        try {
            // Email dipakai untuk login, jadi harus unik di karyawan dan pelanggan.
            $cek = $pdo->prepare(
                'SELECT 1 FROM karyawan WHERE LOWER(email) = LOWER(:e) AND id_karyawan <> :id
                 UNION ALL
                 SELECT 1 FROM pelanggan WHERE LOWER(email) = LOWER(:e2)'
            );
            $cek->execute(['e' => $email, 'id' => $idAdmin, 'e2' => $email]);

            if ($cek->fetch()) {
                $pesan = 'Email tersebut sudah digunakan akun lain.';
                $jenisPesan = 'danger';
            } else {
                $upd = $pdo->prepare(
                    'UPDATE karyawan
                     SET nama = :nama, email = :email, no_telepon = :telepon
                     WHERE id_karyawan = :id'
                );
                $upd->execute([
                    'nama' => $nama,
                    'email' => $email,
                    'telepon' => $telepon !== '' ? $telepon : null,
                    'id' => $idAdmin,
                ]);

                $_SESSION['nama'] = $nama;
                $_SESSION['email'] = $email;
                $namaAdmin = $nama;

                $admin = ambilAdmin($pdo, $idAdmin);
                $pesan = 'Data profil berhasil diperbarui.';
            }
        } catch (PDOException $ex) {
            error_log('Ubah profil admin gagal: ' . $ex->getMessage());
            $pesan = 'Data profil belum dapat disimpan. Silakan coba lagi.';
            $jenisPesan = 'danger';
        }
    }

    if ($jenisPesan === 'danger') {
        $admin['nama'] = $nama;
        $admin['email'] = $email;
        $admin['no_telepon'] = $telepon;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['aksi'] ?? '', ['foto_unggah', 'foto_hapus'], true)) {
    try {
        if (!admin_csrf_valid($_POST['csrf_token'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
        }

        if ($_POST['aksi'] === 'foto_unggah') {
            hk_foto_ganti($pdo, $idAdmin, $_FILES['foto'] ?? []);
            hk_flash_set('success', 'Foto profil Anda berhasil diperbarui.', 'Foto profil diperbarui');
        } else {
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }
            hk_foto_hapus($pdo, $idAdmin);
            hk_flash_set('success', 'Foto profil dihapus. Avatar kembali memakai ikon bawaan.', 'Foto profil dihapus');
        }

        $this->redirect('admin/profil');
    } catch (RuntimeException $ex) {
        $pesan = $ex->getMessage();
        $jenisPesan = 'danger';
    } catch (PDOException $ex) {
        error_log('Foto profil admin gagal: ' . $ex->getMessage());
        $pesan = 'Foto profil belum dapat diproses. Silakan coba lagi.';
        $jenisPesan = 'danger';
    }
}

try {
    $fotoPath = hk_foto_path($pdo, $idAdmin);
} catch (PDOException $ex) {
    error_log('Foto profil admin gagal dimuat: ' . $ex->getMessage());
    $fotoPath = '';
}

        $this->view('admin/profil', get_defined_vars());
    }
}
