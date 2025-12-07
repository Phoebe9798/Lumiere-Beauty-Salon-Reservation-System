<?php
require_once '../config.php';

checkAuth();

$staff_id = $_SESSION['staff_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $period = isset($_GET['period']) ? $_GET['period'] : 'month';
    
    try {
        // Get current date and period start date
        $current_date = date('Y-m-d');
        
        if ($period === 'month') {
            $start_date = date('Y-m-01');
        } elseif ($period === 'week') {
            $start_date = date('Y-m-d', strtotime('monday this week'));
        } else {
            $start_date = date('Y-01-01'); // year
        }
        
        // Get performance metrics
        $metrics = [];
        
        // Total completed appointments
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments 
                              WHERE staff_id = ? AND status = 'completed' 
                              AND appointment_date >= ? AND appointment_date <= ?");
        $stmt->execute([$staff_id, $start_date, $current_date]);
        $metrics['completed_appointments'] = $stmt->fetchColumn();
        
        // Total revenue
        $stmt = $pdo->prepare("SELECT SUM(total_price) as total FROM appointments 
                              WHERE staff_id = ? AND status = 'completed' 
                              AND appointment_date >= ? AND appointment_date <= ?");
        $stmt->execute([$staff_id, $start_date, $current_date]);
        $metrics['total_revenue'] = $stmt->fetchColumn() ?: 0;
        
        // Average rating
        $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM customer_ratings 
                              WHERE staff_id = ? AND created_at >= ?");
        $stmt->execute([$staff_id, $start_date]);
        $metrics['average_rating'] = round($stmt->fetchColumn() ?: 0, 1);
        
        // Unique clients
        $stmt = $pdo->prepare("SELECT COUNT(DISTINCT customer_id) as total FROM appointments 
                              WHERE staff_id = ? AND appointment_date >= ? AND appointment_date <= ?");
        $stmt->execute([$staff_id, $start_date, $current_date]);
        $metrics['unique_clients'] = $stmt->fetchColumn();
        
        // Monthly revenue trend (last 12 months)
        $revenue_trend = [];
        for ($i = 11; $i >= 0; $i--) {
            $month_start = date('Y-m-01', strtotime("-$i months"));
            $month_end = date('Y-m-t', strtotime("-$i months"));
            $month_name = date('M', strtotime("-$i months"));
            
            $stmt = $pdo->prepare("SELECT SUM(total_price) as total FROM appointments 
                                  WHERE staff_id = ? AND status = 'completed' 
                                  AND appointment_date >= ? AND appointment_date <= ?");
            $stmt->execute([$staff_id, $month_start, $month_end]);
            $revenue = $stmt->fetchColumn() ?: 0;
            
            $revenue_trend[] = [
                'month' => $month_name,
                'revenue' => (float)$revenue
            ];
        }
        
        // Service distribution
        $service_distribution = [];
        $stmt = $pdo->prepare("SELECT s.name, COUNT(*) as count FROM appointments a
                              JOIN services s ON a.service_id = s.id
                              WHERE a.staff_id = ? AND a.status = 'completed'
                              AND a.appointment_date >= ? AND a.appointment_date <= ?
                              GROUP BY s.id ORDER BY count DESC");
        $stmt->execute([$staff_id, $start_date, $current_date]);
        $service_distribution = $stmt->fetchAll();
        
        // Recent activity
        $recent_activity = [];
        $stmt = $pdo->prepare("SELECT 
                              a.appointment_date,
                              a.appointment_time,
                              a.status,
                              c.first_name as customer_first_name,
                              c.last_name as customer_last_name,
                              s.name as service_name
                              FROM appointments a
                              JOIN customers c ON a.customer_id = c.id
                              JOIN services s ON a.service_id = s.id
                              WHERE a.staff_id = ?
                              ORDER BY a.appointment_date DESC, a.appointment_time DESC
                              LIMIT 10");
        $stmt->execute([$staff_id]);
        $recent_appointments = $stmt->fetchAll();
        
        foreach ($recent_appointments as $appointment) {
            $recent_activity[] = [
                'type' => 'appointment',
                'description' => "{$appointment['status']} appointment with {$appointment['customer_first_name']} {$appointment['customer_last_name']}",
                'service' => $appointment['service_name'],
                'date' => $appointment['appointment_date'],
                'time' => $appointment['appointment_time']
            ];
        }
        
        // Add ratings to recent activity
        $stmt = $pdo->prepare("SELECT cr.rating, cr.comment, cr.created_at,
                              c.first_name as customer_first_name, c.last_name as customer_last_name
                              FROM customer_ratings cr
                              JOIN customers c ON cr.customer_id = c.id
                              WHERE cr.staff_id = ?
                              ORDER BY cr.created_at DESC
                              LIMIT 5");
        $stmt->execute([$staff_id]);
        $recent_ratings = $stmt->fetchAll();
        
        foreach ($recent_ratings as $rating) {
            $recent_activity[] = [
                'type' => 'rating',
                'description' => "Received {$rating['rating']}-star rating from {$rating['customer_first_name']} {$rating['customer_last_name']}",
                'comment' => $rating['comment'],
                'date' => $rating['created_at']
            ];
        }
        
        // Sort recent activity by date
        usort($recent_activity, function($a, $b) {
            $date_a = isset($a['date']) ? $a['date'] : '';
            $date_b = isset($b['date']) ? $b['date'] : '';
            return strtotime($date_b) - strtotime($date_a);
        });
        
        // Limit to 10 items
        $recent_activity = array_slice($recent_activity, 0, 10);
        
        jsonResponse([
            'success' => true,
            'metrics' => $metrics,
            'revenue_trend' => $revenue_trend,
            'service_distribution' => $service_distribution,
            'recent_activity' => $recent_activity
        ]);
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Failed to fetch performance data'], 500);
    }
}
?>