<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'waiter') {
    header("Location: /lo gin/unified_login.php");
    exit();
} else {
    header("Location: dashboard.php");
    exit();
}
?>