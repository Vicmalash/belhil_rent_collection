<?php
// Unified session setup
if (session_status() === PHP_SESSION_NONE) {
    session_name("BELHILSESSID");
    session_save_path(__DIR__ . '/../sessions');

    if (!is_dir(__DIR__ . '/../sessions')) {
        mkdir(__DIR__ . '/../sessions', 0777, true);
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',          // Important — makes cookie valid site-wide
        'domain' => '',         // localhost
        'secure' => false,      // true if using https
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
// System Configuration
define('SYSTEM_NAME', 'BELHIL Rent Collection System');
define('BASE_URL', 'http://localhost/belhil_rent_collection/public/');

// Default Admin Credentials (for first login)
define('ADMIN_EMAIL', 'victech04@gmail.com');
define('ADMIN_PASS', 'admin123');
?>