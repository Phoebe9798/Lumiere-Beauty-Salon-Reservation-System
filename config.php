<?php
// Database configuration
define('DB_HOST', 'sql12.freesqldatabase.com');
define('DB_NAME', 'sql12810487');
define('DB_USER', 'sql12810487');
define('DB_PASS', 'bMQ7LPiA6X');
define('DB_PORT', 3306);   

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session
session_start();

// Helper functions
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function checkAuth() {
    if (!isset($_SESSION['staff_id'])) {
        jsonResponse(['error' => 'Unauthorized'], 401);
    }
}
?>