<?php
session_start();

/**
 * Check if admin is logged in
 */
function checkAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Log out the admin
 */
function logout() {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
