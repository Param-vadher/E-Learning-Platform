<?php
require_once '../includes/config.php';
require_once '../includes/session.php';

// Clear all session variables
session_unset();
session_destroy();

// Redirect to home page
header("Location: " . SITE_URL . "index.php");
exit();
?>
