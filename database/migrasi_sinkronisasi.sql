-- =====================================================================
-- MIGRASI SINKRONISASI HOTELKU
-- Untuk database yang SUDAH berjalan (dibuat dari pg_adminku.sql lama).
-- Untuk database baru, cukup impor pg_adminku_sinkron.sql.
-- Jalankan sekali saja. Semua langkah dalam satu transaksi: jika ada
-- yang gagal, seluruh perubahan dibatalkan.
-- Disarankan backup database dulu (pg_dump).
-- =====================================================================
BEGIN;

-- 1. Seragamkan data status ------------------------------------------
UPDATE kamar SET status_kamar = CASE LOWER(TRIM(COALESCE(status_kamar,'')))
    WHEN 'terisi'    THEN 'Terisi'
    WHEN 'perawatan' THEN 'Perawatan'
    WHEN 'perbaikan' THEN 'Perawatan'
    ELSE 'Tersedia' END;

UPDATE reservasi SET status_reservasi = CASE TRIM(COALESCE(status_reservasi,''))
    WHEN 'Menunggu Pembayaran' THEN 'Menunggu Konfirmasi'
    WHEN ''                    THEN 'Menunggu Konfirmasi'
    WHEN 'Check-out'           THEN 'Selesai'
    ELSE TRIM(status_reservasi) END;

UPDATE transaksi SET status_pembayaran = TRIM(COALESCE(status_pembayaran,'Menunggu Verifikasi'));

-- 2. Hapus tabel log_kamar (tidak dipakai kode mana pun) --------------
DROP TABLE IF EXISTS log_kamar;

-- 3. Selaraskan kerusakan_kamar dengan kode Karyawan/Resepsionis ------
ALTER TABLE kerusakan_kamar
    ADD COLUMN IF NOT EXISTS id_pemeriksaan   bigint,
    ADD COLUMN IF NOT EXISTS item             varchar(80),
    ADD COLUMN IF NOT EXISTS jenis            varchar(10)  NOT NULL DEFAULT 'Rusak',
    ADD COLUMN IF NOT EXISTS status_tagihan   varchar(20)  NOT NULL DEFAULT 'Belum Ditagih',
    ADD COLUMN IF NOT EXISTS status_perbaikan varchar(25)  NOT NULL DEFAULT 'Menunggu Perbaikan',
    ADD COLUMN IF NOT EXISTS petugas          varchar(100);

-- Pindahkan data lama (jika ada) ke kolom baru sebelum kolom lama dibuang
UPDATE kerusakan_kamar kk SET
    item           = COALESCE(kk.item, 'Kerusakan kamar'),
    status_tagihan = CASE WHEN kk.id_biaya IS NOT NULL THEN 'Ditagih' ELSE kk.status_tagihan END,
    petugas        = COALESCE(kk.petugas, (SELECT k.nama FROM karyawan k WHERE k.id_karyawan = kk.id_karyawan));

ALTER TABLE kerusakan_kamar
    ALTER COLUMN item SET NOT NULL,
    ALTER COLUMN id_reservasi DROP NOT NULL,
    ALTER COLUMN deskripsi DROP NOT NULL,
    DROP COLUMN IF EXISTS tingkat,
    DROP COLUMN IF EXISTS foto_bukti,
    DROP COLUMN IF EXISTS id_biaya,
    DROP COLUMN IF EXISTS id_karyawan;

ALTER TABLE kerusakan_kamar
    ADD CONSTRAINT kerusakan_kamar_jenis_check
        CHECK (jenis IN ('Rusak','Hilang')),
    ADD CONSTRAINT kerusakan_kamar_status_perbaikan_check
        CHECK (status_perbaikan IN ('Menunggu Perbaikan','Selesai')),
    ADD CONSTRAINT kerusakan_kamar_status_tagihan_check
        CHECK (status_tagihan IN ('Belum Ditagih','Ditagih'));

DROP INDEX IF EXISTS idx_kerusakan_reservasi;   -- duplikat idx_kerusakan_kamar_res

-- 4. Buang kolom yang tidak dipakai use case/kode --------------------
ALTER TABLE pelanggan         DROP COLUMN IF EXISTS aktif;
ALTER TABLE karyawan          DROP COLUMN IF EXISTS aktif;
ALTER TABLE tipe_kamar        DROP COLUMN IF EXISTS aktif;
ALTER TABLE layanan_service   DROP COLUMN IF EXISTS aktif;
ALTER TABLE invoice           DROP COLUMN IF EXISTS total_biaya_tambahan,
                              DROP COLUMN IF EXISTS total_denda;
ALTER TABLE pemakaian_layanan DROP COLUMN IF EXISTS status_layanan,
                              DROP COLUMN IF EXISTS id_karyawan_pelayan,
                              DROP COLUMN IF EXISTS waktu_selesai,
                              DROP COLUMN IF EXISTS id_karyawan_pencatat;
ALTER TABLE checkin_log       DROP COLUMN IF EXISTS id_karyawan;
ALTER TABLE checkout_log      DROP COLUMN IF EXISTS id_karyawan;
ALTER TABLE penolakan_checkin DROP COLUMN IF EXISTS id_karyawan;
ALTER TABLE tamu_reservasi    DROP COLUMN IF EXISTS tanggal_dibuat;

-- notifikasi: hanya untuk pelanggan (notifikasi admin dihitung langsung oleh admin/notif.php)
DELETE FROM notifikasi WHERE id_pelanggan IS NULL;
ALTER TABLE notifikasi DROP CONSTRAINT IF EXISTS chk_notifikasi_penerima;
ALTER TABLE notifikasi DROP COLUMN IF EXISTS id_karyawan;   -- ikut menghapus FK dan idx_notifikasi_karyawan
ALTER TABLE notifikasi ALTER COLUMN id_pelanggan SET NOT NULL;

-- 5. Pembatas status agar data tidak bisa menyimpang lagi ------------
ALTER TABLE kamar
    ALTER COLUMN status_kamar SET DEFAULT 'Tersedia',
    ALTER COLUMN status_kamar SET NOT NULL,
    ADD CONSTRAINT kamar_status_check
        CHECK (status_kamar IN ('Tersedia','Terisi','Perawatan'));

ALTER TABLE reservasi
    ALTER COLUMN status_reservasi SET DEFAULT 'Menunggu Konfirmasi',
    ALTER COLUMN status_reservasi SET NOT NULL,
    ADD CONSTRAINT reservasi_status_check
        CHECK (status_reservasi IN ('Menunggu Konfirmasi','Dikonfirmasi','Check-in','Selesai','Dibatalkan','Ditolak'));

ALTER TABLE transaksi
    ALTER COLUMN status_pembayaran SET DEFAULT 'Menunggu Verifikasi',
    ALTER COLUMN status_pembayaran SET NOT NULL,
    ADD CONSTRAINT transaksi_status_check
        CHECK (status_pembayaran IN ('Menunggu Verifikasi','Terverifikasi','Ditolak'));

COMMIT;
