<?php
// auth_check.php - Include this at the top of restricted pages

// Session configuration
ini_set('session.cookie_path', '/');
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400); // 24 hours
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION["user_id"]) && isset($_SESSION["role"]);
}

// Check if user has specific role
function hasRole($requiredRole) {
    if (!isLoggedIn()) {
        return false;
    }
    
    // For single role check
    if (is_string($requiredRole)) {
        return $_SESSION["role"] === $requiredRole;
    }
    
    // For array of acceptable roles
    if (is_array($requiredRole)) {
        return in_array($_SESSION["role"], $requiredRole);
    }
    
    return false;
}

// Redirect if not logged in or doesn't have required permission
function requireRole($requiredRole) {
    if (!isLoggedIn()) {
        // Not logged in, redirect to login page
        header("Location: /unified_login.php");
        exit();
    }
    
    if (!hasRole($requiredRole)) {
        // Wrong role, redirect to appropriate error or home page
        header("Location: /access_denied.php");
        exit();
    }
    
    // User is logged in and has the correct role
    return true;
}

// Example usage:
// At the top of a chef page:
// require_once '../auth_check.php';
// requireRole('chef');
// 
// Or for multiple roles:
// requireRole(['manager', 'admin']);