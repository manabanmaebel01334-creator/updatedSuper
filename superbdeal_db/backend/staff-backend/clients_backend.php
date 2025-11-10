<?php
// Backend for clients.php
require_once __DIR__ . '/../../config.php'; // Provides $pdo

// FIXED: Removed redundant PDO connection. $pdo is already available from config.php

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        // Client list
        $search = trim($_GET['search'] ?? '');
        
        // --- PERFORMANCE FIX ---
        // Replaced multiple correlated subqueries with a single JOIN and GROUP BY.
        // This is much more efficient and scales better.
        // Also fixed the `car_name` subquery to get the *latest* car model, not a random one.
        $sql = "SELECT
                    u.id, u.fullname, u.username, u.email,
                    SUBSTRING_INDEX(u.fullname, ' ', 1) AS first_name,
                    COUNT(o.id) AS total_bookings,
                    MAX(o.appointment_date) AS last_booking_date,
                    (SELECT car_model FROM orders WHERE user_id = u.id AND car_model IS NOT NULL ORDER BY appointment_date DESC LIMIT 1) AS car_name
                FROM users u
                LEFT JOIN orders o ON u.id = o.user_id
                WHERE u.role = 'customer'";

        $params = [];
        if ($search) {
            $sql .= " AND (u.fullname LIKE :search OR u.email LIKE :search)";
            $params['search'] = "%$search%";
        }
        
        // Group by all non-aggregated columns
        $sql .= " GROUP BY u.id, u.fullname, u.username, u.email";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($clients as &$client) {
            $client['id_str'] = 'C-' . str_pad($client['id'], 3, '0', STR_PAD_LEFT);
            $client['last_booking'] = $client['last_booking_date'];
            unset($client['last_booking_date']);
        }
        echo json_encode($clients);
        break;

    case 'details':
        // Client details
        $id = intval($_GET['id'] ?? 0);
        
        // --- PERFORMANCE FIX ---
        // Replaced subqueries with JOIN and GROUP BY
        // Also fixed the `car_name` subquery to get the *latest* car model.
        $sql = "SELECT
                    u.id, u.fullname, u.username, u.email,
                    COUNT(o.id) AS total_bookings,
                    MAX(o.appointment_date) AS last_booking,
                    (SELECT car_model FROM orders WHERE user_id = u.id AND car_model IS NOT NULL ORDER BY appointment_date DESC LIMIT 1) AS car_name
                FROM users u
                LEFT JOIN orders o ON u.id = o.user_id
                WHERE u.id = :id AND u.role = 'customer'
                GROUP BY u.id, u.fullname, u.username, u.email";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $data['id_str'] = 'C-' . str_pad($data['id'], 3, '0', STR_PAD_LEFT);
        }
        echo json_encode($data);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>