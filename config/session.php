<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$timeout = 15 * 60; // 15 minutes

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        header("Location: ../auth/login.php");
        exit;
    }
}

// Update last activity time
$_SESSION['last_activity'] = time();
