# Hotelku – Sistem Reservasi Hotel (MVC)

Aplikasi reservasi hotel berbasis **PHP Native + PostgreSQL (PDO) + Bootstrap 5.3.8**, kini memakai arsitektur **MVC**
dengan *front controller*, router, middleware hak akses, dan perlindungan CSRF. Tampilan, tabel, kolom, dan data
database tidak diubah dari versi sebelumnya.

## Struktur direktori

```
hotel_reservasi/
├── .htaccess              Mengarahkan semua request ke public/ (XAMPP di subfolder)
├── .env.example           Contoh konfigurasi (salin menjadi .env)
├── public/                Satu-satunya folder yang perlu dapat diakses web
│   ├── index.php          Front controller
│   ├── css/ js/ assets/   Aset statis (assets/admin, karyawan, resepsionis, brand)
│   └── uploads/           Unggahan pelanggan (bukti bayar, profil, gambar)
├── app/
│   ├── bootstrap.php      Autoloader (namespace App\), konstanta path, helper
│   ├── Core/              Router, Request, Response, Controller, Model, View, Database, Session, Csrf, Url, Env
│   ├── Middleware/        RoleMiddleware, GuestMiddleware, CsrfMiddleware
│   ├── Controllers/       Auth/, Admin/, Customer/, Resepsionis/, Karyawan/ + HomeController
│   ├── Models/            Akses data PostgreSQL (Pelanggan, Karyawan, TipeKamar, Transaksi, …)
│   ├── Views/             Template HTML per area + layouts/ + errors/
│   ├── Helpers/           Fungsi bantu (e(), rupiah(), url(), asset(), flash, helper per area)
│   └── Services/          HkPdf (pembuat PDF invoice)
├── config/                app.php, database.php, routes.php
├── database/              Skema/dump PostgreSQL (tidak diubah)
├── storage/               logs/ dan karyawan/uploads/avatar (foto staf, tidak dapat diakses langsung)
└── tests/                 test_app.py, run_all.sh, seed_test_data.sql, legacy/
```

## Cara kerja MVC

* **Model** (`app/Models`): turunan `App\Core\Model`; seluruh query memakai *prepared statement* PDO lewat
  `all()`, `one()`, `scalar()`, `exec()`. Koneksi dipusatkan di `App\Core\Database`.
* **View** (`app/Views`): hanya HTML + PHP untuk menampilkan data (selalu `e()` untuk escape XSS). View **tidak
  boleh** mengakses database (diperiksa otomatis oleh `tests/run_all.sh`). Layout dipilih dengan
  `$this->layout('admin', ...)`.
* **Controller** (`app/Controllers`): menerima request, validasi, memanggil Model, lalu `$this->view(...)` atau
  `$this->redirect('admin/kamar')`. Tiap area punya `Base<Area>Controller` yang memuat helper dan data layout.
* **Core**: Router, middleware, sesi, CSRF, pembuat URL.

## Routing

Rute didaftarkan di `config/routes.php`:

```php
$router->page('admin/kamar', [App\Controllers\Admin\KamarController::class, 'index'], [RoleMiddleware::class . ':admin']);
$router->get('/', [App\Controllers\HomeController::class, 'index'], []);
$router->post('customer/reservasi/proses', [..., 'proses'], [RoleMiddleware::class . ':customer']);
```

`page()` = GET + POST, `get()`, `post()`. Parameter path memakai `{nama}`. URL lama berakhiran `.php`
(mis. `/admin/kamar.php`) otomatis dialihkan (301) ke URL baru. Di View gunakan `url('admin/kamar')` dan
`asset('css/style.css')` agar aman di subfolder.

## Konfigurasi PostgreSQL

Nilai bawaan sama dengan `koneksi.php` lama (localhost:5432, database `sistem_reservasi_hotel`, user `postgres`).
Untuk mengubah, salin `.env.example` menjadi `.env` atau set environment variable
(`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`). **Ubah kata sandi bawaan sebelum dipakai produksi.**
Database dibuat dari berkas di `database/` (tidak ada perubahan skema).

Untuk deploy ke Reverhost, konfigurasi database juga menerima `DATABASE_URL` (termasuk `sslmode=verify-full`).
Gunakan [panduan deploy Reverhost](DEPLOY_REVERHOST.md) dan skema bersih `database/schema_reverhost.sql` untuk database PostgreSQL baru.

## Menjalankan

**XAMPP**: letakkan folder di `htdocs/hotel_reservasi`, aktifkan `mod_rewrite` dan `AllowOverride All`,
lalu buka `http://localhost/hotel_reservasi/`. Cara lebih aman: arahkan `DocumentRoot` ke folder `public/`.
Ekstensi PHP yang dibutuhkan: `pdo_pgsql`, `mbstring`.

**Server bawaan PHP** (pengembangan):
```
cd public && php -S 127.0.0.1:8080 index.php
```

## Autentikasi, hak akses, middleware

* Login (`/auth/login`) memeriksa tabel `pelanggan` lalu `karyawan`, menyimpan `role` di sesi:
  `customer`, `admin`, `resepsionis`, atau `karyawan` (berdasarkan jabatan).
* `RoleMiddleware:<peran>` melindungi rute; peran yang salah/tamu dialihkan ke `/auth/login`.
* CSRF: token sesi (`hk_csrf_token()`, field `_csrf`/`csrf_token`) diperiksa di tiap aksi tulis;
  `CsrfMiddleware` tersedia untuk rute baru.
* Unggahan: validasi tipe/ukuran di controller; folder `public/uploads` tidak mengeksekusi PHP;
  foto staf disimpan di `storage/` dan disajikan lewat `/foto-profil`.

## Menambah fitur

1. **Model** – `app/Models/Contoh.php`:
```php
namespace App\Models;
use App\Core\Model;
final class Contoh extends Model {
    public function semua(): array { return $this->all('SELECT * FROM contoh ORDER BY id DESC'); }
}
```
2. **Controller** – `app/Controllers/Admin/ContohController.php` (turunan `BaseAdminController`):
```php
public function index(): void {
    extract($this->boot());
    $daftar = (new \App\Models\Contoh())->semua();
    $this->view('admin/contoh', get_defined_vars());
}
```
3. **View** – `app/Views/admin/contoh.php` (boleh `<?php $this->layout('admin', 'Judul', 'Deskripsi', 'bi-star', url('admin/contoh')); ?>`).
4. **Rute** – tambahkan di `config/routes.php`.

## Pengujian

```
BASE_URL=http://127.0.0.1:8082 DB_NAME=<database_uji> ./tests/run_all.sh
```
Memeriksa sintaks seluruh PHP, larangan query di View, routing (404/405/301), login per peran, hak akses
antar-peran, CSRF, CRUD tipe kamar, validasi, registrasi, dan escape XSS. **Jangan** menjalankan terhadap database
produksi; muat `tests/seed_test_data.sql` ke database uji.

## Catatan migrasi

Lihat `LAPORAN_MIGRASI.md` untuk status, daftar berkas, dan bagian yang masih berupa query di Controller.

## Pembaruan: pembayaran, akses GM/Admin, dan responsif

- **Metode pembayaran manual** (Bank BCA, Bank BRI, DANA, QRIS) didefinisikan di `app/Models/MetodePembayaran.php`
  dan ditampilkan lewat `app/Views/partials/metode_pembayaran.php`. Gambar QRIS asli ada di
  `public/assets/payment/QRIS.jpeg` (berkas tidak diubah; `QRIS.webp/.jpg/.png` juga dikenali).
  Tidak ada payment gateway: pembayaran sah hanya setelah **diverifikasi petugas** (admin atau resepsionis,
  menu *Verifikasi Pembayaran*), dengan pengecekan status dan nominal di server.
- **Akses admin**: jabatan *General Manager / Assistant General Manager* = akses penuh. Jabatan lain di area admin
  (Administrator) tidak dapat membuka Data Karyawan, Laporan, dan Pengaturan (`app/Core/Akses.php`, `LevelMiddleware`).
- **Resepsionis**: menu *Verifikasi Pembayaran* dan *Perubahan Jadwal* (setujui/tolak pengajuan ubah tanggal).
- **Pelanggan**: dapat membatalkan reservasi sebelum check-in selama belum ada pembayaran yang sedang/telah diverifikasi.
- **Responsif**: `public/css/hotelku-responsive.css` + `public/js/hotelku-responsive.js` dimuat di semua layout.
- Tes: `tests/run_all.sh` (termasuk `tests/test_fitur_baru.py`).
