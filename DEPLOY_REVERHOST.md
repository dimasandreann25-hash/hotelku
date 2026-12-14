# Deploy Hotelku ke Reverhost

Proyek ini memakai PHP native dan PostgreSQL. Dockerfile menjalankan PHP 8.4 pada port yang diberikan Reverhost, memasang `pdo_pgsql` dan `mbstring`, serta meneruskan semua rute MVC ke `public/index.php`.

## 1. Siapkan database

Di terminal pada folder proyek Reverhost yang akan dipakai:

```sh
rever db create main
rever db query --file database/schema_reverhost.sql
```

Jika database `main` sudah ada, lewati perintah `db create`. Jalankan file skema hanya pada database baru yang masih kosong. File tersebut hanya membuat tabel, relasi, indeks, sequence, dan view; file tidak menyalin data akun atau data reservasi dari database lama.

## 2. Atur environment aplikasi

Ambil connection string dari `rever db info --json`, lalu simpan sebagai environment aplikasi. Jangan menaruh connection string di Git atau membagikannya di chat.

```sh
rever env set DATABASE_URL="<connection-string-dari-rever-db-info>" APP_BASE_URL="https://<slug-aplikasi>.easyhost.fun" APP_DEBUG=false
```

Reverhost tidak mengirim file `.env` ke aplikasi. Nilai environment akan tersedia sesudah deploy berikutnya.

## 3. Pasang Dockerfile dan deploy

```sh
rever build dockerfile set -f Dockerfile
rever deploy
```

Setiap aplikasi Reverhost menyimpan Dockerfile yang dipakai saat build. Menambahkan file ke repository saja belum memasangnya ke pengaturan build aplikasi.

## 4. Periksa hasil deploy

Buka URL `https://<slug-aplikasi>.easyhost.fun`, lalu jika ada masalah cek:

```sh
rever deployments list
rever logs
```

Pastikan `DATABASE_URL` menunjuk ke database yang sama dengan tempat `schema_reverhost.sql` dijalankan. Pada database baru belum ada akun admin, karyawan, kamar, atau tipe kamar; buat/isi data awal sebelum menguji alur reservasi. Jangan memakai `tests/seed_test_data.sql` untuk produksi karena berisi akun uji.

## Catatan unggahan

Container Reverhost tidak mempertahankan disk lokal setelah redeploy. Aplikasi saat ini menyimpan foto profil, avatar karyawan, dan bukti pembayaran ke disk lokal. File baru dapat dipakai selama container yang sedang berjalan, tetapi perlu penyimpanan persisten sebelum mengandalkan unggahan pada penggunaan nyata. Bucket Reverhost menyediakan URL file publik, jadi jangan simpan bukti pembayaran di bucket itu.
