<?php
// Backend for history.php
require_once __DIR__ . '/../../config.php'; // Provides $pdo

// FIXED: Removed redundant PDO connection. $pdo is already available from config.php

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'vehicle_list':
        // Get vehicle/client list (for sidebar table)
        
        // --- PERFORMANCE FIX ---
        // Replaced multiple correlated subqueries with a single JOIN and GROUP BY.
        // Also fixed subqueries to get the *latest* car/plate info, not just a random one.
        $sql = "SELECT
                    u.id, u.fullname AS name,
                    COUNT(o.id) AS total_bookings,
                    (SELECT car_model FROM orders WHERE user_id = u.id AND car_model IS NOT NULL ORDER BY appointment_date DESC LIMIT 1) AS car_name,
                    (SELECT plate_number FROM orders WHERE user_id = u.id AND plate_number IS NOT NULL ORDER BY appointment_date DESC LIMIT 1) AS car_number
                FROM users u
                LEFT JOIN orders o ON u.id = o.user_id
                WHERE u.role = 'customer'
                GROUP BY u.id, u.fullname";
                
        $list = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($list);
        break;

    case 'service_history':
        // Get service log for a client/vehicle
        $user_id = intval($_GET['client_id'] ?? 0);
        
        // --- LOGIC/PERFORMANCE FIX ---
        // The original query only showed services (is_tyre = 0).
        // A true service history should show both services AND tyre purchases.
        // This query now joins both tables and uses IF() to get the correct name.
        $sql = "SELECT
                    o.id,
                    IF(o.is_tyre = 1, t.title, s.title) AS service_name,
                    o.appointment_date,
                    o.amount,
                    o.status,
                    o.notes
                FROM orders o
                LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0
                LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
                WHERE o.user_id = :uid
                ORDER BY o.appointment_date DESC";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['uid' => $user_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'payment_history':
        // Payment details for a client/vehicle
        // This query is simple and already efficient. No changes needed.
        $user_id = intval($_GET['client_id'] ?? 0);
        $sql = "SELECT o.id, o.amount, o.purchase_type, o.appointment_date, o.status
            FROM orders o
            WHERE o.user_id = :uid AND o.amount > 0
            ORDER BY o.appointment_date DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['uid' => $user_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>