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

final class PelangganController extends BaseAdminController
{
    /** Halaman lama: admin/pelanggan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_pelanggan.php';

// ========================================
// CEK HAK AKSES ADMIN
// ========================================

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

// ========================================
// FUNGSI FORMAT DATA
// ========================================




// ========================================
// NOTIFIKASI
// ========================================
$pesan = '';
$jenisPesan = 'success';

$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {
    $notifikasi = [
        'tambah' => 'Pelanggan berhasil ditambahkan.',
        'edit' => 'Data pelanggan berhasil diperbarui.',
        'hapus' => 'Data pelanggan berhasil dihapus.'
    ];

    if (isset($notifikasi[$hkKunci])) {
        $pesan = $notifikasi[$hkKunci];
    }
}

// ========================================
// PROSES TAMBAH PELANGGAN
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hk_csrf_valid($_POST['_csrf'] ?? '')) {
    $_POST = [];
    $pesan = 'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.';
    $jenisPesan = 'danger';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_pelanggan'])) {
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = 'Nama, email, dan password wajib diisi.';
        $jenisPesan = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'danger';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
        $jenisPesan = 'danger';
    } else {
        try {
            $cekEmail = $pdo->prepare(
                "SELECT id_pelanggan
                 FROM pelanggan
                 WHERE LOWER(email) = LOWER(:email)"
            );

            $cekEmail->execute(['email' => $email]);

            if ($cekEmail->fetch()) {
                $pesan = 'Email tersebut sudah digunakan pelanggan lain.';
                $jenisPesan = 'danger';
            } else {
                $sql = "INSERT INTO pelanggan
                        (nama_pelanggan, email, no_telepon, alamat,
                         tanggal_daftar, password)
                        VALUES
                        (:nama, :email, :telepon, :alamat,
                         CURRENT_DATE, :password)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'nama' => $nama,
                    'email' => $email,
                    'telepon' => $telepon !== '' ? $telepon : null,
                    'alamat' => $alamat !== '' ? $alamat : null,
                    'password' => password_hash($password, PASSWORD_DEFAULT)
                ]);

                hk_pesan_key_set('tambah');
                $this->redirect('admin/pelanggan');
            }
        } catch (PDOException $ex) {
            $pesan = 'Gagal menambahkan pelanggan. Periksa kembali data database.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// PROSES EDIT PELANGGAN
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pelanggan'])) {
    $id = filter_var($_POST['id_pelanggan'] ?? null, FILTER_VALIDATE_INT);
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$id || $nama === '' || $email === '') {
        $pesan = 'ID, nama, dan email pelanggan harus valid.';
        $jenisPesan = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'danger';
    } elseif ($password !== '' && strlen($password) < 8) {
        $pesan = 'Password baru minimal 8 karakter.';
        $jenisPesan = 'danger';
    } else {
        try {
            $cekEmail = $pdo->prepare(
                "SELECT id_pelanggan
                 FROM pelanggan
                 WHERE LOWER(email) = LOWER(:email)
                   AND id_pelanggan <> :id"
            );

            $cekEmail->execute([
                'email' => $email,
                'id' => $id
            ]);

            if ($cekEmail->fetch()) {
                $pesan = 'Email sudah digunakan pelanggan lain.';
                $jenisPesan = 'danger';
            } else {
                if ($password !== '') {
                    $sql = "UPDATE pelanggan
                            SET nama_pelanggan = :nama,
                                email = :email,
                                no_telepon = :telepon,
                                alamat = :alamat,
                                password = :password
                            WHERE id_pelanggan = :id";

                    $parameter = [
                        'nama' => $nama,
                        'email' => $email,
                        'telepon' => $telepon !== '' ? $telepon : null,
                        'alamat' => $alamat !== '' ? $alamat : null,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'id' => $id
                    ];
                } else {
                    $sql = "UPDATE pelanggan
                            SET nama_pelanggan = :nama,
                                email = :email,
                                no_telepon = :telepon,
                                alamat = :alamat
                            WHERE id_pelanggan = :id";

                    $parameter = [
                        'nama' => $nama,
                        'email' => $email,
                        'telepon' => $telepon !== '' ? $telepon : null,
                        'alamat' => $alamat !== '' ? $alamat : null,
                        'id' => $id
                    ];
                }

                $stmt = $pdo->prepare($sql);
                $stmt->execute($parameter);

                if ($stmt->rowCount() > 0) {
                    hk_pesan_key_set('edit');
                    $this->redirect('admin/pelanggan');
                }

                $cekPelanggan = $pdo->prepare(
                    "SELECT id_pelanggan FROM pelanggan WHERE id_pelanggan = :id"
                );
                $cekPelanggan->execute(['id' => $id]);

                if ($cekPelanggan->fetch()) {
                    hk_pesan_key_set('edit');
                    $this->redirect('admin/pelanggan');
                }

                $pesan = 'Pelanggan tidak ditemukan.';
                $jenisPesan = 'danger';
            }
        } catch (PDOException $ex) {
            $pesan = 'Gagal memperbarui data pelanggan.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// PROSES HAPUS PELANGGAN
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_pelanggan'])) {
    $id = filter_var($_POST['id_pelanggan'] ?? null, FILTER_VALIDATE_INT);

    if (!$id) {
        $pesan = 'ID pelanggan tidak valid.';
        $jenisPesan = 'danger';
    } elseif (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
        $pesan = 'Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.';
        $jenisPesan = 'danger';
    } else {
        try {
            $cekReservasi = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM reservasi
                 WHERE id_pelanggan = :id"
            );

            $cekReservasi->execute(['id' => $id]);

            if ((int) $cekReservasi->fetchColumn() > 0) {
                $pesan = 'Pelanggan tidak dapat dihapus karena memiliki data reservasi.';
                $jenisPesan = 'danger';
            } else {
                $hapus = $pdo->prepare(
                    "DELETE FROM pelanggan WHERE id_pelanggan = :id"
                );

                $hapus->execute(['id' => $id]);

                if ($hapus->rowCount() > 0) {
                    hk_pesan_key_set('hapus');
                    $this->redirect('admin/pelanggan');
                }

                $pesan = 'Pelanggan tidak ditemukan.';
                $jenisPesan = 'danger';
            }
        } catch (PDOException $ex) {
            $pesan = 'Gagal menghapus pelanggan karena masih terkait dengan data lain.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// PENCARIAN DAN PAGINATION
// ========================================
$cari = trim($_GET['cari'] ?? '');

$halaman = filter_var($_GET['halaman'] ?? 1, FILTER_VALIDATE_INT);
$halaman = max(1, $halaman ?: 1);

$batas = 10;
$offset = ($halaman - 1) * $batas;

try {
    $totalPelanggan = (int) $pdo->query(
        "SELECT COUNT(*) FROM pelanggan"
    )->fetchColumn();

    if ($cari !== '') {
        $sqlJumlah = "SELECT COUNT(*)
                      FROM pelanggan
                      WHERE nama_pelanggan ILIKE :cari
                         OR email ILIKE :cari
                         OR no_telepon ILIKE :cari";

        $stmtJumlah = $pdo->prepare($sqlJumlah);
        $stmtJumlah->execute(['cari' => "%{$cari}%"]);
        $totalHasil = (int) $stmtJumlah->fetchColumn();

        $sqlPelanggan = "SELECT *
                         FROM pelanggan
                         WHERE nama_pelanggan ILIKE :cari
                            OR email ILIKE :cari
                            OR no_telepon ILIKE :cari
                         ORDER BY id_pelanggan DESC
                         LIMIT :batas OFFSET :offset";

        $stmtPelanggan = $pdo->prepare($sqlPelanggan);
        $stmtPelanggan->bindValue(':cari', "%{$cari}%", PDO::PARAM_STR);
        $stmtPelanggan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmtPelanggan->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmtPelanggan->execute();

        $daftarPelanggan = $stmtPelanggan->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $totalHasil = $totalPelanggan;

        $sqlPelanggan = "SELECT *
                         FROM pelanggan
                         ORDER BY id_pelanggan DESC
                         LIMIT :batas OFFSET :offset";

        $stmtPelanggan = $pdo->prepare($sqlPelanggan);
        $stmtPelanggan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmtPelanggan->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmtPelanggan->execute();

        $daftarPelanggan = $stmtPelanggan->fetchAll(PDO::FETCH_ASSOC);
    }

    $totalHalaman = max(1, (int) ceil($totalHasil / $batas));
} catch (PDOException $ex) {
    $pesan = 'Gagal mengambil data pelanggan. Periksa koneksi dan struktur database.';
    $jenisPesan = 'danger';

    $daftarPelanggan = [];
    $totalPelanggan = 0;
    $totalHasil = 0;
    $totalHalaman = 1;
}

// ========================================
// DETAIL PELANGGAN
// ========================================
$detailPelanggan = null;

if (isset($_GET['detail'])) {
    $idDetail = filter_var($_GET['detail'], FILTER_VALIDATE_INT);

    if ($idDetail) {
        $stmtDetail = $pdo->prepare(
            "SELECT *
             FROM pelanggan
             WHERE id_pelanggan = :id"
        );

        $stmtDetail->execute(['id' => $idDetail]);
        $detailPelanggan = $stmtDetail->fetch(PDO::FETCH_ASSOC);
    }
}

// ========================================
// DATA UNTUK FORM EDIT
// ========================================
$editPelanggan = null;

if (isset($_GET['edit'])) {
    $idEdit = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($idEdit) {
        $stmtEdit = $pdo->prepare(
            "SELECT *
             FROM pelanggan
             WHERE id_pelanggan = :id"
        );

        $stmtEdit->execute(['id' => $idEdit]);
        $editPelanggan = $stmtEdit->fetch(PDO::FETCH_ASSOC);
    }
}

        $this->view('admin/pelanggan', get_defined_vars());
    }
}
