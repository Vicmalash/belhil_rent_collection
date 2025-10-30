<?php
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();
include 'header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $rent_amount = $_POST['rent_amount'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO properties (name, location, rent_amount, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $location, $rent_amount, $status]);
    $_SESSION['flash'] = "Property added successfully!";
    header("Location: properties.php");
    exit;
}

// Fetch properties
$properties = $pdo->query("SELECT * FROM properties ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h4>Manage Properties</h4>
<?php flash_message(); ?>

<div class="card p-3 mb-4">
    <form method="POST">
        <div class="row">
            <div class="col-md-3"><input type="text" name="name" placeholder="Property Name" class="form-control" required></div>
            <div class="col-md-3"><input type="text" name="location" placeholder="Location" class="form-control" required></div>
            <div class="col-md-2"><input type="number" step="0.01" name="rent_amount" placeholder="Rent Amount" class="form-control" required></div>
            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option>Vacant</option>
                    <option>Occupied</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add Property</button></div>
        </div>
    </form>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Location</th><th>Rent</th><th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($properties as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['location']) ?></td>
            <td><?= number_format($p['rent_amount'], 2) ?></td>
            <td><?= $p['status'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
