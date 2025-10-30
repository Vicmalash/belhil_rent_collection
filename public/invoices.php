<?php
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();
include_once __DIR__ . '/../includes/header.php';

// Add invoice
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO invoices (tenant_id, amount, due_date,status,created_at) VALUES (?, ?, ?, 'Unpaid',?)");
    $stmt->execute([$_POST['tenant_id'], $_POST['amount'], $_POST['due_date'],$today]);
    $_SESSION['flash'] = "Invoice created successfully!";
    header("Location: invoices.php");
    exit;
}

$invoices = $pdo->query("SELECT i.*, t.name AS tenant_name FROM invoices i LEFT JOIN tenants t ON i.tenant_id = t.id ORDER BY i.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$tenants = $pdo->query("SELECT * FROM tenants")->fetchAll(PDO::FETCH_ASSOC);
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
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

    /* Invoice status styling */
    .status {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
    }
    .status.Unpaid {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }
    .status.Paid {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }
</style>

<div class="container mt-4">
    <h4><i class="bi bi-receipt"></i> Manage Invoices</h4>
    <?php flash_message(); ?>

    <div class="card mb-4">
        <form method="POST">
            <div class="form-row">
                <div>
                    <label class="form-label">Tenant</label>
                    <select name="tenant_id" class="form-select" required>
                        <option value="">-- Select Tenant --</option>
                        <?php foreach ($tenants as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Amount (Ksh)</label>
                    <input type="number" step="0.01" name="amount" placeholder="Enter amount" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>
            </div>

            <div class="text-end mt-3">
                <button class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Invoice</button>
            </div>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tenant</th>
                <th>Amount (Ksh)</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoices as $i): ?>
            <tr>
                <td><?= $i['id'] ?></td>
                <td><?= htmlspecialchars($i['tenant_name']) ?></td>
                <td><?= number_format($i['amount'], 2) ?></td>
                <td><?= htmlspecialchars($i['due_date']) ?></td>
                <td><span class="status <?= htmlspecialchars($i['status']) ?>"><?= htmlspecialchars($i['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
