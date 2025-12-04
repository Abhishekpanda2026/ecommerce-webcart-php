<?php
session_start();

// Unset all admin session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

// Destroy the session if no other user is logged in
if (!isset($_SESSION['user_id'])) {
    session_destroy();
}

// Redirect to admin login
header('Location: login.php');
exit;
?>