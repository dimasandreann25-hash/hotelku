# Laporan Migrasi Hotelku ke MVC

## 1. Status keseluruhan

**Sebagian besar selesai dan terverifikasi; migrasi Model BELUM selesai penuh.**

| Aspek | Status |
|---|---|
| Arsitektur MVC (front controller, Router, Middleware, Base Controller/Model, View+layout, Helper, Session, CSRF) | Selesai |
| Seluruh 57 halaman/aksi lama dimigrasikan ke Controller + View + rute | Selesai |
| Tampilan, aset, URL aset, layout 4 peran | Dipertahankan (HTML identik, lihat hasil uji) |
| Tidak ada query database di View | Selesai (diperiksa otomatis; satu kasus di `admin/reservasi` dan 3 pemanggilan di layout sudah dipindahkan) |
| Query di Model | **Sebagian**: Model `Pelanggan`, `Karyawan`, `TipeKamar`, `LayananService`, `Transaksi` (auth, tipe kamar, layanan admin, transaksi) |
| Query yang MASIH ada di Controller/Helper | **±451 pemanggilan `$pdo` di 44 Controller + ±89 di fungsi bantu** (reservasi, pembayaran, kamar, pelanggan, karyawan, laporan, dashboard, profil, dan seluruh area customer/resepsionis/karyawan) |

Query yang tersisa tetap memakai *prepared statement* PDO dan koneksi terpusat (`Database::connection()`),
perilakunya identik dengan versi lama, tetapi belum dipisahkan ke kelas Model. Ini belum memenuhi kriteria
"Model mengelola seluruh query". Pola pemindahannya sudah ada (lihat `TipeKamarController` + `Models/TipeKamar.php`)
dan setiap pemindahan dapat diverifikasi dengan `tests/run_all.sh`.

## 2. Struktur direktori final
Lihat `README.md`. Ringkasan: `public/` (front controller + aset + uploads), `app/{Core,Middleware,Controllers,Models,Views,Helpers,Services}`,
`config/`, `database/`, `storage/`, `tests/`.

Jumlah: 54 Controller, 5 Model, 51 View (+4 layout, 4 halaman error), 38 berkas helper, 57 rute.

## 3. Pemetaan berkas lama → baru
| Berkas lama | Rute baru | Controller::method | View |
|---|---|---|---|
| `admin/biaya_tambahan.php` | `/admin/biaya_tambahan` | `app/Controllers/Admin/BiayaTambahanController.php::index` | `app/Views/admin/biaya_tambahan.php` |
| `admin/dashboard.php` | `/admin/dashboard` | `app/Controllers/Admin/DashboardController.php::index` | `app/Views/admin/dashboard.php` |
| `admin/kamar.php` | `/admin/kamar` | `app/Controllers/Admin/KamarController.php::index` | `app/Views/admin/kamar.php` |
| `admin/karyawan.php` | `/admin/karyawan` | `app/Controllers/Admin/KaryawanController.php::index` | `app/Views/admin/karyawan.php` |
| `admin/laporan.php` | `/admin/laporan` | `app/Controllers/Admin/LaporanController.php::index` | `app/Views/admin/laporan.php` |
| `admin/layanan.php` | `/admin/layanan` | `app/Controllers/Admin/LayananController.php::index` | `app/Views/admin/layanan.php` |
| `admin/notif.php` | `/admin/notif` | `app/Controllers/Admin/NotifController.php::index` | — |
| `admin/notifikasi.php` | `/admin/notifikasi` | `app/Controllers/Admin/NotifikasiController.php::index` | `app/Views/admin/notifikasi.php` |
| `admin/pelanggan.php` | `/admin/pelanggan` | `app/Controllers/Admin/PelangganController.php::index` | `app/Views/admin/pelanggan.php` |
| `admin/pembayaran.php` | `/admin/pembayaran` | `app/Controllers/Admin/PembayaranController.php::index` | `app/Views/admin/pembayaran.php` |
| `admin/pengajuan.php` | `/admin/pengajuan` | `app/Controllers/Admin/PengajuanController.php::index` | `app/Views/admin/pengajuan.php` |
| `admin/pengaturan.php` | `/admin/pengaturan` | `app/Controllers/Admin/PengaturanController.php::index` | `app/Views/admin/pengaturan.php` |
| `admin/profil.php` | `/admin/profil` | `app/Controllers/Admin/ProfilController.php::index` | `app/Views/admin/profil.php` |
| `admin/reservasi.php` | `/admin/reservasi` | `app/Controllers/Admin/ReservasiController.php::index` | `app/Views/admin/reservasi.php` |
| `admin/stats.php` | `/admin/stats` | `app/Controllers/Admin/StatsController.php::index` | — |
| `admin/tipe_kamar.php` | `/admin/tipe_kamar` | `app/Controllers/Admin/TipeKamarController.php::index` | `app/Views/admin/tipe_kamar.php` |
| `auth/login.php` | `/auth/login` | `app/Controllers/Auth/LoginController.php::index` | `app/Views/auth/login.php` |
| `auth/logout.php` | `/auth/logout` | `app/Controllers/Auth/LogoutController.php::index` | — |
| `auth/register.php` | `/auth/register` | `app/Controllers/Auth/RegisterController.php::index` | `app/Views/auth/register.php` |
| `customer/baca_notifikasi.php` | `/customer/notifikasi/baca` | `app/Controllers/Customer/NotifikasiController.php::baca` | — |
| `customer/bayar.php` | `/customer/bayar` | `app/Controllers/Customer/BayarController.php::index` | `app/Views/customer/bayar.php` |
| `customer/biaya_tambahan.php` | `/customer/biaya_tambahan` | `app/Controllers/Customer/BiayaTambahanController.php::index` | `app/Views/customer/biaya_tambahan.php` |
| `customer/cari_kamar.php` | `/customer/cari_kamar` | `app/Controllers/Customer/CariKamarController.php::index` | `app/Views/customer/cari_kamar.php` |
| `customer/dashboard.php` | `/customer/dashboard` | `app/Controllers/Customer/DashboardController.php::index` | `app/Views/customer/dashboard.php` |
| `customer/detail_reservasi.php` | `/customer/detail_reservasi` | `app/Controllers/Customer/DetailReservasiController.php::index` | `app/Views/customer/detail_reservasi.php` |
| `customer/favorit.php` | `/customer/favorit` | `app/Controllers/Customer/FavoritController.php::index` | `app/Views/customer/favorit.php` |
| `customer/invoice.php` | `/customer/invoice` | `app/Controllers/Customer/InvoiceController.php::index` | `app/Views/customer/invoice.php` |
| `customer/invoice_unduh.php` | `/customer/invoice/unduh` | `app/Controllers/Customer/InvoiceController.php::unduh` | — |
| `customer/layanan.php` | `/customer/layanan` | `app/Controllers/Customer/LayananController.php::index` | `app/Views/customer/layanan.php` |
| `customer/notifikasi.php` | `/customer/notifikasi` | `app/Controllers/Customer/NotifikasiController.php::index` | `app/Views/customer/notifikasi.php` |
| `customer/pembayaran.php` | `/customer/pembayaran` | `app/Controllers/Customer/PembayaranController.php::index` | `app/Views/customer/pembayaran.php` |
| `customer/profil.php` | `/customer/profil` | `app/Controllers/Customer/ProfilController.php::index` | `app/Views/customer/profil.php` |
| `customer/proses_biaya_tambahan.php` | `/customer/biaya_tambahan/proses` | `app/Controllers/Customer/BiayaTambahanController.php::proses` | — |
| `customer/proses_layanan.php` | `/customer/layanan/proses` | `app/Controllers/Customer/LayananController.php::proses` | — |
| `customer/proses_pembayaran.php` | `/customer/pembayaran/proses` | `app/Controllers/Customer/PembayaranController.php::proses` | — |
| `customer/proses_pengajuan.php` | `/customer/pengajuan/proses` | `app/Controllers/Customer/PengajuanController.php::proses` | — |
| `customer/proses_reservasi.php` | `/customer/reservasi/proses` | `app/Controllers/Customer/ReservasiController.php::proses` | — |
| `customer/reservasi.php` | `/customer/reservasi` | `app/Controllers/Customer/ReservasiController.php::index` | `app/Views/customer/reservasi.php` |
| `customer/tambah_favorit.php` | `/customer/favorit/tambah` | `app/Controllers/Customer/FavoritController.php::tambah` | — |
| `customer/upload_foto.php` | `/customer/profil/foto` | `app/Controllers/Customer/ProfilController.php::uploadFoto` | — |
| `foto_profil.php` | `/foto-profil` | `app/Controllers/FotoProfilController.php::index` | — |
| `index.php` | `/` | `app/Controllers/HomeController.php::index` | `app/Views/public/index.php` |
| `karyawan/bersihkan_kamar.php` | `/karyawan/bersihkan_kamar` | `app/Controllers/Karyawan/BersihkanKamarController.php::index` | `app/Views/karyawan/bersihkan_kamar.php` |
| `karyawan/dashboard.php` | `/karyawan/dashboard` | `app/Controllers/Karyawan/DashboardController.php::index` | `app/Views/karyawan/dashboard.php` |
| `karyawan/kesiapan_fasilitas.php` | `/karyawan/kesiapan_fasilitas` | `app/Controllers/Karyawan/PantauanOperasionalController.php::kesiapan` | — |
| `karyawan/layanan.php` | `/karyawan/layanan` | `app/Controllers/Karyawan/LayananController.php::index` | `app/Views/karyawan/layanan.php` |
| `karyawan/pantauan_operasional.php` | `/karyawan/pantauan_operasional` | `app/Controllers/Karyawan/PantauanOperasionalController.php::index` | `app/Views/karyawan/pantauan_operasional.php` |
| `karyawan/periksa_kamar.php` | `/karyawan/periksa_kamar` | `app/Controllers/Karyawan/PeriksaKamarController.php::index` | `app/Views/karyawan/periksa_kamar.php` |
| `karyawan/profil.php` | `/karyawan/profil` | `app/Controllers/Karyawan/ProfilController.php::index` | `app/Views/karyawan/profil.php` |
| `karyawan/siapkan_kamar.php` | `/karyawan/siapkan_kamar` | `app/Controllers/Karyawan/SiapkanKamarController.php::index` | `app/Views/karyawan/siapkan_kamar.php` |
| `resepsionis/dashboard.php` | `/resepsionis/dashboard` | `app/Controllers/Resepsionis/DashboardController.php::index` | `app/Views/resepsionis/dashboard.php` |
| `resepsionis/invoice.php` | `/resepsionis/invoice` | `app/Controllers/Resepsionis/InvoiceController.php::index` | `app/Views/resepsionis/invoice.php` |
| `resepsionis/kamar.php` | `/resepsionis/kamar` | `app/Controllers/Resepsionis/KamarController.php::index` | `app/Views/resepsionis/kamar.php` |
| `resepsionis/layanan.php` | `/resepsionis/layanan` | `app/Controllers/Resepsionis/LayananController.php::index` | `app/Views/resepsionis/layanan.php` |
| `resepsionis/pelanggan.php` | `/resepsionis/pelanggan` | `app/Controllers/Resepsionis/PelangganController.php::index` | `app/Views/resepsionis/pelanggan.php` |
| `resepsionis/profil.php` | `/resepsionis/profil` | `app/Controllers/Resepsionis/ProfilController.php::index` | `app/Views/resepsionis/profil.php` |
| `resepsionis/reservasi.php` | `/resepsionis/reservasi` | `app/Controllers/Resepsionis/ReservasiController.php::index` | `app/Views/resepsionis/reservasi.php` |

URL lama berakhiran `.php` dialihkan 301 ke rute baru.

## 4. Berkas dibuat / dipindahkan / dimodifikasi / dihapus
* **Dibuat**: seluruh `app/Core/*`, `app/Middleware/*`, 4 Controller dasar area + `BasePublicController`, 5 Model, `config/*`, `public/index.php`, `.htaccess` (2), `.env.example`, `.gitignore`, `README.md`, 4 view error, `tests/test_app.py`, `tests/run_all.sh`, `tests/seed_test_data.sql`.
* **Dipindahkan/dipecah**: tiap halaman lama menjadi Controller (logika) + View (HTML); `*/_layout.php`, `_admin_layout.php`, `_ui.php` menjadi `app/Views/layouts/*.php` + `app/Helpers/<area>.php`; `lib/hk_ui.php` → `Helpers/functions.php` + `Helpers/flash.php`; `lib/foto_profil.php` → `Helpers/shared_foto_profil.php`; `customer/_pdf.php` → `Services/HkPdf.php`; `css/ js/ assets/* uploads/` → `public/`; foto staf → `storage/karyawan/uploads/avatar`; `pengujian/` → `tests/legacy/`.
* **Dimodifikasi** (isi): path berkas/unggahan (`PUBLIC_PATH`, `KARYAWAN_STORAGE`), URL → `url()`/`asset()`, `header('Location')` → `$this->redirect()`, guard sesi → `RoleMiddleware`, `const` → `define()`, deklarasi fungsi bantu dipindah ke `Helpers/pages/`.
* **Dihapus dari proyek baru**: `koneksi.php` (diganti `config/database.php` + `Database`), `uploads/profil.php` (berkas PHP di dalam folder unggahan; sengaja tidak dibawa karena folder unggahan tidak boleh mengeksekusi PHP), guard/`session_start`/`require` per halaman. Tidak ada file di backup yang dihapus.

## 5. Hasil pengujian otomatis (benar-benar dijalankan: PHP 8.3 + PostgreSQL 16, database uji dengan data seed)
1. **Sintaks**: seluruh PHP di `app/ config/ public/` lolos `php -l`.
2. **Perbandingan HTML lama vs baru** (58 URL × 5 sesi peran/tamu): 0 respons 5xx; 41 halaman identik setelah normalisasi token/tanggal; selisih sisanya hanya (a) URL yang memang berubah (`tambah_favorit` → `/customer/favorit/tambah`, dst.), (b) sapaan jam (siang/malam), (c) halaman 404 bawaan server vs halaman 404 Hotelku, (d) path gambar motif profil karyawan yang dipetakan ke `assets/karyawan/`.
3. **Tes perilaku (17 tes, semua lulus)**: halaman publik, 404/405, redirect URL lama, aset statis; login 4 peran ke dashboard yang benar; password salah ditolak; login tanpa CSRF tidak berhasil; logout; tamu diblokir; akses silang antar-peran diblokir (matriks 4×4); aksi tulis tanpa CSRF tidak mengubah data; CRUD tipe kamar (tambah/ubah/hapus dua langkah) terverifikasi di database; validasi input menolak data buruk; registrasi lalu login; escape XSS pada parameter pencarian; tidak ada pesan error PHP bocor.
4. **Deployment subfolder** (meniru Apache/XAMPP `/hotel_reservasi/`): URL, aset, dan redirect benar.

## 6. Error yang ditemukan dan diperbaiki saat migrasi
`const` di dalam method; `hk_csrf()` hilang; `header('Location', true, 301)` salah dikonversi (status 1); fungsi bantu memakai `$this` di luar kelas; penanda menu aktif admin rusak karena perbandingan URL; format `rupiah` tanpa spasi pada tipe kamar/landing page; konflik deklarasi fungsi ganda (`e`, `rupiah`, `tanggalIndonesia`); path unggahan relatif terhadap folder lama.

## 7. Kendala dan hal yang BELUM dilakukan
* **Migrasi query ke Model belum tuntas** (lihat bagian 1). Daftar Controller yang masih memegang query: semua kecuali `Auth/*`, `Admin/TipeKamar`, `Admin/Layanan`.
* **Pengujian belum mencakup** alur tulis customer (reservasi, pembayaran, unggah bukti, pengajuan jadwal), resepsionis, karyawan, dan PDF invoice; halaman-halamannya hanya diuji lewat perbandingan HTML (GET) dan akses/peran. Unggahan file belum diuji.
* Halaman admin besar (dashboard, kamar, pelanggan, dll.) masih membawa salinan HTML penuh (head + sidebar) masing-masing karena aslinya tidak memakai layout bersama; diubah menjadi layout bersama berisiko mengubah tampilan sehingga tidak dilakukan.
* Beberapa fungsi bantu halaman (`Helpers/pages/*`, `karyawan_fungsi.php`, `resepsionis_billing.php`) masih berupa fungsi global dengan parameter `$pdo`.
* Controller hasil migrasi mempertahankan gaya prosedural lama dalam satu method `index()` (belum dipecah per aksi) dan indentasinya tidak dirapikan.
* Perbedaan kecil: `rupiah()`/`tanggalIndonesia()` kini satu implementasi global; `/foto-profil` untuk tamu kini dialihkan ke login (sebelumnya 404); `HOME` link "index" kini ke `/`.
* Kata sandi database bawaan (`config/database.php`) sama dengan versi lama; ganti lewat `.env` sebelum produksi.
* Browser automation tidak tersedia di lingkungan ini; pengujian memakai HTTP client.

## 8. Cara menjalankan
Lihat `README.md`. Singkatnya: letakkan di `htdocs/hotel_reservasi`, `mod_rewrite` aktif, buka `http://localhost/hotel_reservasi/`.

## 9. Lokasi backup
Sumber asli utuh ada di zip yang Anda unggah (`hotel_reservasi__2_.zip`) dan salinannya `hotel_reservasi_BACKUP_original.zip` (disertakan). Tidak ada data database yang diubah; pengujian memakai database terpisah.
