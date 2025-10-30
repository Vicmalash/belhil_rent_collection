<?php
// public/test_password_verify.php — test password_verify against DB entries
error_reporting(E_ALL);
ini_set('display_errors', 1);

$plain = 'MyNewPass#2025'; // <-- replace with the exact password you are trying to use
// e.g. $plain = 'admin123'; or 'YourChosenPassword';

$dbPath = __DIR__ . '/../database/rent_collection.db';
echo "<h3>Testing password_verify against DB users (plain = <b>" . htmlspecialchars($plain) . "</b>)</h3>";

if (!file_exists($dbPath)) {
    echo "<div style='color:red'>ERROR: DB file not found at path above.</div>";
    exit;
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $rows = $pdo->query("SELECT id, email, password FROM users")->fetchAll(PDO::FETCH_ASSOC);

    if (!$rows) {
        echo "<div>No users to test.</div>";
        exit;
    }

    foreach ($rows as $r) {
        $ok = password_verify($plain, $r['password']);
        echo "<div>User ID: ".htmlspecialchars($r['id'])." Email: ".htmlspecialchars($r['email'])." — ";
        echo $ok ? "<span style='color:green;font-weight:600'>MATCH</span>" : "<span style='color:red;font-weight:600'>NO MATCH</span>";
        echo " — stored hash starts with: <code>" . htmlspecialchars(substr($r['password'],0,6)) . "</code></div>";
    }
} catch (Exception $e) {
    echo "<div style='color:red'>PDO Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
