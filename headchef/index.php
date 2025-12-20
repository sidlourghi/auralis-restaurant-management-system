<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'chef') {
    header("Location: /log in/unified_login.php");
    exit();
}

header("Location: /headchef/menu.php");
exit();
?> 