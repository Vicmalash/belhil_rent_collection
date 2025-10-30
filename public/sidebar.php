<!-- /includes/sidebar.php -->
<div class="d-flex flex-column p-3 bg-light border-end" style="width: 220px; min-height: 100vh; position: fixed;">
    <h5 class="mb-4 text-center text-success">🏠 Belhil System</h5>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active bg-success text-white' : 'text-dark' ?>">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="properties.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'properties.php' ? 'active bg-success text-white' : 'text-dark' ?>">
                <i class="bi bi-building me-1"></i> Properties
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="tenants.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'tenants.php' ? 'active bg-success text-white' : 'text-dark' ?>">
                <i class="bi bi-people me-1"></i> Tenants
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="invoices.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'invoices.php' ? 'active bg-success text-white' : 'text-dark' ?>">
                <i class="bi bi-receipt me-1"></i> Invoices
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="payments.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active bg-success text-white' : 'text-dark' ?>">
                <i class="bi bi-credit-card me-1"></i> Payments
            </a>
        </li>
        <li class="nav-item mt-3">
            <a href="logout.php" class="btn btn-outline-danger w-100">Logout</a>
        </li>
    </ul>
</div>
