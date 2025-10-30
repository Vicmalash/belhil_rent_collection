<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();

// Load Dompdf
require_once __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;

// Logo path
$logoPath = realpath(__DIR__ . '/../assets/logo.png');
if (!file_exists($logoPath)) {
    die("Logo file not found at $logoPath");
}
$logoBase64 = base64_encode(file_get_contents($logoPath));

if (isset($_POST['generate'])) {
    $type = $_POST['type'];
    $format = $_POST['format'];
    $startDate = $_POST['start_date'] ?? null;
    $endDate   = $_POST['end_date'] ?? null;
    $filename = $type . '_report_' . date('Y-m-d_His');

    // Fetch data
    switch ($type) {
        case 'properties':
            // No date filter for properties
            $data = $pdo->query("SELECT id, name, location, rent_amount, status FROM properties")->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'tenants':
            $sql = "SELECT id, name, email, phone, property_id, lease_start, lease_end, deposit FROM tenants";
            if ($startDate && $endDate) {
                $sql .= " WHERE lease_start BETWEEN ? AND ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            }
            break;

        case 'invoices':
            $sql = "SELECT id, tenant_id, amount, due_date, status FROM invoices";
            if ($startDate && $endDate) {
                $sql .= " WHERE due_date BETWEEN ? AND ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            }
            break;

        case 'payments':
            $sql = "SELECT id, invoice_id, amount, payment_date, method, reference FROM payments";
            if ($startDate && $endDate) {
                $sql .= " WHERE payment_date BETWEEN ? AND ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            }
            break;

        default:
            $data = [];
    }

    // Excel export
    if ($format === 'excel') {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename={$filename}.xls");
        echo "<table border='1'>";
        if (!empty($data)) {
            echo "<tr>";
            foreach (array_keys($data[0]) as $header) echo "<th>" . htmlspecialchars($header) . "</th>";
            echo "</tr>";
            foreach ($data as $row) {
                echo "<tr>";
                foreach ($row as $value) echo "<td>" . htmlspecialchars($value) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td>No data found</td></tr>";
        }
        echo "</table>";
        exit;
    }

    // PDF export
    if ($format === 'pdf') {
        $dompdf = new Dompdf();

        $dateInfo = '';
        if ($startDate && $endDate) {
            $dateInfo = "<p style='text-align:center;'>From {$startDate} To {$endDate}</p>";
        }

        $html = '
        <div style="text-align:center;margin-bottom:20px;">
            <img src="http://localhost/belhil_rent_collection/assets/logo.png" style="height:80px;">
        </div>

        <div style="
            position:absolute;
            top:40%;
            left:25%;
            width:50%;
            text-align:center;
            opacity:0.05;
            z-index:-1;
        ">
            <img src="http://localhost/belhil_rent_collection/assets/logo.png" style="width:100%;">
        </div>

        <h3 style="text-align:center;text-transform:capitalize;margin-top:50px;">' . ucfirst($type) . ' Report</h3>
        ' . $dateInfo . '
        <table border="1" width="100%" cellspacing="0" cellpadding="5">
        ';

        if (!empty($data)) {
            $html .= "<tr style='background:#eee'>";
            foreach (array_keys($data[0]) as $header) $html .= "<th>" . htmlspecialchars($header) . "</th>";
            $html .= "</tr>";
            foreach ($data as $row) {
                $html .= "<tr>";
                foreach ($row as $value) $html .= "<td>" . htmlspecialchars($value) . "</td>";
                $html .= "</tr>";
            }
        } else {
            $html .= "<tr><td colspan='".(count($data[0] ?? [1]))."'>No data found</td></tr>";
        }

        $html .= "</table>";

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        if (ob_get_length()) ob_end_clean();
        $dompdf->stream("{$filename}.pdf", ["Attachment" => true]);
        exit;
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<h4><i class="bi bi-file-earmark-bar-graph"></i> Generate Reports</h4>
<?php flash_message(); ?>

<div class="card p-4">
    <form method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Select Report Type</label>
            <select name="type" class="form-select" required>
                <option value="">-- Choose Type --</option>
                <option value="properties">Properties</option>
                <option value="tenants">Tenants</option>
                <option value="invoices">Invoices</option>
                <option value="payments">Payments</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Select Format</label>
            <select name="format" class="form-select" required>
                <option value="">-- Choose Format --</option>
                <option value="excel">Excel (.xls)</option>
                <option value="pdf">PDF (.pdf)</option>
            </select>
        </div>

        <div class="col-md-12 d-flex align-items-end mt-3">
            <button type="submit" name="generate" class="btn btn-primary w-100">
                <i class="bi bi-download"></i> Generate Report
            </button>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
