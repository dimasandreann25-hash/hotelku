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

final class KaryawanController extends BaseAdminController
{
    /** Halaman lama: admin/karyawan.php */
    public function index(): void
    {
        extract($this->boot());

// ========================================
// CEK AKSES ADMIN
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
// PROSES FORM
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    try {
        if (!hk_csrf_valid($_POST['_csrf'] ?? '')) {
            throw new Exception('Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.');
        }

        // ------------------------------------
        // TAMBAH KARYAWAN
        // ------------------------------------
        if ($aksi === 'tambah') {
            $nama = trim($_POST['nama'] ?? '');
            $jabatan = trim($_POST['jabatan'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telepon = trim($_POST['no_telepon'] ?? '');
            $tanggal_masuk = $_POST['tanggal_masuk'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($nama === '' || $jabatan === '' || $email === '') {
                throw new Exception(
                    'Nama, jabatan, dan email wajib diisi.'
                );
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Format email tidak valid.');
            }

            if ($password === '') {
                throw new Exception('Password wajib diisi untuk karyawan baru.');
            }

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM karyawan
                WHERE LOWER(email) = LOWER(:email)
            ");
            $stmt->execute([':email' => $email]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new Exception('Email tersebut sudah digunakan.');
            }

            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO karyawan
                    (nama, jabatan, email, no_telepon, tanggal_masuk, password)
                VALUES
                    (:nama, :jabatan, :email, :telepon, :tanggal_masuk, :password)
            ");

            $stmt->execute([
                ':nama' => $nama,
                ':jabatan' => $jabatan,
                ':email' => $email,
                ':telepon' => $telepon !== '' ? $telepon : null,
                ':tanggal_masuk' => $tanggal_masuk !== '' ? $tanggal_masuk : null,
                ':password' => $hashPassword
            ]);

            hk_pesan_key_set('tambah');
            $this->redirect('admin/karyawan');
        }

        // ------------------------------------
        // EDIT KARYAWAN
        // ------------------------------------
        elseif ($aksi === 'edit') {
            $id = filter_input(
                INPUT_POST,
                'id_karyawan',
                FILTER_VALIDATE_INT
            );

            $nama = trim($_POST['nama'] ?? '');
            $jabatan = trim($_POST['jabatan'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telepon = trim($_POST['no_telepon'] ?? '');
            $tanggal_masuk = $_POST['tanggal_masuk'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!$id || $nama === '' || $jabatan === '' || $email === '') {
                throw new Exception('Data karyawan belum lengkap.');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Format email tidak valid.');
            }

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM karyawan
                WHERE LOWER(email) = LOWER(:email)
                  AND id_karyawan <> :id
            ");

            $stmt->execute([
                ':email' => $email,
                ':id' => $id
            ]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new Exception('Email tersebut sudah digunakan karyawan lain.');
            }

            if ($password !== '') {
                $hashPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    UPDATE karyawan
                    SET nama = :nama,
                        jabatan = :jabatan,
                        email = :email,
                        no_telepon = :telepon,
                        tanggal_masuk = :tanggal_masuk,
                        password = :password
                    WHERE id_karyawan = :id
                ");

                $stmt->execute([
                    ':nama' => $nama,
                    ':jabatan' => $jabatan,
                    ':email' => $email,
                    ':telepon' => $telepon !== '' ? $telepon : null,
                    ':tanggal_masuk' => $tanggal_masuk !== '' ? $tanggal_masuk : null,
                    ':password' => $hashPassword,
                    ':id' => $id
                ]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE karyawan
                    SET nama = :nama,
                        jabatan = :jabatan,
                        email = :email,
                        no_telepon = :telepon,
                        tanggal_masuk = :tanggal_masuk
                    WHERE id_karyawan = :id
                ");

                $stmt->execute([
                    ':nama' => $nama,
                    ':jabatan' => $jabatan,
                    ':email' => $email,
                    ':telepon' => $telepon !== '' ? $telepon : null,
                    ':tanggal_masuk' => $tanggal_masuk !== '' ? $tanggal_masuk : null,
                    ':id' => $id
                ]);
            }

            hk_pesan_key_set('edit');
            $this->redirect('admin/karyawan');
        }

        // ------------------------------------
        // HAPUS KARYAWAN
        // ------------------------------------
        elseif ($aksi === 'hapus') {
            $id = filter_input(
                INPUT_POST,
                'id_karyawan',
                FILTER_VALIDATE_INT
            );

            if (!$id) {
                throw new Exception('ID karyawan tidak valid.');
            }

            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new Exception('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }

            $emailLogin = $_SESSION['email'] ?? '';

            $stmt = $pdo->prepare("
                SELECT email
                FROM karyawan
                WHERE id_karyawan = :id
            ");
            $stmt->execute([':id' => $id]);
            $karyawanHapus = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$karyawanHapus) {
                throw new Exception('Data karyawan tidak ditemukan.');
            }

            if (
                $emailLogin !== '' &&
                strcasecmp($emailLogin, $karyawanHapus['email']) === 0
            ) {
                throw new Exception('Akun yang sedang digunakan tidak dapat dihapus.');
            }

            $stmt = $pdo->prepare("
                DELETE FROM karyawan
                WHERE id_karyawan = :id
            ");
            $stmt->execute([':id' => $id]);

            hk_pesan_key_set('hapus');
            $this->redirect('admin/karyawan');
        }

    } catch (PDOException $ex) {
        $pesan = 'Operasi gagal. Periksa koneksi database atau relasi data karyawan.';
        $jenis_pesan = 'danger';
    } catch (Exception $ex) {
        $pesan = $ex->getMessage();
        $jenis_pesan = 'danger';
    }
}

// ========================================
// PESAN SETELAH REDIRECT
// ========================================
$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {
    $daftarPesan = [
        'tambah' => 'Karyawan berhasil ditambahkan.',
        'edit' => 'Data karyawan berhasil diperbarui.',
        'hapus' => 'Data karyawan berhasil dihapus.'
    ];

    if (isset($daftarPesan[$hkKunci])) {
        $pesan = $daftarPesan[$hkKunci];
        $jenis_pesan = 'success';
    }
}

// ========================================
// PENCARIAN KARYAWAN
// ========================================
$cari = trim($_GET['cari'] ?? '');

$sql = "
    SELECT
        id_karyawan,
        nama,
        jabatan,
        email,
        no_telepon,
        tanggal_masuk
    FROM karyawan
";

$params = [];

if ($cari !== '') {
    $sql .= "
        WHERE nama ILIKE :cari1
           OR email ILIKE :cari2
           OR jabatan ILIKE :cari3
    ";

    $kataCari = '%' . $cari . '%';

    $params = [
        ':cari1' => $kataCari,
        ':cari2' => $kataCari,
        ':cari3' => $kataCari
    ];
}

$sql .= " ORDER BY id_karyawan DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$karyawan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// STATISTIK KARYAWAN
// ========================================
$stmt = $pdo->query("
    SELECT
        COUNT(*) AS total_karyawan,
        COUNT(*) FILTER (
            WHERE LOWER(TRIM(jabatan)) IN ('front office', 'resepsionis')
        ) AS total_front_office,
        COUNT(*) FILTER (
            WHERE LOWER(jabatan) IN (
                'general manager',
                'assistant general manager'
            )
        ) AS total_manajemen
    FROM karyawan
");

$statistik = $stmt->fetch(PDO::FETCH_ASSOC);

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

        $this->view('admin/karyawan', get_defined_vars());
    }
}
