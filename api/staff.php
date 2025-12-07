<?php
require_once '../config.php';

checkAuth();

$staff_id = $_SESSION['staff_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get staff information
    try {
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone, profile_image, role, hire_date, is_active 
                              FROM staff WHERE id = ?");
        $stmt->execute([$staff_id]);
        $staff = $stmt->fetch();
        
        if ($staff) {
            jsonResponse(['success' => true, 'staff' => $staff]);
        } else {
            jsonResponse(['error' => 'Staff not found'], 404);
        }
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to fetch staff information'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Update staff information
    $data = json_decode(file_get_contents('php://input'), true);
    
    $first_name = isset($data['first_name']) ? sanitizeInput($data['first_name']) : '';
    $last_name = isset($data['last_name']) ? sanitizeInput($data['last_name']) : '';
    $phone = isset($data['phone']) ? sanitizeInput($data['phone']) : '';
    
    if (empty($first_name) || empty($last_name) || empty($phone)) {
        jsonResponse(['error' => 'Missing required fields'], 400);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE staff SET first_name = ?, last_name = ?, phone = ?, updated_at = CURRENT_TIMESTAMP 
                              WHERE id = ?");
        $stmt->execute([$first_name, $last_name, $phone, $staff_id]);
        
        if ($stmt->rowCount() > 0) {
            jsonResponse(['success' => true, 'message' => 'Profile updated successfully']);
        } else {
            jsonResponse(['success' => true, 'message' => 'No changes were made']);
        }
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to update profile'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'change_password') {
    // Change password
    $data = json_decode(file_get_contents('php://input'), true);
    
    $current_password = isset($data['current_password']) ? $data['current_password'] : '';
    $new_password = isset($data['new_password']) ? $data['new_password'] : '';
    
    if (empty($current_password) || empty($new_password)) {
        jsonResponse(['error' => 'Missing required fields'], 400);
    }
    
    // Validate password strength
    if (strlen($new_password) < 8) {
        jsonResponse(['error' => 'Password must be at least 8 characters long'], 400);
    }
    
    try {
        // Verify current password
        $stmt = $pdo->prepare("SELECT password_hash FROM staff WHERE id = ?");
        $stmt->execute([$staff_id]);
        $staff = $stmt->fetch();
        
        if (!$staff || !password_verify($current_password, $staff['password_hash'])) {
            jsonResponse(['error' => 'Current password is incorrect'], 400);
        }
        
        // Update password
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE staff SET password_hash = ? WHERE id = ?");
        $stmt->execute([$new_password_hash, $staff_id]);
        
        jsonResponse(['success' => true, 'message' => 'Password changed successfully']);
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to change password'], 500);
    }
}
?>