<?php
namespace App\Controllers\Resepsionis;

use App\Models\PerubahanJadwal;
use RuntimeException;
use Throwable;

/** Persetujuan / penolakan pengajuan perubahan tanggal reservasi oleh resepsionis. */
final class PengajuanController extends BaseResepsionisController
{
    public function index(): void
    {
        extract($this->boot());
        $idStaf = isset($_SESSION['id_karyawan']) ? (int) $_SESSION['id_karyawan'] : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!rsCekToken($_POST['_csrf'] ?? '')) {
                rsFlash('err', 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
                $this->redirect('resepsionis/pengajuan');
            }
            $id = filter_var($_POST['id_pengajuan'] ?? null, FILTER_VALIDATE_INT);
            $catatan = trim((string) ($_POST['catatan_staf'] ?? ''));
            try {
                if (!$id || $id < 1) {
                    throw new RuntimeException('Data pengajuan tidak valid.');
                }
                if (isset($_POST['setujui'])) {
                    PerubahanJadwal::setujui($pdo, (int) $id, $idStaf, mb_substr($catatan, 0, 300));
                    rsFlash('ok', 'Pengajuan disetujui dan jadwal reservasi sudah diperbarui.');
                } elseif (isset($_POST['tolak'])) {
                    PerubahanJadwal::tolak($pdo, (int) $id, $idStaf, $catatan);
                    rsFlash('ok', 'Pengajuan ditolak dan pelanggan sudah diberi tahu.');
                } else {
                    throw new RuntimeException('Aksi tidak dikenali.');
                }
            } catch (RuntimeException $e) {
                rsFlash('err', $e->getMessage());
            } catch (Throwable $e) {
                error_log('Pengajuan jadwal (resepsionis) gagal: ' . $e->getMessage());
                rsFlash('err', 'Proses gagal. Silakan coba lagi.');
            }
            $this->redirect('resepsionis/pengajuan');
        }

        $status = (string) ($_GET['status'] ?? 'Menunggu');
        $flash = rsAmbilFlash();
        $pesanError = '';
        $daftar = [];
        $hitung = ['Menunggu' => 0, 'Disetujui' => 0, 'Ditolak' => 0];
        try {
            $daftar = PerubahanJadwal::daftar($pdo, $status);
            $hitung = PerubahanJadwal::hitung($pdo);
        } catch (Throwable $e) {
            error_log('Daftar pengajuan (resepsionis) gagal: ' . $e->getMessage());
            $pesanError = 'Daftar pengajuan belum dapat dimuat.';
        }
        $this->view('resepsionis/pengajuan', get_defined_vars());
    }
}
