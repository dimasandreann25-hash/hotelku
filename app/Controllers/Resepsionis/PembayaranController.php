<?php
namespace App\Controllers\Resepsionis;

use App\Models\VerifikasiPembayaran;
use RuntimeException;
use Throwable;

/** Verifikasi pembayaran manual (BCA, BRI, DANA, QRIS) oleh resepsionis. */
final class PembayaranController extends BaseResepsionisController
{
    public function index(): void
    {
        extract($this->boot());
        $idPetugas = isset($_SESSION['id_karyawan']) ? (int) $_SESSION['id_karyawan'] : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $kembali = 'resepsionis/pembayaran';
            if (!rsCekToken($_POST['_csrf'] ?? '')) {
                rsFlash('err', 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
                $this->redirect($kembali);
            }
            $id = filter_var($_POST['id_transaksi'] ?? null, FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                rsFlash('err', 'ID transaksi tidak valid.');
                $this->redirect($kembali);
            }
            try {
                if (isset($_POST['verifikasi'])) {
                    VerifikasiPembayaran::verifikasi($pdo, (int) $id, $idPetugas);
                    rsFlash('ok', 'Pembayaran berhasil diverifikasi. Pelanggan sudah diberi tahu.');
                } elseif (isset($_POST['tolak'])) {
                    VerifikasiPembayaran::tolak($pdo, (int) $id, $idPetugas, (string) ($_POST['catatan_verifikasi'] ?? ''));
                    rsFlash('ok', 'Pembayaran ditolak dan pelanggan sudah diberi tahu.');
                } else {
                    rsFlash('err', 'Aksi tidak dikenali.');
                }
            } catch (RuntimeException $e) {
                rsFlash('err', $e->getMessage());
            } catch (Throwable $e) {
                error_log('Verifikasi pembayaran (resepsionis) gagal: ' . $e->getMessage());
                rsFlash('err', 'Proses gagal. Silakan coba lagi.');
            }
            $this->redirect($kembali . (isset($_POST['kembali_status']) ? '?status=' . urlencode((string) $_POST['kembali_status']) : ''));
        }

        $status = (string) ($_GET['status'] ?? 'Menunggu Verifikasi');
        $q = trim((string) ($_GET['q'] ?? ''));
        $halaman = max(1, (int) ($_GET['halaman'] ?? 1));
        $flash = rsAmbilFlash();
        $pesanError = '';
        $baris = [];
        $total = 0;
        $hitung = ['Menunggu Verifikasi' => 0, 'Terverifikasi' => 0, 'Ditolak' => 0];
        try {
            [$baris, $total] = VerifikasiPembayaran::daftar($pdo, $status, $q, $halaman);
            $hitung = VerifikasiPembayaran::hitung($pdo);
        } catch (Throwable $e) {
            error_log('Daftar pembayaran (resepsionis) gagal: ' . $e->getMessage());
            $pesanError = 'Data pembayaran belum dapat dimuat. Coba muat ulang halaman.';
        }
        $totalHalaman = max(1, (int) ceil($total / VerifikasiPembayaran::PER_HALAMAN));

        $this->view('resepsionis/pembayaran', get_defined_vars());
    }
}
