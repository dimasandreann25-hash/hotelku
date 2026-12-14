<?php
namespace App\Controllers\Resepsionis;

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

final class InvoiceController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/invoice.php */
    public function index(): void
    {
        extract($this->boot());

rsPastikanTabel($pdo);

$idRes = (int) ($_GET['id'] ?? 0);
$baru = isset($_GET['baru']);
$flash = rsAmbilFlash();
$pengaturan = rsPengaturan($pdo);
$detail = null;
$checkout = null;
$pesanError = '';

try {
    if ($idRes > 0) {
        $detail = rsDetailReservasi($pdo, $idRes);
        if ($detail) {
            $st = $pdo->prepare("SELECT * FROM checkout_log WHERE id_reservasi = :id ORDER BY id_checkout DESC LIMIT 1");
            $st->execute([':id' => $idRes]);
            $checkout = $st->fetch(PDO::FETCH_ASSOC) ?: null;
        }
    }
} catch (Throwable $exception) {
    error_log('Halaman invoice resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Invoice belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

        $this->view('resepsionis/invoice', get_defined_vars());
    }
}
