<?php
// Database Connection (SQLite for localhost simplicity)
$dbFile = __DIR__ . '/../database/rent_collection.db';

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize database if not exists
if (isset($_GET['init'])) {
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $pdo->exec($schema);
    echo "Database initialized successfully!";
    exit;
}
?>