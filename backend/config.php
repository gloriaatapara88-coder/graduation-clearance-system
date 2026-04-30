<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "graduation_clearance";

// start session for APIs that rely on session data / CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Security functions
function escapeHTML($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function validateInput($data, $type = 'string') {
    $data = trim($data);
    switch($type) {
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL);
        case 'int':
            return filter_var($data, FILTER_VALIDATE_INT);
        case 'string':
            return !empty($data) ? $data : false;
        default:
            return $data;
    }
}

function sanitizeInput($data) {
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>