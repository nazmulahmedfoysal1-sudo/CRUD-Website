<?php
session_start();

// Redirect to dashboard if logged in, otherwise to login
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>
