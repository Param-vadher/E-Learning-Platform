<?php
require_once '../includes/config.php';
require_once '../includes/session.php';

// Check if admin is logged in
if (isset($_SESSION['admin_id'])) {
    // Admin is logged in, redirect to dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Admin is not logged in, redirect to login page
    header("Location: login.php");
    exit();
}
?>
