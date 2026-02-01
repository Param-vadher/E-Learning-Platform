<?php
require_once '../includes/config.php';
require_once '../includes/session.php';

// Clear all session variables
session_unset();
session_destroy();

// Redirect to admin login
header("Location: login.php");
exit();
?>
