<?php
namespace App\Controllers\Customer;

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

final class ProfilController extends BaseCustomerController
{
    /** Halaman lama: customer/profil.php */
    public function index(): void
    {
        extract($this->boot());

$id_pelanggan = (int) $_SESSION['id_pelanggan'];
$pesan = '';
$jenis_pesan = '';

$stmt = $pdo->prepare('SELECT id_pelanggan, nama_pelanggan, email, no_telepon, alamat, tanggal_daftar, foto_profil FROM pelanggan WHERE id_pelanggan = :id');
$stmt->execute(['id' => $id_pelanggan]);
$pelanggan = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pelanggan) {
    session_destroy();
    $this->redirect('auth/login');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hk_csrf_valid($_POST['csrf_token'] ?? '')) {
    $_POST = [];
    $pesan = 'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.';
    $jenis_pesan = 'danger';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_profil'])) {
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    if ($nama === '') {
        $pesan = 'Nama lengkap wajib diisi.';
        $jenis_pesan = 'danger';
    } else {
        try {
            $stmt = $pdo->prepare('UPDATE pelanggan SET nama_pelanggan = :nama, no_telepon = :telepon, alamat = :alamat WHERE id_pelanggan = :id');
            $stmt->execute([
                'nama' => $nama,
                'telepon' => $telepon !== '' ? $telepon : null,
                'alamat' => $alamat !== '' ? $alamat : null,
                'id' => $id_pelanggan,
            ]);
            $_SESSION['nama'] = $_SESSION['nama_pelanggan'] = $nama;
            $pesan = 'Profil berhasil diperbarui.';
            $jenis_pesan = 'success';
            $stmt = $pdo->prepare('SELECT id_pelanggan, nama_pelanggan, email, no_telepon, alamat, tanggal_daftar, foto_profil FROM pelanggan WHERE id_pelanggan = :id');
            $stmt->execute(['id' => $id_pelanggan]);
            $pelanggan = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Update profil gagal: ' . $e->getMessage());
            $pesan = 'Profil gagal diperbarui. Silakan coba lagi.';
            $jenis_pesan = 'danger';
        }
    }
    if ($jenis_pesan === 'danger') {
        $pelanggan['nama_pelanggan'] = $nama;
        $pelanggan['no_telepon'] = $telepon;
        $pelanggan['alamat'] = $alamat;
    }
}

$foto = $pelanggan['foto_profil'] ?? '';
$path_foto = '';
if ($foto !== '' && is_file(PUBLIC_PATH . '/' . ltrim($foto, '/\\'))) {
    $path_foto = '../' . ltrim($foto, '/\\');
}
$nama = trim($pelanggan['nama_pelanggan'] ?? 'Pelanggan');
$inisial = strtoupper(mb_substr($nama, 0, 1, 'UTF-8'));
$bulanIndonesia = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggal_daftar = '-';
if (!empty($pelanggan['tanggal_daftar'])) {
    $ts = strtotime($pelanggan['tanggal_daftar']);
    if ($ts !== false) $tanggal_daftar = date('d', $ts) . ' ' . $bulanIndonesia[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}
$hk_ctx = hk_context($pdo, $id_pelanggan);

        $this->view('customer/profil', get_defined_vars());
    }

    /** Halaman lama: customer/upload_foto.php */
    public function uploadFoto(): void
    {
        extract($this->boot());

// Pastikan customer sudah login.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/profil');
}

if (!hk_csrf_valid($_POST['csrf_token'] ?? '')) {
    hk_flash_set('error', 'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.', 'Foto belum diperbarui');
    $this->redirect('customer/profil');
}

$id_pelanggan = $_SESSION['id_pelanggan'];

// Pastikan file foto dipilih.
if (
    !isset($_FILES['foto_profil']) ||
    $_FILES['foto_profil']['error'] !== UPLOAD_ERR_OK
) {
    hk_flash_set('error', 'Pilih foto terlebih dahulu.', 'Foto profil');
    $this->redirect('customer/profil');
}

$file = $_FILES['foto_profil'];

if ($file['size'] > 2 * 1024 * 1024) {
    hk_flash_set('error', 'Ukuran foto maksimal 2 MB.', 'Foto profil');
    $this->redirect('customer/profil');
}

$finfo = new \finfo(\FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$jenis_gambar = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($jenis_gambar[$mime])) {
    hk_flash_set('error', 'Format foto harus JPG, PNG, atau WEBP.', 'Foto profil');

    $this->redirect('customer/profil');
}

// Tentukan folder penyimpanan foto.
$folder = PUBLIC_PATH . '/uploads/profil/';

if (!is_dir($folder)) {
    if (!mkdir($folder, 0755, true)) {
        hk_flash_set('error', 'Folder penyimpanan foto gagal dibuat.', 'Foto profil');

        $this->redirect('customer/profil');
    }
}

// Buat nama file unik.
$nama_file = bin2hex(random_bytes(16))
    . '.'
    . $jenis_gambar[$mime];

$tujuan_file = $folder . $nama_file;

$stmt = $pdo->prepare("
    SELECT foto_profil
    FROM pelanggan
    WHERE id_pelanggan = :id
");

$stmt->execute(['id' => $id_pelanggan]);
$foto_lama = $stmt->fetchColumn();

if (!move_uploaded_file($file['tmp_name'], $tujuan_file)) {
    hk_flash_set('error', 'Foto gagal diunggah. Silakan coba lagi.', 'Foto profil');

    $this->redirect('customer/profil');
}

try {
    $lokasi_foto = 'uploads/profil/' . $nama_file;

    $stmt = $pdo->prepare("
        UPDATE pelanggan
        SET foto_profil = :foto
        WHERE id_pelanggan = :id
    ");

    $stmt->execute([
        'foto' => $lokasi_foto,
        'id'   => $id_pelanggan
    ]);

    if (
        $foto_lama &&
        preg_match(
            '~\Auploads/profil/[a-f0-9]{32}\.(jpg|png|webp)\z~',
            $foto_lama
        )
    ) {
        $file_lama = PUBLIC_PATH . '/' . $foto_lama;

        if (is_file($file_lama)) {
            unlink($file_lama);
        }
    }

    hk_flash_set('success', 'Foto profil berhasil diperbarui!', 'Foto profil');

} catch (PDOException $e) {
    if (is_file($tujuan_file)) {
        unlink($tujuan_file);
    }

    error_log('Upload foto gagal: ' . $e->getMessage());

    hk_flash_set('error', 'Foto gagal disimpan ke database.', 'Foto profil');
}

$this->redirect('customer/profil');

    }
}
