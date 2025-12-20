<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the unified login page
header("Location: ../log in/unified_login.php");
exit();
