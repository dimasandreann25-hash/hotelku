<?php
namespace App\Controllers\Customer;

use RuntimeException;
use Throwable;

/** Pembatalan reservasi oleh pelanggan, hanya sesuai ketentuan (sebelum check-in & belum ada pembayaran sah). */
final class PembatalanController extends BaseCustomerController
{
    public function proses(): void
    {
        extract($this->boot());
        $kembali = 'customer/reservasi';

        if (!hk_csrf_valid($_POST['csrf_token'] ?? '')) {
            hk_flash_set('error', 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'Pembatalan gagal');
            $this->redirect($kembali);
        }
        $idPelanggan = (int) ($_SESSION['id_pelanggan'] ?? 0);
        $idReservasi = filter_input(INPUT_POST, 'id_reservasi', FILTER_VALIDATE_INT);
        if (!$idReservasi || $idReservasi < 1) {
            hk_flash_set('error', 'Data reservasi tidak valid.', 'Pembatalan gagal');
            $this->redirect($kembali);
        }

        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare(
                'SELECT id_reservasi, status_reservasi, tanggal_checkin FROM reservasi
                  WHERE id_reservasi = :r AND id_pelanggan = :p FOR UPDATE'
            );
            $st->execute([':r' => $idReservasi, ':p' => $idPelanggan]);
            $r = $st->fetch(\PDO::FETCH_ASSOC);
            if (!$r) {
                throw new RuntimeException('Reservasi tidak ditemukan.');
            }
            if (!in_array(strtolower(trim((string) $r['status_reservasi'])), ['menunggu konfirmasi', 'dikonfirmasi'], true)) {
                throw new RuntimeException('Reservasi dengan status ini tidak dapat dibatalkan dari sini.');
            }
            if (strtotime((string) $r['tanggal_checkin']) <= strtotime(date('Y-m-d'))) {
                throw new RuntimeException('Reservasi pada hari check-in atau yang sudah lewat tidak dapat dibatalkan. Hubungi resepsionis.');
            }
            $st = $pdo->prepare('SELECT status_pembayaran FROM transaksi WHERE id_reservasi = :r');
            $st->execute([':r' => $idReservasi]);
            foreach ($st->fetchAll(\PDO::FETCH_COLUMN) as $sp) {
                $sp = strtolower(trim((string) $sp));
                if ($sp === 'terverifikasi' || $sp === 'lunas') {
                    throw new RuntimeException('Pembayaran sudah terverifikasi. Hubungi resepsionis untuk pembatalan dan pengembalian dana.');
                }
                if ($sp === 'menunggu verifikasi') {
                    throw new RuntimeException('Bukti pembayaran sedang diverifikasi. Hubungi resepsionis bila ingin membatalkan.');
                }
            }
            $up = $pdo->prepare(
                "UPDATE reservasi SET status_reservasi = 'Dibatalkan'
                  WHERE id_reservasi = :r AND id_pelanggan = :p
                    AND status_reservasi IN ('Menunggu Konfirmasi', 'Dikonfirmasi')"
            );
            $up->execute([':r' => $idReservasi, ':p' => $idPelanggan]);
            if ($up->rowCount() !== 1) {
                throw new RuntimeException('Status reservasi berubah. Muat ulang halaman.');
            }
            $pdo->prepare(
                "INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi)
                 VALUES (:p, 'Reservasi Dibatalkan', :m, 'reservasi', FALSE, NULL)"
            )->execute([':p' => $idPelanggan, ':m' => 'Reservasi #' . $idReservasi . ' berhasil kamu batalkan.']);
            $pdo->commit();
            hk_flash_set('success', 'Reservasi RSV-' . $idReservasi . ' berhasil dibatalkan.', 'Reservasi dibatalkan');
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            hk_flash_set('error', $e->getMessage(), 'Pembatalan tidak dapat diproses');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            error_log('Pembatalan reservasi gagal: ' . $e->getMessage());
            hk_flash_set('error', 'Pembatalan belum berhasil. Silakan coba lagi.', 'Terjadi kesalahan');
        }
        $this->redirect($kembali);
    }
}
