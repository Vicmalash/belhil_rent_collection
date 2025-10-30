<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/functions.php';
require_login();
include_once __DIR__ . '/../includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $rent_amount = $_POST['rent_amount'];
    $status = $_POST['status'];

    // ✅ Handle image upload (safe + correct path)
    $image = null;
    $uploadDir = __DIR__ . "/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // create uploads folder if missing
    }

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $imageName;
        }
    }

    // ✅ Insert into database
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO properties (name, location, rent_amount, status, image,created_at) VALUES (?, ?, ?, ?, ?,?)");
    $stmt->execute([$name, $location, $rent_amount, $status, $image,$today]);
    
    $_SESSION['flash'] = "Property added successfully!";
    header("Location: properties.php");
    exit;
}

// Fetch properties
$properties = $pdo->query("SELECT * FROM properties ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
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

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.3px;
        padding: 10px 25px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-2px);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem; /* spacing between inputs */
        margin-bottom: 1.5rem;
    }

    table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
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

    .property-image {
    width: 120px;              /* slightly larger for clarity */
    height: auto;              /* keep natural proportion */
    object-fit: contain;       /* show entire image */
    border-radius: 6px;
    border: 1px solid #ddd;
    background-color: #f8f9fa; /* adds soft background for non-square images */
    padding: 4px;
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
    <h4><i class="bi bi-building"></i> Manage Properties</h4>
    <?php flash_message(); ?>

    <div class="card mb-4">
        <form method="POST" enctype="multipart/form-data">
            
            <div class="form-row">
                <div>
                    <label class="form-label">Property Name</label>
                    <input type="text" name="name" placeholder="Enter property name" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Location</label>
                    <input type="text" name="location" placeholder="Enter location" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Rent Amount (Ksh)</label>
                    <input type="number" step="0.01" name="rent_amount" placeholder="e.g. 12000" class="form-control" required>
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Select Status --</option>
                        <option>Vacant</option>
                        <option>Occupied</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Property Image</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>
            </div>

            <div class="text-end mt-4">
                <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Property</button>
            </div>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Property Name</th>
                <th>Location</th>
                <th>Rent (Ksh)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($properties as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="property-image">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['location']) ?></td>
                <td><?= number_format($p['rent_amount'], 2) ?></td>
                <td><?= htmlspecialchars($p['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
