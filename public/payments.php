<?php
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();
include_once __DIR__ . '/../includes/header.php';

// Add payment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO payments (invoice_id, amount, payment_date, method, reference,created_at) VALUES (?,?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['invoice_id'], $_POST['amount'], $_POST['payment_date'],
        $_POST['method'], $_POST['reference'],$today
    ]);

    $pdo->prepare("UPDATE invoices SET status='Paid' WHERE id=?")->execute([$_POST['invoice_id']]);

    $_SESSION['flash'] = "Payment recorded successfully!";
    header("Location: payments.php");
    exit;
}

$payments = $pdo->query("SELECT p.*, i.amount AS invoice_amount, i.id AS inv_id FROM payments p LEFT JOIN invoices i ON p.invoice_id = i.id ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$invoices = $pdo->query("SELECT * FROM invoices WHERE status='Unpaid'")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    body {
        background-color: #f4f6fa;
        font-family: 'Poppins', sans-serif;
    }

    h4 {
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 25px;
        border-left: 5px solid #0d6efd;
        padding-left: 10px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        background: #fff;
        padding: 2rem;
    }

    .form-label {
        font-weight: 500;
        color: #333;
        margin-bottom: 6px;
        display: block;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.3s ease;
        height: 44px;
        padding-left: 12px;
        width: 100%;
    }

    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 6px rgba(13, 110, 253, 0.25);
    }

    .btn-success {
        background-color: #198754;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.3px;
        padding: 10px 25px;
        transition: 0.3s;
        width: 100%;
    }

    .btn-success:hover {
        background-color: #157347;
        transform: translateY(-2px);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.2rem;
        margin-bottom: 1.5rem;
    }

    table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        width: 100%;
    }

    thead {
        background: #0d6efd;
        color: #fff;
    }

    th, td {
        text-align: center;
        vertical-align: middle !important;
        padding: 12px;
    }

    tbody tr:hover {
        background-color: #f3f6ff;
        transition: 0.2s;
    }

    .alert-info {
        background-color: #e8f0ff;
        color: #0d6efd;
        border: 1px solid #cfe2ff;
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 500;
    }

    .table th {
        font-weight: 600;
    }
</style>

<div class="container mt-4">
    <h4><i class="bi bi-cash-stack"></i> Manage Payments</h4>
    <?php flash_message(); ?>

   <div class="card mb-4 p-4">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Invoice</label>
                <select name="invoice_id" class="form-select" required>
                    <option value="">-- Select Invoice --</option>
                    <?php foreach ($invoices as $i): ?>
                        <option value="<?= $i['id'] ?>">
                            Invoice #<?= $i['id'] ?> - Ksh <?= number_format($i['amount'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Amount Paid (Ksh)</label>
                <input type="number" step="0.01" name="amount" placeholder="Enter amount" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select name="method" id="method" class="form-select" required>
                    <option value="">-- Select Method --</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="MPESA">MPESA</option>
                    <option value="Cheque">Cheque</option>
                    <!--<option value="Other">Other</option>-->
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Reference</label>
                <input type="text" name="reference" placeholder="Transaction reference" class="form-control">
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Record Payment
            </button>
        </div>
    </form>
</div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Invoice</th>
                <th>Amount (Ksh)</th>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Reference</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td>#<?= $p['inv_id'] ?></td>
                <td><?= number_format($p['amount'], 2) ?></td>
                <td><?= htmlspecialchars($p['payment_date']) ?></td>
                <td><?= htmlspecialchars($p['method']) ?></td>
                <td><?= htmlspecialchars($p['reference']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
