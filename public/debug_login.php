<?php
// public/debug_login.php  — drop this file, open in browser, read output, then delete it
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Debug login helper</h3>";

// ------------- set the credentials you are testing -------------
$email = 'victech04@gmail.com';    // change to the exact email you type at login
$plain = 'MyNewPass#2025';         // change to the exact password you type at login
// ---------------------------------------------------------------

try {
    // Show the includes/db.php resolved path if exists
    $dbConfigFile = realpath(__DIR__ . '/../includes/db.php');
    echo "<div><b>includes/db.php path:</b> " . htmlspecialchars($dbConfigFile ?: 'NOT FOUND') . "</div>";

    // If includes/db.php exists try to include it and show the PDO connection info.
    if ($dbConfigFile && file_exists($dbConfigFile)) {
        // include but avoid it creating sessions or redirects; we only want the PDO object if defined
        // many apps define $pdo in includes/db.php; try to include safely
        include_once $dbConfigFile;
    }

    // Determine DB path used by app: try common variables or fallback to expected sqlite file
    $possiblePaths = [
        // typical in our tutorial
        realpath(__DIR__ . '/../database/rent_collection.db'),
        // alternative names
        realpath(__DIR__ . '/../database/database.sqlite'),
        realpath(__DIR__ . '/../database/db.sqlite'),
    ];

    // Try to detect PDO $pdo if defined by includes/db.php
    $pdo = null;
    if (isset($pdo) && $pdo instanceof PDO) {
        echo "<div><b>PDO found from includes/db.php</b></div>";
    } else {
        // attempt to create PDO with default expected path
        $resolved = $possiblePaths[0] ?: $possiblePaths[1] ?: $possiblePaths[2];
        echo "<div><b>Attempting to connect to SQLite path:</b> " . htmlspecialchars($resolved ?: 'NONE') . "</div>";
        if (!$resolved) throw new Exception("Could not find an expected database file. Check includes/db.php.");
        $pdo = new PDO('sqlite:' . $resolved);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Print DB file actually used by PDO (sqlite specific)
    $res = $pdo->query("PRAGMA database_list;")->fetchAll(PDO::FETCH_ASSOC);
    if ($res) {
        foreach ($res as $row) {
            echo "<div><b>Attached DB:</b> name=" . htmlspecialchars($row['name']) . " file=" . htmlspecialchars($row['file']) . "</div>";
        }
    }

    // Show tables
    echo "<h4>Tables</h4>";
    $tables = $pdo->query("SELECT email FROM sqlite_master WHERE type='table' ORDER BY name;")->fetchAll(PDO::FETCH_COLUMN);
    if (!$tables) {
        echo "<div style='color:orange'>No tables found in this DB.</div>";
    } else {
        echo "<div>" . htmlspecialchars(implode(', ', $tables)) . "</div>";
    }

    // Show users table rows (safe truncated)
    echo "<h4>Users table content (first 100 chars of password)</h4>";
    $rows = $pdo->query("SELECT id,email, password, role FROM users")->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "<div style='color:red'>No users found (users table empty or missing).</div>";
    } else {
        echo "<table border='1' cellpadding='5'><tr><th>id</th><th>name</th><th>email</th><th>password (prefix)</th><th>role</th></tr>";
        foreach ($rows as $r) {
            $pw = $r['password'] ?? '';
            echo "<tr>";
            echo "<td>".htmlspecialchars($r['id'])."</td>";
            echo "<td>".htmlspecialchars($r['name'])."</td>";
            echo "<td>".htmlspecialchars($r['email'])."</td>";
            echo "<td><code>".htmlspecialchars(substr($pw,0,60)).(strlen($pw)>60?'...':'')."</code></td>";
            echo "<td>".htmlspecialchars($r['role'])."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    // Attempt password verification for the row matching $email
    echo "<h4>Password verify test</h4>";
    $stmt = $pdo->prepare("SELECT id, email, password FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        echo "<div style='color:red'>No user found with email: " . htmlspecialchars($email) . "</div>";
    } else {
        echo "<div>Found user id=" . htmlspecialchars($user['id']) . " email=" . htmlspecialchars($user['email']) . "</div>";
        $stored = $user['password'];
        $ok = password_verify($plain, $stored);
        echo "<div>password_verify result for the plain password you provided: ";
        echo $ok ? "<span style='color:green;font-weight:700'>MATCH</span>" : "<span style='color:red;font-weight:700'>NO MATCH</span>";
        echo "</div>";

        // Also try password_verify against a freshly created hash of the plain to sanity-check password_verify works
        $fresh = password_hash($plain, PASSWORD_DEFAULT);
        echo "<div>Self-check: password_verify(plain, password_hash(plain)) => ";
        echo password_verify($plain, $fresh) ? "<span style='color:green'>OK</span>" : "<span style='color:red'>FAIL</span>";
        echo "</div>";
    }

    // Emulate login logic used by app
    echo "<h4>Emulated login logic</h4>";
    if ($user && password_verify($plain, $stored)) {
        echo "<div style='color:green'>If you submit this email/password to the app it <b>should</b> log you in.</div>";
    } else {
        echo "<div style='color:orange'>If login still fails in the app, likely causes:</div>";
        echo "<ul>";
        echo "<li>Login form posts to a different script/file that uses a different DB path</li>";
        echo "<li>Session handling (session_start) missing or session cookie blocked</li>";
        echo "<li>Old/duplicate copies of the project exist and Apache is serving another folder</li>";
        echo "<li>Login code is doing a plain-text comparison or using wrong field names</li>";
        echo "</ul>";
    }

    // Print PHP session status
    echo "<h4>Session info</h4>";
    echo "<div>session_status(): " . session_status() . "</div>";
    echo "<div>session_id(): " . session_id() . "</div>";

    echo "<h4>Next steps</h4>";
    echo "<ol>";
    echo "<li>Open this page and copy the full output and paste it here.</li>";
    echo "<li>If NO MATCH, run the reset script I gave earlier (or I can provide a safer one-shot insert) and re-run this page.</li>";
    echo "<li>Then overwrite your <code>public/login.php</code> with the secure login snippet I provide below.</li>";
    echo "</ol>";

} catch (Exception $e) {
    echo "<div style='color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
echo "<h4>Users table structure</h4>";
$cols = $pdo->query("PRAGMA table_info(users);")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $col) {
    echo htmlspecialchars($col['name']) . " (" . htmlspecialchars($col['type']) . ")<br>";
}
