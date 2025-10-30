<?php
// public/show_users.php — read-only inspector
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbPath = __DIR__ . '/../database/rent_collection.db';
echo "<h3>DB Path: " . htmlspecialchars($dbPath) . "</h3>";

if (!file_exists($dbPath)) {
    echo "<div style='color:red'>ERROR: DB file not found at path above.</div>";
    exit;
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $rows = $pdo->query("SELECT id, email, password, role FROM users")->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "<div>No users found in table.</div>";
    } else {
        echo "<table border='1' cellpadding='6'><tr><th>id</th><th>name</th><th>email</th><th>password (raw)</th><th>role</th></tr>";
        foreach ($rows as $r) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($r['id'])."</td>";
            //echo "<td>".htmlspecialchars($r['name'])."</td>";
            echo "<td>".htmlspecialchars($r['email'])."</td>";
            // show first 60 chars of password so it's readable
            echo "<td><code>".htmlspecialchars(substr($r['password'],0,60))."</code>";
            if (strlen($r['password']) > 60) echo "...";
            echo "</td>";
            echo "<td>".htmlspecialchars($r['role'])."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<div style='color:red'>PDO Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
