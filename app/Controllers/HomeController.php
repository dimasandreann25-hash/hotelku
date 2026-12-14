<?php
namespace App\Controllers;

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

final class HomeController extends BasePublicController
{
    /** Halaman lama: index.php */
    public function index(): void
    {
        // Landing page berisi katalog statis, jadi tidak perlu gagal hanya
        // karena database belum dikonfigurasi atau sedang tidak tersedia.
        require_once BASE_PATH . '/app/Helpers/pages/public_index.php';

/* ---------- DATA & HELPER ---------- */



/* Foto galeri per kamar: letakkan file di folder img/kamar/ dengan nama
   {slug}-{urutan}.jpg  (jpg/jpeg/png/webp semua boleh). Urutan:
   1 = tempat tidur, 2 = sudut dari pintu masuk, 3 = dekorasi, 4 = kamar mandi.
   Contoh: img/kamar/deluxe-3.jpg */

$labelFoto = [1 => 'Tempat tidur', 2 => 'Dari pintu masuk', 3 => 'Dekorasi kamar', 4 => 'Kamar mandi'];
$cropFoto = [
    2 => ['label' => 'Tampilan dekat, kiri',   'scale' => 1.5, 'x' => '12%', 'y' => '65%'],
    3 => ['label' => 'Tampilan dekat, tengah', 'scale' => 1.5, 'x' => '50%', 'y' => '50%'],
    4 => ['label' => 'Tampilan dekat, kanan',  'scale' => 1.5, 'x' => '88%', 'y' => '40%'],
];

$checkin  = $_GET['checkin']  ?? '';
$checkout = $_GET['checkout'] ?? '';
$tipeTerpilih = $_GET['tipe'] ?? '';

$malam = 0;
$d1 = DateTime::createFromFormat('Y-m-d', $checkin);
$d2 = DateTime::createFromFormat('Y-m-d', $checkout);
if ($d1 && $d2 && $d2 > $d1) { $malam = (int)$d1->diff($d2)->days; }

$daftarTipeKamar = [
    1 => 'Standard Room', 2 => 'Deluxe Room', 3 => 'Suite Room',
    4 => 'Family Room',   5 => 'Presidential Suite',
];

/* 'spek' = daftar baris detail (label => nilai). Ubah/tambah sesuai data kamar asli Anda,
   misalnya 'Luas' => '32 m²' atau 'Tempat tidur' => '1 King'.
   'foto' = foto bawaan untuk slide 1 bila img/kamar/{slug}-1.* belum ada. */
$kamar = [
    [
        'id' => 1, 'slug' => 'standard', 'kategori' => 'Kamar', 'nama' => 'Standard Room', 'harga' => 350000,
        'desc' => 'Kamar nyaman dengan fasilitas dasar untuk 2 orang.',
        'foto' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=80',
        'spek' => ['Kapasitas' => 'Maksimal 2 orang', 'Isi kamar' => 'Lemari, meja rias, kamar mandi dalam', 'Internet' => 'WiFi gratis'],
    ],
    [
        'id' => 2, 'slug' => 'deluxe', 'kategori' => 'Kamar', 'nama' => 'Deluxe Room', 'harga' => 500000,
        'desc' => 'Kamar lebih luas dengan fasilitas yang lebih lengkap.',
        'foto' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1400&q=80',
        'spek' => ['Ruang' => 'Lebih luas dari Standard', 'Isi kamar' => 'Sofa, meja kerja, TV, kamar mandi dalam', 'Internet' => 'WiFi gratis'],
    ],
    [
        'id' => 3, 'slug' => 'suite', 'kategori' => 'Suite', 'nama' => 'Suite Room', 'harga' => 850000,
        'desc' => 'Kamar luas dengan ruang keluarga dan fasilitas premium.',
        'foto' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=80',
        'spek' => ['Ruang' => 'Ada ruang keluarga', 'Isi kamar' => 'Ruang duduk, bathtub, kamar mandi dalam', 'Internet' => 'WiFi gratis'],
    ],
    [
        'id' => 4, 'slug' => 'family', 'kategori' => 'Kamar', 'nama' => 'Family Room', 'harga' => 750000,
        'desc' => 'Ruang lebih lapang untuk menikmati waktu bersama keluarga.',
        'foto' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1400&q=80',
        'spek' => ['Cocok untuk' => 'Keluarga', 'Tempat tidur' => '2 tempat tidur', 'Isi kamar' => 'Ruang duduk, bathtub, kamar mandi dalam', 'Internet' => 'WiFi gratis'],
    ],
    [
        'id' => 5, 'slug' => 'presidential', 'kategori' => 'Suite', 'nama' => 'Presidential Suite', 'harga' => 1500000,
        'desc' => 'Pilihan paling eksklusif dengan ruang luas dan nuansa kemewahan.',
        'foto' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1400&q=80',
        'spek' => ['Ruang' => 'Luas, nuansa mewah', 'Isi kamar' => 'Ruang duduk, bathtub, kamar mandi dalam', 'Internet' => 'WiFi gratis'],
    ],
];

        $this->view('public/index', get_defined_vars());
    }
}
