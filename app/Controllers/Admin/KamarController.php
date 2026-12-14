<?php
namespace App\Controllers\Admin;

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

final class KamarController extends BaseAdminController
{
    /** Halaman lama: admin/kamar.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_kamar.php';

// ========================================
// 1. CEK LOGIN ADMIN
// ========================================


$namaAdmin = $_SESSION['nama'] ?? 'Administrator';


// ========================================
// 2. FUNGSI HELPER
// ========================================








// ========================================
// 3. PROSES CRUD
// ========================================

$pesan = '';
$jenisPesan = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    try {
        if (!hk_csrf_valid($_POST['_csrf'] ?? '')) {
            throw new Exception('Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.');
        }


        // ------------------------------------
        // TAMBAH KAMAR
        // ------------------------------------

        if ($aksi === 'tambah') {

            $nomorKamar = trim($_POST['nomor_kamar'] ?? '');
            $idTipeKamar = (int) ($_POST['id_tipe_kamar'] ?? 0);
            $lantai = (int) ($_POST['lantai'] ?? 0);
            $status = trim($_POST['status'] ?? 'Tersedia');

            if (
                $nomorKamar === '' ||
                $idTipeKamar <= 0 ||
                $lantai < 0
            ) {
                throw new Exception(
                    'Nomor kamar, tipe kamar, dan lantai harus diisi dengan benar.'
                );
            }

            if (
                !in_array(
                    $status,
                    ['Tersedia', 'Terisi', 'Perawatan'],
                    true
                )
            ) {
                throw new Exception('Status kamar tidak valid.');
            }

            // Pastikan tipe kamar tersedia
            $cekTipe = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM tipe_kamar
                 WHERE id_tipe_kamar = :id"
            );

            $cekTipe->execute([
                ':id' => $idTipeKamar
            ]);

            if ((int) $cekTipe->fetchColumn() === 0) {
                throw new Exception(
                    'Tipe kamar yang dipilih tidak ditemukan.'
                );
            }

            // Periksa nomor kamar duplikat
            $cekNomor = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM kamar
                 WHERE nomor_kamar = :nomor"
            );

            $cekNomor->execute([
                ':nomor' => $nomorKamar
            ]);

            if ((int) $cekNomor->fetchColumn() > 0) {
                throw new Exception(
                    'Nomor kamar sudah digunakan.'
                );
            }

            $stmt = $pdo->prepare(
                "INSERT INTO kamar
                    (nomor_kamar, id_tipe_kamar, lantai, status_kamar)
                VALUES
                    (:nomor, :tipe, :lantai, :status)"
            );

            $stmt->execute([
                ':nomor' => $nomorKamar,
                ':tipe' => $idTipeKamar,
                ':lantai' => $lantai,
                ':status' => $status
            ]);

            hk_pesan_key_set('tambah');
            $this->redirect('admin/kamar');
        }


        // ------------------------------------
        // EDIT KAMAR
        // ------------------------------------

        elseif ($aksi === 'edit') {

            $idKamar = (int) ($_POST['id_kamar'] ?? 0);
            $nomorKamar = trim($_POST['nomor_kamar'] ?? '');
            $idTipeKamar = (int) ($_POST['id_tipe_kamar'] ?? 0);
            $lantai = (int) ($_POST['lantai'] ?? 0);
            $status = trim($_POST['status'] ?? '');

            if (
                $idKamar <= 0 ||
                $nomorKamar === '' ||
                $idTipeKamar <= 0 ||
                $lantai < 0
            ) {
                throw new Exception(
                    'Data kamar yang dimasukkan belum lengkap.'
                );
            }

            if (
                !in_array(
                    $status,
                    ['Tersedia', 'Terisi', 'Perawatan'],
                    true
                )
            ) {
                throw new Exception('Status kamar tidak valid.');
            }

            // Pastikan tipe kamar tersedia
            $cekTipe = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM tipe_kamar
                 WHERE id_tipe_kamar = :id"
            );

            $cekTipe->execute([
                ':id' => $idTipeKamar
            ]);

            if ((int) $cekTipe->fetchColumn() === 0) {
                throw new Exception(
                    'Tipe kamar yang dipilih tidak ditemukan.'
                );
            }

            // Periksa duplikasi nomor kamar
            $cekNomor = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM kamar
                 WHERE nomor_kamar = :nomor
                   AND id_kamar <> :id"
            );

            $cekNomor->execute([
                ':nomor' => $nomorKamar,
                ':id' => $idKamar
            ]);

            if ((int) $cekNomor->fetchColumn() > 0) {
                throw new Exception(
                    'Nomor kamar sudah digunakan oleh kamar lain.'
                );
            }

            $stmt = $pdo->prepare(
                "UPDATE kamar
                SET nomor_kamar = :nomor,
                    id_tipe_kamar = :tipe,
                    lantai = :lantai,
                    status_kamar = :status
                WHERE id_kamar = :id"
            );

            $stmt->execute([
                ':nomor' => $nomorKamar,
                ':tipe' => $idTipeKamar,
                ':lantai' => $lantai,
                ':status' => $status,
                ':id' => $idKamar
            ]);

            hk_pesan_key_set('edit');
            $this->redirect('admin/kamar');
        }


        // ------------------------------------
        // HAPUS KAMAR
        // ------------------------------------

        elseif ($aksi === 'hapus') {

            $idKamar = (int) ($_POST['id_kamar'] ?? 0);

            if ($idKamar <= 0) {
                throw new Exception('ID kamar tidak valid.');
            }

            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new Exception('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }

            $cekKolom = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM information_schema.columns
                 WHERE table_schema = 'public'
                   AND table_name = 'detail_reservasi'
                   AND column_name = 'id_kamar'"
            );

            $cekKolom->execute();

            $adaKolomKamar = (int) $cekKolom->fetchColumn() > 0;

            if ($adaKolomKamar) {

                $cekReservasi = $pdo->prepare(
                    "SELECT COUNT(*)
                     FROM detail_reservasi
                     WHERE id_kamar = :id"
                );

                $cekReservasi->execute([
                    ':id' => $idKamar
                ]);

                if ((int) $cekReservasi->fetchColumn() > 0) {
                    throw new Exception(
                        'Kamar tidak dapat dihapus karena sudah digunakan dalam detail reservasi.'
                    );
                }
            }

            $stmt = $pdo->prepare(
                "DELETE FROM kamar
                 WHERE id_kamar = :id"
            );

            $stmt->execute([
                ':id' => $idKamar
            ]);

            hk_pesan_key_set('hapus');
            $this->redirect('admin/kamar');
        }

    } catch (PDOException $e) {

        $pesan = 'Terjadi kesalahan database: ' . $e->getMessage();
        $jenisPesan = 'danger';

    } catch (Exception $e) {

        $pesan = $e->getMessage();
        $jenisPesan = 'danger';
    }
}


// ========================================
// 4. PESAN NOTIFIKASI
// ========================================

$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {

    switch ($hkKunci) {

        case 'tambah':
            $pesan = 'Data kamar berhasil ditambahkan.';
            break;

        case 'edit':
            $pesan = 'Data kamar berhasil diperbarui.';
            break;

        case 'hapus':
            $pesan = 'Data kamar berhasil dihapus.';
            break;
    }
}


// ========================================
// 5. AMBIL TIPE KAMAR
// ========================================

$daftarTipeKamar = [];

try {

    $stmtTipe = $pdo->query(
        "SELECT
            id_tipe_kamar,
            nama_tipe,
            kapasitas,
            harga_permalam
         FROM tipe_kamar
         ORDER BY nama_tipe ASC"
    );

    $daftarTipeKamar = $stmtTipe->fetchAll(
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    $pesan = 'Gagal mengambil data tipe kamar.';
    $jenisPesan = 'danger';
}


// ========================================
// 6. PENCARIAN DAN FILTER
// ========================================

$cari = trim($_GET['cari'] ?? '');
$filterStatus = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        k.id_kamar,
        k.nomor_kamar,
        k.id_tipe_kamar,
        k.lantai,
        k.status_kamar,
        tk.nama_tipe,
        tk.kapasitas,
        tk.harga_permalam
    FROM kamar k
    LEFT JOIN tipe_kamar tk
        ON k.id_tipe_kamar = tk.id_tipe_kamar
    WHERE 1 = 1
";

$params = [];

if ($cari !== '') {

    $sql .= "
        AND (
            CAST(k.nomor_kamar AS TEXT) ILIKE :cari
            OR tk.nama_tipe ILIKE :cari
        )
    ";

    $params[':cari'] = '%' . $cari . '%';
}

if (
    in_array(
        $filterStatus,
        ['Tersedia', 'Terisi', 'Perawatan'],
        true
    )
) {

    $sql .= " AND k.status_kamar = :status";

    $params[':status'] = $filterStatus;
}

$sql .= "
    ORDER BY
        k.lantai ASC,
        k.nomor_kamar ASC
";

$stmtKamar = $pdo->prepare($sql);
$stmtKamar->execute($params);

$daftarKamar = $stmtKamar->fetchAll(
    PDO::FETCH_ASSOC
);


// ========================================
// 7. STATISTIK KAMAR
// ========================================

$totalKamar = hitungData(
    $pdo,
    "SELECT COUNT(*) FROM kamar"
);

$totalTersedia = hitungData(
    $pdo,
    "SELECT COUNT(*)
     FROM kamar
     WHERE LOWER(TRIM(status_kamar)) = 'tersedia'"
);

$totalTerisi = hitungData(
    $pdo,
    "SELECT COUNT(*)
     FROM kamar
     WHERE LOWER(TRIM(status_kamar)) = 'terisi'"
);

$totalPerawatan = hitungData(
    $pdo,
    "SELECT COUNT(*)
     FROM kamar
     WHERE LOWER(TRIM(status_kamar)) = 'perawatan'"
);


// ========================================
// 8. DATA KAMAR YANG AKAN DIEDIT
// ========================================

$kamarEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {

        $stmtEdit = $pdo->prepare(
            "SELECT *
             FROM kamar
             WHERE id_kamar = :id"
        );

        $stmtEdit->execute([
            ':id' => $idEdit
        ]);

        $kamarEdit = $stmtEdit->fetch(
            PDO::FETCH_ASSOC
        );
    }
}


// ========================================
// 9. TANGGAL
// ========================================


$tanggalHariIni = date('d F Y');

        $this->view('admin/kamar', get_defined_vars());
    }
}
