<?php
namespace App\Controllers\Karyawan;

use App\Core\Database;
use PDO;
use PDOException;
use Exception;
use Throwable;
use DateTime;
use DateTimeImmutable;
use DateInterval;
use InvalidArgumentException;
use RuntimeException;

final class ProfilController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/profil.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/karyawan_profil.php';

$tokenAksi = kyToken();
$daftarShift = ['Pagi', 'Siang', 'Malam', 'Fleksibel'];
$daftarAksen = ['senja' => ['Jingga Senja', '#EA580C'], 'matahari' => ['Jingga Matahari', '#F97316'], 'terakota' => ['Terakota', '#C2410C'], 'kunyit' => ['Kunyit', '#D97706']];
$daftarMotif = ['kawung' => 'Kawung', 'parang' => 'Parang', 'megamendung' => 'Mega Mendung', 'truntum' => 'Truntum', 'sekarjagad' => 'Sekar Jagad'];
$daftarEmblem = ['garuda' => 'G', 'kawung' => 'K', 'parang' => 'P', 'melati' => 'M', 'bambu' => 'B', 'padi' => 'D'];
$namaEmblem = ['garuda' => 'Garuda', 'kawung' => 'Kawung', 'parang' => 'Parang', 'melati' => 'Melati', 'bambu' => 'Bambu', 'padi' => 'Padi'];

/** Simpan sebagian preferensi profil (insert bila belum ada). */


/* ================================================================== */
/* PROSES: customize profil                                            */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['aksi_karyawan'] ?? '', ['data', 'tampilan', 'avatar', 'hapus_avatar', 'password'], true)) {
    $aksi = (string) $_POST['aksi_karyawan'];
    $bagian = in_array($_POST['bagian'] ?? '', ['data', 'tampilan', 'foto', 'keamanan'], true) ? $_POST['bagian'] : 'data';

    try {
        if (!$profil['ditemukan'] || $profil['id'] < 1) {
            throw new RuntimeException('Akun karyawan tidak ditemukan di database, jadi profil belum bisa diubah. Hubungi administrator.');
        }
        if (!kyCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }
        $idK = (int) $profil['id'];

        if ($aksi === 'data') {
            $nama = trim((string) ($_POST['nama'] ?? ''));
            if (kyPanjang($nama) < 2 || kyPanjang($nama) > 100) {
                throw new RuntimeException('Nama lengkap harus 2 sampai 100 karakter.');
            }
            $telp = trim((string) ($_POST['no_telepon'] ?? ''));
            if ($telp !== '' && !preg_match('/^[0-9+\-\s()]{6,20}$/', $telp)) {
                throw new RuntimeException('Nomor telepon tidak valid. Gunakan angka, spasi, tanda + atau -.');
            }
            $panggilan = trim((string) ($_POST['nama_panggilan'] ?? ''));
            if (kyPanjang($panggilan) > 60) {
                throw new RuntimeException('Nama panggilan maksimal 60 karakter.');
            }
            $bio = trim((string) ($_POST['bio'] ?? ''));
            if (kyPanjang($bio) > 200) {
                throw new RuntimeException('Motto atau bio maksimal 200 karakter.');
            }
            $shift = (string) ($_POST['shift_kerja'] ?? '');
            if ($shift !== '' && !in_array($shift, $daftarShift, true)) {
                throw new RuntimeException('Pilihan shift tidak valid.');
            }

            $pdo->beginTransaction();
            $pdo->prepare("UPDATE karyawan SET nama = :n, no_telepon = :t WHERE id_karyawan = :id")->execute([':n' => $nama, ':t' => $telp, ':id' => $idK]);
            kySimpanPreferensi($pdo, $idK, ['nama_panggilan' => $panggilan, 'bio' => $bio, 'shift_kerja' => $shift]);
            $pdo->commit();
            $_SESSION['nama'] = $nama;
            $_SESSION['nama_karyawan'] = $nama;
            kyFlash('ok', 'Data diri berhasil diperbarui.');
        } elseif ($aksi === 'tampilan') {
            $aksen = (string) ($_POST['aksen'] ?? '');
            $motif = (string) ($_POST['motif'] ?? '');
            $emblem = (string) ($_POST['avatar_emblem'] ?? '');
            $tema = (string) ($_POST['tema'] ?? '');
            if (!isset($daftarAksen[$aksen]) || !isset($daftarMotif[$motif]) || !isset($daftarEmblem[$emblem]) || !in_array($tema, ['terang', 'gelap'], true)) {
                throw new RuntimeException('Pilihan tampilan tidak valid.');
            }
            kySimpanPreferensi($pdo, $idK, ['aksen' => $aksen, 'motif' => $motif, 'avatar_emblem' => $emblem, 'tema' => $tema]);
            kyFlash('ok', 'Tampilan baru tersimpan. Selamat menikmati!');
            $berubahTema = $tema;
        } elseif ($aksi === 'avatar') {
            hk_foto_ganti($pdo, $idK, $_FILES['avatar'] ?? []);
            kyFlash('ok', 'Foto profil berhasil diperbarui.');
        } elseif ($aksi === 'hapus_avatar') {
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }
            hk_foto_hapus($pdo, $idK);
            kyFlash('ok', 'Foto profil dihapus. Kamu kembali memakai emblem pilihanmu.');
        } else {
            $gagal = (int) ($_SESSION['ky_pw_gagal'] ?? 0);
            $sejak = (int) ($_SESSION['ky_pw_sejak'] ?? 0);
            if ($sejak > 0 && time() - $sejak > 600) {
                $gagal = 0;
                unset($_SESSION['ky_pw_sejak']);
            }
            if ($gagal >= 5) {
                throw new RuntimeException('Terlalu banyak percobaan gagal. Coba lagi dalam 10 menit.');
            }
            $lama = (string) ($_POST['password_lama'] ?? '');
            $baru = (string) ($_POST['password_baru'] ?? '');
            $ulang = (string) ($_POST['password_ulang'] ?? '');

            $st = $pdo->prepare("SELECT password FROM karyawan WHERE id_karyawan = :id");
            $st->execute([':id' => $idK]);
            $hash = (string) $st->fetchColumn();
            if ($hash === '' || !password_verify($lama, $hash)) {
                $_SESSION['ky_pw_gagal'] = $gagal + 1;
                $_SESSION['ky_pw_sejak'] = $sejak > 0 ? $sejak : time();
                throw new RuntimeException('Password lama tidak sesuai.');
            }
            if (strlen($baru) < 8) {
                throw new RuntimeException('Password baru minimal 8 karakter.');
            }
            if (!preg_match('/[A-Za-z]/', $baru) || !preg_match('/[0-9]/', $baru)) {
                throw new RuntimeException('Password baru harus mengandung huruf dan angka.');
            }
            if ($baru !== $ulang) {
                throw new RuntimeException('Konfirmasi password baru tidak sama.');
            }
            if (hash_equals($lama, $baru)) {
                throw new RuntimeException('Password baru harus berbeda dari password lama.');
            }
            $pdo->prepare("UPDATE karyawan SET password = :p WHERE id_karyawan = :id")->execute([':p' => password_hash($baru, PASSWORD_DEFAULT), ':id' => $idK]);
            unset($_SESSION['ky_pw_gagal'], $_SESSION['ky_pw_sejak']);
            kyFlash('ok', 'Password berhasil diganti. Gunakan password baru saat login berikutnya.');
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Perubahan profil karyawan gagal: ' . $ex->getMessage());
            kyFlash('err', 'Perubahan belum dapat disimpan karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('karyawan/profil#' . $bagian);
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = kyAmbilFlash();
$stat = kyStatistikSaya($pdo, $namaKaryawan);

$masaKerja = '—';
if (!empty($profil['tanggal_masuk']) && strtotime($profil['tanggal_masuk'])) {
    $selisih = (new DateTime($profil['tanggal_masuk']))->diff(new DateTime('today'));
    $masaKerja = $selisih->y > 0 ? $selisih->y . ' tahun ' . $selisih->m . ' bulan' : ($selisih->m > 0 ? $selisih->m . ' bulan' : $selisih->d . ' hari');
}

        $this->view('karyawan/profil', get_defined_vars());
    }
}
