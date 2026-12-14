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

final class TipeKamarController extends BaseAdminController
{
    /** Halaman lama: admin/tipe_kamar.php */
    public function index(): void
    {
        extract($this->boot());
        $tipeModel = new \App\Models\TipeKamar();
        require_once BASE_PATH . '/app/Helpers/pages/admin_tipe_kamar.php';

$namaAdmin = $_SESSION['nama'] ?? 'Administrator';

$tanggalHariIni = date('d F Y');

$jam = (int) date('H');

if ($jam >= 5 && $jam < 11) {
    $sapaan = 'Selamat Pagi';
} elseif ($jam >= 11 && $jam < 15) {
    $sapaan = 'Selamat Siang';
} elseif ($jam >= 15 && $jam < 18) {
    $sapaan = 'Selamat Sore';
} else {
    $sapaan = 'Selamat Malam';
}
$pesan = '';
$jenisPesan = 'success';

// Format mata uang rupiah


// Mengamankan output HTML


// ============================================
// PROSES TAMBAH, EDIT, DAN HAPUS TIPE KAMAR
// ============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    try {
        // Perlindungan CSRF: semua aksi tulis wajib membawa token sesi yang valid
        if (!hk_csrf_valid($_POST['_csrf'] ?? '')) {
            throw new Exception(
                'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.'
            );
        }

        // ----------------------------------------
        // TAMBAH TIPE KAMAR
        // ----------------------------------------
        if ($aksi === 'tambah') {
            $namaTipe = trim($_POST['nama_tipe'] ?? '');
            $kapasitas = filter_var(
                $_POST['kapasitas'] ?? null,
                FILTER_VALIDATE_INT
            );
            $harga = trim($_POST['harga_permalam'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (
                $namaTipe === '' ||
                $kapasitas === false ||
                $kapasitas === null ||
                $kapasitas < 1 ||
                $harga === '' ||
                !is_numeric($harga) ||
                (float) $harga < 0
            ) {
                throw new Exception(
                    'Nama tipe, kapasitas, dan harga harus diisi dengan benar.'
                );
            }

            // Validasi panjang nama
            if (mb_strlen($namaTipe) > 100) {
                throw new Exception(
                    'Nama tipe kamar maksimal 100 karakter.'
                );
            }

            if ($tipeModel->namaSudahAda($namaTipe)) {
                throw new Exception(
                    'Nama tipe kamar tersebut sudah tersedia.'
                );
            }

            $tipeModel->tambah($namaTipe, $kapasitas, $harga, $deskripsi !== '' ? $deskripsi : null);

            hk_flash_set(
                'success',
                'Tipe kamar “' . $namaTipe . '” berhasil ditambahkan ke daftar.',
                'Tipe kamar ditambahkan'
            );
            $this->redirect("admin/tipe_kamar");
        }

        // ----------------------------------------
        // EDIT TIPE KAMAR
        // ----------------------------------------
        elseif ($aksi === 'edit') {
            $idTipe = filter_var(
                $_POST['id_tipe_kamar'] ?? null,
                FILTER_VALIDATE_INT
            );

            $namaTipe = trim($_POST['nama_tipe'] ?? '');

            $kapasitas = filter_var(
                $_POST['kapasitas'] ?? null,
                FILTER_VALIDATE_INT
            );

            $harga = trim($_POST['harga_permalam'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (
                $idTipe === false ||
                $idTipe === null ||
                $idTipe < 1 ||
                $namaTipe === '' ||
                $kapasitas === false ||
                $kapasitas === null ||
                $kapasitas < 1 ||
                $harga === '' ||
                !is_numeric($harga) ||
                (float) $harga < 0
            ) {
                throw new Exception(
                    'Data tipe kamar untuk diperbarui tidak valid.'
                );
            }

            if (mb_strlen($namaTipe) > 100) {
                throw new Exception(
                    'Nama tipe kamar maksimal 100 karakter.'
                );
            }

            if ($tipeModel->namaSudahAda($namaTipe, $idTipe)) {
                throw new Exception(
                    'Nama tipe kamar sudah digunakan oleh tipe lain.'
                );
            }

            $barisBerubah = $tipeModel->ubah($idTipe, $namaTipe, $kapasitas, $harga, $deskripsi !== '' ? $deskripsi : null);

            if ($barisBerubah === 0) {
                if (!$tipeModel->ada($idTipe)) {
                    throw new Exception(
                        'Tipe kamar yang ingin diedit tidak ditemukan.'
                    );
                }
            }

            hk_flash_set(
                'success',
                'Perubahan pada tipe kamar “' . $namaTipe . '” berhasil disimpan.',
                'Perubahan tersimpan'
            );
            $this->redirect("admin/tipe_kamar");
        }

        // ----------------------------------------
        // HAPUS TIPE KAMAR
        // ----------------------------------------
        elseif ($aksi === 'hapus') {
            $idTipe = filter_var(
                $_POST['id_tipe_kamar'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $idTipe === false ||
                $idTipe === null ||
                $idTipe < 1
            ) {
                throw new Exception('ID tipe kamar tidak valid.');
            }

            // Penghapusan wajib melalui konfirmasi dua langkah di antarmuka
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new Exception(
                    'Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.'
                );
            }

            $namaDihapus = $tipeModel->namaById($idTipe);

            if ($namaDihapus === false) {
                throw new Exception(
                    'Tipe kamar tidak ditemukan atau sudah dihapus.'
                );
            }

            if ($tipeModel->jumlahKamar($idTipe) > 0) {
                throw new Exception(
                    'Tipe kamar tidak dapat dihapus karena masih digunakan oleh data kamar. Ubah atau hapus data kamar terkait terlebih dahulu.'
                );
            }

            // Riwayat reservasi harus tetap utuh: tipe yang pernah dipesan tidak boleh dihapus
            if ($tipeModel->jumlahReservasi($idTipe) > 0) {
                throw new Exception(
                    'Tipe kamar tidak dapat dihapus karena sudah tercatat pada data reservasi. Riwayat reservasi harus tetap utuh.'
                );
            }

            // Tabel favorit memakai ON DELETE CASCADE: hitung dulu agar bisa diberitahukan
            $jumlahFavorit = $tipeModel->jumlahFavorit($idTipe);

            if ($tipeModel->hapus($idTipe) === 0) {
                throw new Exception(
                    'Tipe kamar tidak ditemukan atau sudah dihapus.'
                );
            }

            $infoTambahan = $jumlahFavorit > 0
                ? ' ' . $jumlahFavorit . ' daftar favorit pelanggan yang terkait ikut dihapus.'
                : '';

            hk_flash_set(
                'success',
                'Tipe kamar “' . $namaDihapus . '” berhasil dihapus.' . $infoTambahan,
                'Tipe kamar dihapus'
            );
            $this->redirect("admin/tipe_kamar");
        }

        else {
            throw new Exception('Aksi yang diminta tidak dikenali.');
        }

    } catch (PDOException $ex) {
        error_log('[tipe_kamar] ' . $ex->getMessage());

        if ($ex->getCode() === '23503') {
            $pesan = 'Data ini masih terhubung dengan data lain sehingga tidak dapat diubah atau dihapus.';
        } else {
            $pesan = 'Operasi database gagal. Periksa kembali data dan relasi tabel.';
        }

        $jenisPesan = 'danger';
    } catch (Exception $ex) {
        $pesan = $ex->getMessage();
        $jenisPesan = 'danger';
    }
}

// ============================================
// PESAN NOTIFIKASI
// ============================================


// ============================================
// PENCARIAN TIPE KAMAR
// ============================================

$pencarian = trim($_GET['cari'] ?? '');

$daftarTipe = $tipeModel->daftar($pencarian);

$totalTipe = count($daftarTipe);
$totalKamar = 0;
$hargaTermurah = null;
$hargaTermahal = null;

foreach ($daftarTipe as $tipe) {
    $totalKamar += (int) $tipe['jumlah_kamar'];

    $harga = (float) $tipe['harga_permalam'];

    if ($hargaTermurah === null || $harga < $hargaTermurah) {
        $hargaTermurah = $harga;
    }

    if ($hargaTermahal === null || $harga > $hargaTermahal) {
        $hargaTermahal = $harga;
    }
}

// ============================================
// DATA UNTUK FORM EDIT
// ============================================

$tipeEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = filter_var(
        $_GET['edit'],
        FILTER_VALIDATE_INT
    );

    if ($idEdit !== false && $idEdit !== null && $idEdit > 0) {
        $tipeEdit = $tipeModel->cari($idEdit) ?: false;

        if (!$tipeEdit) {
            $pesan = 'Tipe kamar yang ingin diedit tidak ditemukan.';
            $jenisPesan = 'danger';
        }
    } else {
        $pesan = 'ID tipe kamar tidak valid.';
        $jenisPesan = 'danger';
    }
}

$modeEdit = $tipeEdit !== null;

        $this->view('admin/tipe_kamar', get_defined_vars());
    }
}
