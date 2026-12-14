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

final class LayananController extends BaseAdminController
{
    /** Halaman lama: admin/layanan.php */
    public function index(): void
    {
        extract($this->boot());
        $layananModel = new \App\Models\LayananService();

// ========================================
// CEK LOGIN ADMIN
// ========================================

// ========================================
// FUNGSI BANTU
// ========================================




// ========================================
// NOTIFIKASI
// ========================================
$pesan = '';
$jenis_pesan = 'success';

// ========================================
// TAMBAH, EDIT, HAPUS LAYANAN
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    try {
        if (!hk_csrf_valid($_POST['_csrf'] ?? '')) {
            throw new Exception('Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.');
        }

        // TAMBAH LAYANAN
        if ($aksi === 'tambah') {
            $nama = trim($_POST['nama_service'] ?? '');
            $harga = $_POST['harga_service'] ?? '';
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if ($nama === '' || $harga === '' || !is_numeric($harga)) {
                throw new Exception('Nama dan harga layanan wajib diisi dengan benar.');
            }

            if ((float) $harga < 0) {
                throw new Exception('Harga layanan tidak boleh negatif.');
            }

            $layananModel->tambah($nama, $harga, $deskripsi);

            hk_pesan_key_set('tambah');
            $this->redirect('admin/layanan');
        }

        // EDIT LAYANAN
        elseif ($aksi === 'edit') {
            $id = filter_input(INPUT_POST, 'id_service', FILTER_VALIDATE_INT);
            $nama = trim($_POST['nama_service'] ?? '');
            $harga = $_POST['harga_service'] ?? '';
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (!$id || $nama === '' || $harga === '' || !is_numeric($harga)) {
                throw new Exception('Data layanan tidak valid.');
            }

            if ((float) $harga < 0) {
                throw new Exception('Harga layanan tidak boleh negatif.');
            }

            $layananModel->ubah($id, $nama, $harga, $deskripsi);

            hk_pesan_key_set('edit');
            $this->redirect('admin/layanan');
        }

        // HAPUS LAYANAN
        elseif ($aksi === 'hapus') {
            $id = filter_input(INPUT_POST, 'id_service', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('ID layanan tidak valid.');
            }

            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new Exception('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }

            $layananModel->hapus($id);

            hk_pesan_key_set('hapus');
            $this->redirect('admin/layanan');
        }
    } catch (PDOException $e) {
        $pesan = 'Operasi gagal. Periksa data atau relasi layanan pada database.';
        $jenis_pesan = 'danger';
    } catch (Exception $e) {
        $pesan = $e->getMessage();
        $jenis_pesan = 'danger';
    }
}

// ========================================
// PESAN SETELAH REDIRECT
// ========================================
$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {
    $daftar_pesan = [
        'tambah' => 'Layanan baru berhasil ditambahkan.',
        'edit' => 'Data layanan berhasil diperbarui.',
        'hapus' => 'Layanan berhasil dihapus.'
    ];

    if (isset($daftar_pesan[$hkKunci])) {
        $pesan = $daftar_pesan[$hkKunci];
        $jenis_pesan = 'success';
    }
}

// ========================================
// PENCARIAN
// ========================================
$cari = trim($_GET['cari'] ?? '');

$layanan = $layananModel->daftar($cari);

// ========================================
// STATISTIK
// ========================================
$statistik = $layananModel->statistik();

// ========================================
// DATA ADMIN
// ========================================
$nama_admin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggal_hari_ini = date('d F Y');

        $this->view('admin/layanan', get_defined_vars());
    }
}
