<?php include_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= SYSTEM_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            position: fixed;
            top: 56px; /* height of navbar */
            left: 0;
            background-color: #fff;
            border-right: 1px solid #ddd;
            padding-top: 1rem;
        }
        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            margin-bottom: 6px;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #198754;
            color: #fff !important;
            border-radius: 6px;
        }
        .content {
            margin-left: 240px; /* space for sidebar */
            padding: 1.5rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>">🏠 BELHIL RENT SYSTEM</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
        </ul>
    </div>
</nav>
<style>
body {
  padding-top: 70px;
}
.navbar {
  padding-top: 0.4rem;
  padding-bottom: 0.4rem;
}
.navbar-brand {
  font-size: 1.8rem;
}
</style>

<!-- Sidebar -->
<div class="sidebar">
    <ul class="nav flex-column px-2">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="properties.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'properties.php' ? 'active' : '' ?>">
                <i class="bi bi-building me-2"></i> Properties
            </a>
        </li>
        <li class="nav-item">
            <a href="tenants.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'tenants.php' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Tenants
            </a>
        </li>
        <li class="nav-item">
            <a href="invoices.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'invoices.php' ? 'active' : '' ?>">
                <i class="bi bi-receipt me-2"></i> Invoices
            </a>
        </li>
        <li class="nav-item">
            <a href="payments.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active' : '' ?>">
                <i class="bi bi-credit-card me-2"></i> Payments
            </a>
        </li>
        <li class="nav-item">
            <a href="reports.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
    </a>
</li>

    </ul>
</div>

<!-- Main Page Content -->
<div class="content">
