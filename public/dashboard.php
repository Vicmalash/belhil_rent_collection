<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h3>Welcome to <?= SYSTEM_NAME ?></h3>
<p>This is your main dashboard. You can manage properties, tenants, invoices, and payments here.</p>

<div class="row">
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Properties</h5>
            <a href="properties.php" class="btn btn-primary btn-sm">Manage</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Tenants</h5>
            <a href="tenants.php" class="btn btn-primary btn-sm">Manage</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Invoices</h5>
            <a href="invoices.php" class="btn btn-primary btn-sm">Manage</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Payments</h5>
            <a href="payments.php" class="btn btn-primary btn-sm">Manage</a>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
