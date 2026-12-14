<?php
/** Daftar rute Hotelku. $router tersedia dari public/index.php. */

use App\Middleware\GuestMiddleware;
use App\Middleware\RoleMiddleware;

/* ===== public ===== */
$router->get('/', [App\Controllers\HomeController::class, 'index'], []);
$router->get('foto-profil', [App\Controllers\FotoProfilController::class, 'index'], [RoleMiddleware::class . ':admin,manajer,resepsionis,receptionist,karyawan']);

/* ===== auth ===== */
$router->page('auth/login', [App\Controllers\Auth\LoginController::class, 'index'], [GuestMiddleware::class]);
$router->page('auth/register', [App\Controllers\Auth\RegisterController::class, 'index'], [GuestMiddleware::class]);
$router->get('auth/logout', [App\Controllers\Auth\LogoutController::class, 'index'], [GuestMiddleware::class]);

/* ===== admin ===== */
$router->page('admin/biaya_tambahan', [App\Controllers\Admin\BiayaTambahanController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/dashboard', [App\Controllers\Admin\DashboardController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/kamar', [App\Controllers\Admin\KamarController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/karyawan', [App\Controllers\Admin\KaryawanController::class, 'index'], [RoleMiddleware::class . ':admin', App\Middleware\LevelMiddleware::class . ':gm']);
$router->page('admin/laporan', [App\Controllers\Admin\LaporanController::class, 'index'], [RoleMiddleware::class . ':admin', App\Middleware\LevelMiddleware::class . ':gm']);
$router->page('admin/layanan', [App\Controllers\Admin\LayananController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/notifikasi', [App\Controllers\Admin\NotifikasiController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/pelanggan', [App\Controllers\Admin\PelangganController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/pembayaran', [App\Controllers\Admin\PembayaranController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/pengajuan', [App\Controllers\Admin\PengajuanController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/pengaturan', [App\Controllers\Admin\PengaturanController::class, 'index'], [RoleMiddleware::class . ':admin', App\Middleware\LevelMiddleware::class . ':gm']);
$router->page('admin/profil', [App\Controllers\Admin\ProfilController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/reservasi', [App\Controllers\Admin\ReservasiController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->page('admin/tipe_kamar', [App\Controllers\Admin\TipeKamarController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->get('admin/notif', [App\Controllers\Admin\NotifController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->get('admin/stats', [App\Controllers\Admin\StatsController::class, 'index'], [RoleMiddleware::class . ':admin']);

/* ===== customer ===== */
$router->page('customer/bayar', [App\Controllers\Customer\BayarController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/biaya_tambahan', [App\Controllers\Customer\BiayaTambahanController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->post('customer/biaya_tambahan/proses', [App\Controllers\Customer\BiayaTambahanController::class, 'proses'], [RoleMiddleware::class . ':customer']);
$router->page('customer/cari_kamar', [App\Controllers\Customer\CariKamarController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/dashboard', [App\Controllers\Customer\DashboardController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/detail_reservasi', [App\Controllers\Customer\DetailReservasiController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/favorit', [App\Controllers\Customer\FavoritController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/favorit/tambah', [App\Controllers\Customer\FavoritController::class, 'tambah'], [RoleMiddleware::class . ':customer']);
$router->page('customer/invoice', [App\Controllers\Customer\InvoiceController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->get('customer/invoice/unduh', [App\Controllers\Customer\InvoiceController::class, 'unduh'], [RoleMiddleware::class . ':customer']);
$router->page('customer/layanan', [App\Controllers\Customer\LayananController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->post('customer/layanan/proses', [App\Controllers\Customer\LayananController::class, 'proses'], [RoleMiddleware::class . ':customer']);
$router->page('customer/notifikasi', [App\Controllers\Customer\NotifikasiController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/notifikasi/baca', [App\Controllers\Customer\NotifikasiController::class, 'baca'], [RoleMiddleware::class . ':customer']);
$router->page('customer/pembayaran', [App\Controllers\Customer\PembayaranController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->post('customer/pembayaran/proses', [App\Controllers\Customer\PembayaranController::class, 'proses'], [RoleMiddleware::class . ':customer']);
$router->page('customer/profil', [App\Controllers\Customer\ProfilController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->page('customer/profil/foto', [App\Controllers\Customer\ProfilController::class, 'uploadFoto'], [RoleMiddleware::class . ':customer']);
$router->page('customer/reservasi', [App\Controllers\Customer\ReservasiController::class, 'index'], [RoleMiddleware::class . ':customer']);
$router->post('customer/reservasi/proses', [App\Controllers\Customer\ReservasiController::class, 'proses'], [RoleMiddleware::class . ':customer']);
$router->post('customer/reservasi/batal', [App\Controllers\Customer\PembatalanController::class, 'proses'], [RoleMiddleware::class . ':customer']);
$router->post('customer/pengajuan/proses', [App\Controllers\Customer\PengajuanController::class, 'proses'], [RoleMiddleware::class . ':customer']);

/* ===== resepsionis ===== */
$router->page('resepsionis/dashboard', [App\Controllers\Resepsionis\DashboardController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/invoice', [App\Controllers\Resepsionis\InvoiceController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/kamar', [App\Controllers\Resepsionis\KamarController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/layanan', [App\Controllers\Resepsionis\LayananController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/pelanggan', [App\Controllers\Resepsionis\PelangganController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/pembayaran', [App\Controllers\Resepsionis\PembayaranController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/pengajuan', [App\Controllers\Resepsionis\PengajuanController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/profil', [App\Controllers\Resepsionis\ProfilController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);
$router->page('resepsionis/reservasi', [App\Controllers\Resepsionis\ReservasiController::class, 'index'], [RoleMiddleware::class . ':resepsionis,receptionist']);

/* ===== karyawan ===== */
$router->page('karyawan/bersihkan_kamar', [App\Controllers\Karyawan\BersihkanKamarController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/dashboard', [App\Controllers\Karyawan\DashboardController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/layanan', [App\Controllers\Karyawan\LayananController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/pantauan_operasional', [App\Controllers\Karyawan\PantauanOperasionalController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->get('karyawan/kesiapan_fasilitas', [App\Controllers\Karyawan\PantauanOperasionalController::class, 'kesiapan'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/periksa_kamar', [App\Controllers\Karyawan\PeriksaKamarController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/profil', [App\Controllers\Karyawan\ProfilController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
$router->page('karyawan/siapkan_kamar', [App\Controllers\Karyawan\SiapkanKamarController::class, 'index'], [RoleMiddleware::class . ':karyawan']);
