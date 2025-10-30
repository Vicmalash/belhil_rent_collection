<?php
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();
include_once __DIR__ . '/../includes/header.php';

// Add tenant
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO tenants (name, email, phone, property_id, lease_start, lease_end, deposit,created_at) VALUES (?, ?, ?, ?, ?, ?, ?,?)");
    $stmt->execute([
        $_POST['name'], $_POST['email'], $_POST['phone'],
        $_POST['property_id'], $_POST['lease_start'], $_POST['lease_end'], $_POST['deposit'],$today
    ]);
    $_SESSION['flash'] = "Tenant added successfully!";
    header("Location: tenants.php");
    exit;
}

$tenants = $pdo->query("SELECT t.*, p.name AS property_name FROM tenants t LEFT JOIN properties p ON t.property_id = p.id")->fetchAll(PDO::FETCH_ASSOC);
$properties = $pdo->query("SELECT * FROM properties")->fetchAll(PDO::FETCH_ASSOC);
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

    .btn-primary, .btn-success {
        border: none;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.3px;
        padding: 10px 25px;
        transition: 0.3s;
        width: 100%;
    }

    .btn-success {
        background-color: #198754;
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
</style>

<div class="container mt-4">
    <h4><i class="bi bi-people"></i> Manage Tenants</h4>
    <?php flash_message(); ?>

    <div class="card mb-4">
        <form method="POST">
            <div class="form-row">
                <div>
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" placeholder="Enter tenant name" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" placeholder="Enter email" class="form-control">
                </div>

                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" placeholder="Enter phone" class="form-control">
                </div>

                <div>
                    <label class="form-label">Property</label>
                    <select name="property_id" class="form-select" required>
                        <option value="">-- Select Property --</option>
                        <?php foreach ($properties as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Lease Start</label>
                    <input type="date" name="lease_start" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Lease End</label>
                    <input type="date" name="lease_end" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Deposit (Ksh)</label>
                    <input type="number" step="0.01" name="deposit" placeholder="e.g. 15000" class="form-control">
                </div>
            </div>

            <div class="text-end mt-3">
                <button class="btn btn-success"><i class="bi bi-person-plus"></i> Add Tenant</button>
            </div>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tenant Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Property</th>
                <th>Lease Start</th>
                <th>Lease End</th>
                <th>Deposit (Ksh)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tenants as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= htmlspecialchars($t['name']) ?></td>
                <td><?= htmlspecialchars($t['email']) ?></td>
                <td><?= htmlspecialchars($t['phone']) ?></td>
                <td><?= htmlspecialchars($t['property_name']) ?></td>
                <td><?= htmlspecialchars($t['lease_start']) ?></td>
                <td><?= htmlspecialchars($t['lease_end']) ?></td>
                <td><?= number_format($t['deposit'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
