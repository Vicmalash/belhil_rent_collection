<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $dbPath = __DIR__ . '/../database/rent_collection.db';
    echo "<h4>DB path: $dbPath</h4>";
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $email = 'victech04@gmail.com';
    $plain = 'MyNewPass#2025'; // login password
    $hash = password_hash($plain, PASSWORD_DEFAULT);

    // Delete any old record
    $pdo->prepare("DELETE FROM users WHERE email = ?")->execute([$email]);

    // Insert new admin
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmt->execute([$email, $hash, 'admin']);

    // Verify right away
    $verify = password_verify($plain, $hash) ? '✅ Match verified' : '❌ Mismatch!';
    echo "Inserted new admin.<br>Email: <b>$email</b><br>Password: <b>$plain</b><br><b>$verify</b>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
