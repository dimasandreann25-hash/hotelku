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

final class LaporanController extends BaseAdminController
{
    /** Halaman lama: admin/laporan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_laporan.php';

// ========================================
// KEAMANAN ADMIN
// ========================================

// ========================================
// FUNGSI BANTU
// ========================================








// ========================================
// FILTER TANGGAL
// ========================================
$tanggalMulai = $_GET['tanggal_mulai']
    ?? date('Y-m-01');

$tanggalAkhir = $_GET['tanggal_akhir']
    ?? date('Y-m-t');

$pencarian = trim($_GET['q'] ?? '');

$filterStatus = trim($_GET['status'] ?? '');

$daftarStatus = [
    'Menunggu Konfirmasi',
    'Dikonfirmasi',
    'Check-in',
    'Selesai',
    'Dibatalkan',
    'Ditolak'
];

// Validasi format tanggal
if (
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalMulai) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalAkhir) ||
    !checkdate(
        (int) substr($tanggalMulai, 5, 2),
        (int) substr($tanggalMulai, 8, 2),
        (int) substr($tanggalMulai, 0, 4)
    ) ||
    !checkdate(
        (int) substr($tanggalAkhir, 5, 2),
        (int) substr($tanggalAkhir, 8, 2),
        (int) substr($tanggalAkhir, 0, 4)
    ) ||
    $tanggalMulai > $tanggalAkhir
) {
    $tanggalMulai = date('Y-m-01');
    $tanggalAkhir = date('Y-m-t');
}

// Validasi status
if (
    $filterStatus !== '' &&
    !in_array($filterStatus, $daftarStatus, true)
) {
    $filterStatus = '';
}

// ========================================
// KONDISI FILTER RESERVASI
// ========================================
$where = [
    'r.tanggal_checkin >= :mulai',
    'r.tanggal_checkin <= :akhir'
];

$params = [
    ':mulai' => $tanggalMulai,
    ':akhir' => $tanggalAkhir
];

if ($filterStatus !== '') {
    $where[] = 'r.status_reservasi = :status';
    $params[':status'] = $filterStatus;
}

if ($pencarian !== '') {
    $where[] = '(
        p.nama_pelanggan ILIKE :nama
        OR p.email ILIKE :email
        OR CAST(r.id_reservasi AS TEXT) = :id_reservasi
    )';

    $params[':nama'] = '%' . $pencarian . '%';
    $params[':email'] = '%' . $pencarian . '%';
    $params[':id_reservasi'] = $pencarian;
}

$whereSQL = implode(' AND ', $where);

// ========================================
// AMBIL DATA LAPORAN
// ========================================
try {

    // ------------------------------------
    // STATISTIK RESERVASI
    // ------------------------------------
    $sqlStatistik = "
        SELECT
            COUNT(*) AS total_reservasi,
            COUNT(*) FILTER (
                WHERE LOWER(r.status_reservasi)
                    NOT IN ('dibatalkan', 'ditolak')
            ) AS reservasi_aktif
        FROM reservasi r
        WHERE r.tanggal_checkin >= :mulai
          AND r.tanggal_checkin <= :akhir
    ";

    $stmt = $pdo->prepare($sqlStatistik);

    $stmt->execute([
        ':mulai' => $tanggalMulai,
        ':akhir' => $tanggalAkhir
    ]);

    $statistikReservasi = $stmt->fetch(PDO::FETCH_ASSOC);


    // ------------------------------------
    // STATISTIK PENDAPATAN
    // Hanya pembayaran terverifikasi
    // ------------------------------------
    $sqlPendapatan = "
        SELECT
            COALESCE(SUM(t.total_bayar), 0)
                AS total_pendapatan,

            COUNT(*) AS jumlah_transaksi

        FROM transaksi t

        WHERE t.tanggal_reservasi >= :mulai
          AND t.tanggal_reservasi <= :akhir

          AND LOWER(
              TRIM(t.status_pembayaran)
          ) = 'terverifikasi'
    ";

    $stmt = $pdo->prepare($sqlPendapatan);

    $stmt->execute([
        ':mulai' => $tanggalMulai,
        ':akhir' => $tanggalAkhir
    ]);

    $statistikPendapatan = $stmt->fetch(PDO::FETCH_ASSOC);

    // Biaya tambahan yang sudah lunas (denda, layanan, kerusakan, dll.) ikut dihitung sebagai pendapatan.
    $biayaTambahanLunas = 0.0;

    try {
        $stmtBiaya = $pdo->prepare("
            SELECT COALESCE(SUM(jumlah), 0)
            FROM biaya_tambahan
            WHERE status = 'Lunas'
              AND COALESCE(waktu_pembayaran, tanggal_dibuat)::date >= :mulai
              AND COALESCE(waktu_pembayaran, tanggal_dibuat)::date <= :akhir
        ");
        $stmtBiaya->execute([
            ':mulai' => $tanggalMulai,
            ':akhir' => $tanggalAkhir
        ]);
        $biayaTambahanLunas = (float) $stmtBiaya->fetchColumn();
    } catch (PDOException $exBiaya) {
        error_log('Laporan (biaya tambahan): ' . $exBiaya->getMessage());
    }

    $statistikPendapatan['total_pendapatan'] =
        (float) $statistikPendapatan['total_pendapatan'] + $biayaTambahanLunas;


    // ------------------------------------
    // JUMLAH PELANGGAN
    // ------------------------------------
    $totalPelanggan = (int) $pdo
        ->query("SELECT COUNT(*) FROM pelanggan")
        ->fetchColumn();


    // ------------------------------------
    // STATISTIK KAMAR
    // ------------------------------------
    $sqlKamar = "
        SELECT
            COUNT(*) AS total_kamar,

            COUNT(*) FILTER (
                WHERE LOWER(TRIM(status_kamar))
                    IN ('tersedia', 'available')
            ) AS kamar_tersedia,

            COUNT(*) FILTER (
                WHERE LOWER(TRIM(status_kamar))
                    IN ('terisi', 'occupied', 'check-in')
            ) AS kamar_terisi

        FROM kamar
    ";

    $statistikKamar = $pdo
        ->query($sqlKamar)
        ->fetch(PDO::FETCH_ASSOC);


    // ------------------------------------
    // DATA LAPORAN RESERVASI
    // ------------------------------------
    $sqlLaporan = "
        SELECT
            r.id_reservasi,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,

            p.nama_pelanggan,
            p.email,

            tk.nama_tipe,

            COALESCE(
                kamar_reservasi.nomor_kamar,
                '-'
            ) AS nomor_kamar,

            COALESCE(
                invoice_data.total_tagihan,
                0
            ) AS total_tagihan,

            COALESCE(
                pembayaran.total_bayar,
                0
            ) AS total_terverifikasi,

            COALESCE(
                pembayaran.status_pembayaran,
                'Belum Ada Pembayaran'
            ) AS status_pembayaran,

            COALESCE(
                pembayaran.metode_pembayaran,
                '-'
            ) AS metode_pembayaran

        FROM reservasi r

        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan

        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar

        LEFT JOIN (
            SELECT
                dr.id_reservasi,

                STRING_AGG(
                    DISTINCT k.nomor_kamar,
                    ', ' ORDER BY k.nomor_kamar
                ) AS nomor_kamar

            FROM detail_reservasi dr

            JOIN kamar k
                ON k.id_kamar = dr.id_kamar

            GROUP BY dr.id_reservasi
        ) kamar_reservasi
            ON kamar_reservasi.id_reservasi = r.id_reservasi

        LEFT JOIN (
            SELECT
                i.id_reservasi,
                SUM(i.total_tagihan) AS total_tagihan

            FROM invoice i

            GROUP BY i.id_reservasi
        ) invoice_data
            ON invoice_data.id_reservasi = r.id_reservasi

        LEFT JOIN (
            SELECT
                t.id_reservasi,

                SUM(t.total_bayar) FILTER (
                    WHERE LOWER(TRIM(t.status_pembayaran))
                        = 'terverifikasi'
                ) AS total_bayar,

                STRING_AGG(
                    DISTINCT t.status_pembayaran,
                    ', '
                ) AS status_pembayaran,

                STRING_AGG(
                    DISTINCT t.metode_pembayaran,
                    ', '
                ) AS metode_pembayaran

            FROM transaksi t

            GROUP BY t.id_reservasi
        ) pembayaran
            ON pembayaran.id_reservasi = r.id_reservasi

        WHERE $whereSQL

        ORDER BY r.id_reservasi DESC
    ";

    $stmt = $pdo->prepare($sqlLaporan);
    $stmt->execute($params);

    $laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // ------------------------------------
    // LAPORAN PEMBAYARAN
    // ------------------------------------
    $sqlPembayaran = "
        SELECT
            t.id_transaksi,
            t.id_reservasi,
            t.tanggal_reservasi,
            t.metode_pembayaran,
            t.total_bayar,
            t.status_pembayaran,
            p.nama_pelanggan

        FROM transaksi t

        LEFT JOIN reservasi r
            ON r.id_reservasi = t.id_reservasi

        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan

        WHERE t.tanggal_reservasi >= :mulai
          AND t.tanggal_reservasi <= :akhir

        ORDER BY
            t.tanggal_reservasi DESC,
            t.id_transaksi DESC
    ";

    $stmt = $pdo->prepare($sqlPembayaran);

    $stmt->execute([
        ':mulai' => $tanggalMulai,
        ':akhir' => $tanggalAkhir
    ]);

    $laporanPembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // ------------------------------------
    // GRAFIK 6 BULAN TERAKHIR
    // ------------------------------------
    $sqlGrafik = "
        WITH bulan AS (
            SELECT generate_series(
                date_trunc('month', CURRENT_DATE)
                    - INTERVAL '5 months',

                date_trunc('month', CURRENT_DATE),

                INTERVAL '1 month'
            ) AS awal_bulan
        ),

        data_reservasi AS (
            SELECT
                date_trunc(
                    'month',
                    tanggal_checkin
                ) AS bulan,

                COUNT(*) AS jumlah

            FROM reservasi

            WHERE tanggal_checkin >=
                date_trunc('month', CURRENT_DATE)
                - INTERVAL '5 months'

            GROUP BY 1
        ),

        data_pendapatan AS (
            SELECT
                date_trunc(
                    'month',
                    tanggal_reservasi
                ) AS bulan,

                SUM(total_bayar) AS jumlah

            FROM transaksi

            WHERE tanggal_reservasi >=
                date_trunc('month', CURRENT_DATE)
                - INTERVAL '5 months'

              AND LOWER(TRIM(status_pembayaran))
                    = 'terverifikasi'

            GROUP BY 1
        )

        SELECT
            TO_CHAR(b.awal_bulan, 'Mon YYYY')
                AS nama_bulan,

            COALESCE(dr.jumlah, 0)
                AS jumlah_reservasi,

            COALESCE(dp.jumlah, 0)
                AS pendapatan

        FROM bulan b

        LEFT JOIN data_reservasi dr
            ON dr.bulan = b.awal_bulan

        LEFT JOIN data_pendapatan dp
            ON dp.bulan = b.awal_bulan

        ORDER BY b.awal_bulan
    ";

    $dataGrafik = $pdo
        ->query($sqlGrafik)
        ->fetchAll(PDO::FETCH_ASSOC);

    try {
        $stmtGrafikBiaya = $pdo->query("
            SELECT
                TO_CHAR(
                    date_trunc('month', COALESCE(waktu_pembayaran, tanggal_dibuat)),
                    'Mon YYYY'
                ) AS nama_bulan,
                SUM(jumlah) AS jumlah
            FROM biaya_tambahan
            WHERE status = 'Lunas'
              AND COALESCE(waktu_pembayaran, tanggal_dibuat) >=
                    date_trunc('month', CURRENT_DATE) - INTERVAL '5 months'
            GROUP BY 1
        ");

        $biayaPerBulan = [];

        foreach ($stmtGrafikBiaya->fetchAll(PDO::FETCH_ASSOC) as $barisBiaya) {
            $biayaPerBulan[$barisBiaya['nama_bulan']] = (float) $barisBiaya['jumlah'];
        }

        foreach ($dataGrafik as $indeks => $barisGrafik) {
            if (isset($biayaPerBulan[$barisGrafik['nama_bulan']])) {
                $dataGrafik[$indeks]['pendapatan'] =
                    (float) $barisGrafik['pendapatan'] + $biayaPerBulan[$barisGrafik['nama_bulan']];
            }
        }
    } catch (PDOException $exGrafik) {
        error_log('Laporan (grafik biaya tambahan): ' . $exGrafik->getMessage());
    }


    // ------------------------------------
    // EKSPOR CSV
    // ------------------------------------
    if (($_GET['export'] ?? '') === 'csv') {

        header('Content-Type: text/csv; charset=UTF-8');

        header(
            'Content-Disposition: attachment; filename="laporan_hotelku.csv"'
        );

        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'ID Reservasi',
            'Nama Pelanggan',
            'Email',
            'Tipe Kamar',
            'Nomor Kamar',
            'Check-in',
            'Check-out',
            'Lama Menginap',
            'Status Reservasi',
            'Total Tagihan',
            'Pembayaran Terverifikasi',
            'Status Pembayaran',
            'Metode Pembayaran'
        ], ';');

        foreach ($laporan as $item) {

            fputcsv($output, [
                $item['id_reservasi'],
                $item['nama_pelanggan'],
                $item['email'],
                $item['nama_tipe'],
                $item['nomor_kamar'],
                $item['tanggal_checkin'],
                $item['tanggal_checkout'],
                $item['lama_menginap'],
                $item['status_reservasi'],
                $item['total_tagihan'],
                $item['total_terverifikasi'],
                $item['status_pembayaran'],
                $item['metode_pembayaran']
            ], ';');
        }

        fputcsv($output, [], ';');
        fputcsv($output, ['Biaya Tambahan Lunas (periode)', $biayaTambahanLunas], ';');

        fclose($output);
        exit;
    }

} catch (PDOException $e) {

    error_log(
        'Laporan Hotelku: ' . $e->getMessage()
    );

    http_response_code(500);

    exit(
        'Terjadi kesalahan saat mengambil laporan. ' .
        'Periksa konfigurasi database atau log PHP.'
    );
}

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

// Data grafik untuk JavaScript
$grafikBulan = array_column(
    $dataGrafik,
    'nama_bulan'
);

$grafikReservasi = array_map(
    'intval',
    array_column($dataGrafik, 'jumlah_reservasi')
);

$grafikPendapatan = array_map(
    'floatval',
    array_column($dataGrafik, 'pendapatan')
);

        $this->view('admin/laporan', get_defined_vars());
    }
}
