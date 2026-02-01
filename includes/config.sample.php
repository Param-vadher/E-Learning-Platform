<?php
// Database Configuration for PU Learning
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'PULR');

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Site Configuration
define('SITE_NAME', 'PU Learning');
define('SITE_URL', 'http://localhost/E-L/');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
