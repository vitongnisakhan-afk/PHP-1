<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// បើមិនទាន់ Login ទេ បញ្ជូនទៅ login.php
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>