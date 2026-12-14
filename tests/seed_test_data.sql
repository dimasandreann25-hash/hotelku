-- Data uji untuk DATABASE PENGUJIAN saja (jangan dijalankan di database produksi).
-- Kata sandi semua akun: Rahasia123
INSERT INTO tipe_kamar(nama_tipe,kapasitas,harga_permalam,deskripsi) VALUES ('Standard Room',2,350000,'Kamar standar'),('Deluxe Room',3,550000,'Kamar deluxe');
INSERT INTO kamar(nomor_kamar,id_tipe_kamar,status_kamar,lantai) VALUES ('101',1,'Tersedia',1),('102',1,'Terisi',1),('201',2,'Tersedia',2),('202',2,'Perawatan',2);
INSERT INTO karyawan(nama,jabatan,email,no_telepon,tanggal_masuk,password) VALUES
 ('Admin Uji','Admin','admin@test.local','0811111','2024-01-01','$2y$10$lN7xlCHeFtmmUm8EMXcQGeaZFv41D/I3wdAfPuGbPtCRg8CFMdtau'),
 ('Resepsionis Uji','Front Office','resep@test.local','0822222','2024-01-01','$2y$10$lN7xlCHeFtmmUm8EMXcQGeaZFv41D/I3wdAfPuGbPtCRg8CFMdtau'),
 ('Housekeeping Uji','Housekeeping','staf@test.local','0833333','2024-01-01','$2y$10$lN7xlCHeFtmmUm8EMXcQGeaZFv41D/I3wdAfPuGbPtCRg8CFMdtau');
INSERT INTO pelanggan(nama_pelanggan,email,no_telepon,alamat,tanggal_daftar,password) VALUES ('Pelanggan Uji','cust@test.local','0844444','Jember','2026-12-01','$2y$10$lN7xlCHeFtmmUm8EMXcQGeaZFv41D/I3wdAfPuGbPtCRg8CFMdtau');
INSERT INTO reservasi(id_pelanggan,id_karyawan,tanggal_checkin,tanggal_checkout,lama_menginap,status_reservasi,id_tipe_kamar) VALUES (1,2,'2026-12-20','2026-12-22',2,'Dikonfirmasi',1),(1,NULL,'2027-01-05','2027-01-07',2,'Menunggu Konfirmasi',2);
