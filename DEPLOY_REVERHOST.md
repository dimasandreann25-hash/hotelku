# Deploy Hotelku ke Reverhost

Proyek ini memakai PHP native dan PostgreSQL. Dockerfile menjalankan PHP 8.4 pada port yang diberikan Reverhost, memasang `pdo_pgsql` dan `mbstring`, memakai bundle CA sistem untuk verifikasi TLS PostgreSQL, serta meneruskan semua rute MVC ke `public/index.php`.

## 1. Pulihkan database dari dump

`database/reverhost_restore.sql` berasal dari dump yang Anda kirim. File ini memuat struktur **dan data**, termasuk function, trigger, dan 30 blok `COPY`; file dibuat kompatibel dengan PostgreSQL 16 dengan membuang perintah timeout/owner yang tidak berlaku di database terkelola. File ini sengaja dikecualikan dari Git dan image Docker karena berisi data akun, pelanggan, reservasi, dan transaksi.

Pulihkan hanya ke database Reverhost yang kosong. Dump berisi `COPY FROM stdin`, jadi gunakan klien `psql` lokal, bukan tombol query satu-perintah. Ambil connection string database dari Reverhost dan jalankan:

```sh
psql "<connection-string-database>" -v ON_ERROR_STOP=1 -f database/reverhost_restore.sql
```

Jika database saat ini sudah berisi skema atau data, backup dulu sebelum mengosongkan/mengganti isinya. Jangan jalankan dump ini ke database yang sudah terisi.

## 2. Atur environment aplikasi

Impor environment dari file lokal `.env.example` ke aplikasi Reverhost:

```sh
rever env import .env.example
rever env set APP_BASE_URL="https://<slug-aplikasi>.easyhost.fun" APP_DEBUG=false
```

Reverhost tidak mengirim file `.env` ke aplikasi. Nilai environment akan tersedia sesudah deploy berikutnya.
File `.env.example` tetap hanya dibaca oleh perintah import di komputer lokal; Reverhost tidak memuatnya otomatis saat aplikasi berjalan.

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

Pastikan `DATABASE_URL` aplikasi menunjuk ke database yang sama dengan tempat dump dipulihkan. Dump ini membawa data pengguna dan operasional dari sumber, jadi jangan tambahkan `tests/seed_test_data.sql` ke database tersebut.

## Catatan unggahan

Container Reverhost tidak mempertahankan disk lokal setelah redeploy. Aplikasi saat ini menyimpan foto profil, avatar karyawan, dan bukti pembayaran ke disk lokal. File baru dapat dipakai selama container yang sedang berjalan, tetapi perlu penyimpanan persisten sebelum mengandalkan unggahan pada penggunaan nyata. Bucket Reverhost menyediakan URL file publik, jadi jangan simpan bukti pembayaran di bucket itu.
