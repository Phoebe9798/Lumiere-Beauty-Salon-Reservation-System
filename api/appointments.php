<?php
require_once '../config.php';

checkAuth();

$staff_id = $_SESSION['staff_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get appointments for a specific date
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    
    try {
        $stmt = $pdo->prepare("SELECT 
            a.id,
            a.appointment_date,
            a.appointment_time,
            a.duration_minutes,
            a.status,
            a.total_price,
            a.notes,
            c.first_name as customer_first_name,
            c.last_name as customer_last_name,
            c.phone as customer_phone,
            s.name as service_name,
            s.duration_minutes as service_duration
            FROM appointments a
            JOIN customers c ON a.customer_id = c.id
            JOIN services s ON a.service_id = s.id
            WHERE a.staff_id = ? AND a.appointment_date = ?
            ORDER BY a.appointment_time");
        
        $stmt->execute([$staff_id, $date]);
        $appointments = $stmt->fetchAll();
        
        // Format time for display
        foreach ($appointments as &$appointment) {
            $appointment['appointment_time_formatted'] = date('h:i A', strtotime($appointment['appointment_time']));
            $appointment['customer_name'] = $appointment['customer_first_name'] . ' ' . $appointment['customer_last_name'];
        }
        
        jsonResponse(['success' => true, 'appointments' => $appointments]);
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to fetch appointments'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Update appointment status
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['appointment_id']) || !isset($data['status'])) {
        jsonResponse(['error' => 'Missing required fields'], 400);
    }
    
    $appointment_id = $data['appointment_id'];
    $status = $data['status'];
    
    // Validate status
    $valid_statuses = ['confirmed', 'completed', 'cancelled', 'no_show'];
    if (!in_array($status, $valid_statuses)) {
        jsonResponse(['error' => 'Invalid status'], 400);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ? AND staff_id = ?");
        $stmt->execute([$status, $appointment_id, $staff_id]);
        
        if ($stmt->rowCount() > 0) {
            jsonResponse(['success' => true, 'message' => 'Appointment status updated successfully']);
        } else {
            jsonResponse(['error' => 'Appointment not found or not authorized'], 404);
        }
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to update appointment status'], 500);
    }
}
?>