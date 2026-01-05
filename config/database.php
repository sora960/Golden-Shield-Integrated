<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'blocker_user');
define('DB_PASS', 'your_password'); 
define('DB_NAME', 'pihole_dashboard');

// Pi-hole API Configuration (Added this to fix the Fatal Error)
define('PIHOLE_API_BASE', 'http://127.0.0.1/admin/api.php');
define('PIHOLE_PASSWORD', ''); // Leave empty if no Pi-hole password is set

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";unix_socket=/run/mysqld/mysqld.sock";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>