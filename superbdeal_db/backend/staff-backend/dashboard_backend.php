<?php
// Backend for dashboard.php

require_once __DIR__ . '/../../config.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'stats':
        $stats = [];
        $stats['total_bookings'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $stats['monthly_revenue'] = (float)$pdo->query("SELECT IFNULL(SUM(amount),0) FROM orders WHERE MONTH(appointment_date) = MONTH(CURRENT_DATE()) AND YEAR(appointment_date) = YEAR(CURRENT_DATE())")->fetchColumn();
        $stats['active_clients'] = $pdo->query("
            SELECT COUNT(DISTINCT user_id)
            FROM orders
            WHERE MONTH(appointment_date) = MONTH(CURRENT_DATE()) AND YEAR(appointment_date) = YEAR(CURRENT_DATE())
        ")->fetchColumn();
        $stats['pending_payments'] = $pdo->query("
            SELECT COUNT(*)
            FROM orders
            WHERE status='pending' AND amount > 0
        ")->fetchColumn();
        echo json_encode($stats);
        break;

    case 'recent_bookings':
        $sql = "SELECT 
                    o.id, 
                    u.fullname as client, 
                    COALESCE(t.title, s.title, o.service) as service, 
                    o.appointment_date 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0 
                LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
                WHERE o.appointment_date IS NOT NULL
                ORDER BY o.appointment_date DESC
                LIMIT 6";
        $bookings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($bookings);
        break;

    case 'recent_payments':
        $sql = "SELECT o.id, u.fullname as client, o.amount, o.purchase_type, o.appointment_date, o.status
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.amount > 0 AND o.status = 'completed'
                ORDER BY o.appointment_date DESC
                LIMIT 6";
        $payments = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($payments);
        break;

    case 'refresh':
        $stats = [];
        $stats['stats'] = [
            'total_bookings' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
            'monthly_revenue' => (float)$pdo->query("SELECT IFNULL(SUM(amount),0) FROM orders WHERE MONTH(appointment_date) = MONTH(CURRENT_DATE()) AND YEAR(appointment_date) = YEAR(CURRENT_DATE())")->fetchColumn(),
            'active_clients' => $pdo->query("
                SELECT COUNT(DISTINCT user_id)
                FROM orders
                WHERE MONTH(appointment_date) = MONTH(CURRENT_DATE()) AND YEAR(appointment_date) = YEAR(CURRENT_DATE())
            ")->fetchColumn(),
            'pending_payments' => $pdo->query("
                SELECT COUNT(*)
                FROM orders
                WHERE status='pending' AND amount > 0
            ")->fetchColumn(),
        ];
        $stats['bookings'] = $pdo->query("
            SELECT 
                o.id, 
                u.fullname as client, 
                COALESCE(t.title, s.title, o.service) as service, 
                o.appointment_date 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0 
            LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
            WHERE o.appointment_date IS NOT NULL
            ORDER BY o.appointment_date DESC
            LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        $stats['payments'] = $pdo->query("SELECT o.id, u.fullname as client, o.amount, o.purchase_type, o.appointment_date, o.status
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.amount > 0 AND o.status = 'completed'
            ORDER BY o.appointment_date DESC
            LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($stats);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>