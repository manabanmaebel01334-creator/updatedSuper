<?php
// Backend for Bookings Dashboard (bookings.php)
require_once __DIR__ . '/../../config.php'; // This provides the $pdo object

// The redundant PDO connection seems to be already fixed here.

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'calendar':
        // Get bookings for a given month
        $month = $_GET['month'] ?? date('Y-m');
        $start = $month . '-01';
        $end = date('Y-m-t', strtotime($start));
        
        // Ensure to select dates past today for "upcoming"
        $stmt = $pdo->prepare("SELECT DATE(appointment_date) as app_date, COUNT(*) as slots
            FROM orders 
            WHERE appointment_date BETWEEN :start AND :end
            AND status = 'pending'
            GROUP BY DATE(appointment_date)");
        $stmt->execute(['start' => $start . ' 00:00:00', 'end' => $end . ' 23:59:59']);
        
        $days = [];
        foreach ($stmt as $row) {
            $days[$row['app_date']] = (int)$row['slots'];
        }
        echo json_encode($days);
        break;

    case 'bookings_by_date':
        // Get bookings for a specific date
        $date = $_GET['date'] ?? date('Y-m-d');
        
        // --- PERFORMANCE FIX ---
        // The original query `WHERE DATE(o.appointment_date) = :date` is not "SARGable",
        // which means it can't use an index on the `appointment_date` column.
        // This will cause slow queries as your `orders` table grows.
        // The fix is to use a `BETWEEN` clause on the DATETIME column itself.
        
        $start_date = $date . ' 00:00:00';
        $end_date = $date . ' 23:59:59';
        
        $stmt = $pdo->prepare("SELECT o.id, o.appointment_date, o.status, u.fullname as client,
                                     o.contact_phone, s.title as service, t.title as tyre, o.is_tyre
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0
            LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
            WHERE o.appointment_date BETWEEN :start AND :end
            ORDER BY o.appointment_date ASC");
        
        // Bind the new start and end parameters
        $stmt->execute(['start' => $start_date, 'end' => $end_date]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'details':
        // Booking details
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT o.*, u.fullname as client, s.title as service, t.title as tyre
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0
            LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
            WHERE o.id = :id");
        $stmt->execute(['id' => $id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($booking);
        break;

    case 'cancel':
        // Cancel a booking (POST, expects booking id)
        // This logic correctly handles the 'application/x-www-form-urlencoded'
        // content type sent by the frontend.
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) {
             parse_str(file_get_contents("php://input"), $input);
        }
        
        $id = intval($input['id'] ?? 0);
        
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE orders SET status='canceled' WHERE id = :id AND status != 'complete'");
            $stmt->execute(['id' => $id]);
            echo json_encode(['success' => $stmt->rowCount() > 0]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid ID']);
        }
        break;

    case 'stats':
        // Get booking stats
        $stats = [
            'total_upcoming' => $pdo->query("SELECT COUNT(*) FROM orders WHERE appointment_date > CURRENT_TIMESTAMP AND status='pending'")->fetchColumn(),
            'high_priority' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending' AND amount > 1000")->fetchColumn(),
            'medium_priority' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending' AND amount BETWEEN 500 AND 1000")->fetchColumn(),
            'low_priority' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending' AND amount < 500")->fetchColumn(),
        ];
        echo json_encode($stats);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>