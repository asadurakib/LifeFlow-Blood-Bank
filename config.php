<?php
// =============================================
//  DATABASE CONFIGURATION
// =============================================

// Start session FIRST before anything else
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // আপনার MySQL username
define('DB_PASS', '');            // আপনার MySQL password
define('DB_NAME', 'bloodbank_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("<div style='font-family:sans-serif;padding:20px;background:#fee;color:#c00;border:1px solid #c00;margin:20px;border-radius:8px;'><h3>Database Connection Failed!</h3><p>Error: " . mysqli_connect_error() . "</p><p>Check <strong>includes/config.php</strong></p></div>");
}

mysqli_set_charset($conn, 'utf8');

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn($role) {
    return isset($_SESSION[$role . '_id']);
}

function requireLogin($role, $redirect) {
    if (!isLoggedIn($role)) {
        redirect($redirect);
    }
}
