<?php
// backend/manager-backend/orders_backend.php
// Handles data requests for the orders management page (orders.php)

header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/../../config.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    $action = $_GET['action'] ?? 'get_orders';

    if ($action == 'get_orders') {
        // --- 1. Get All Orders ---
        // Joining with 'users' table to get the client's name
        $stmt = $pdo->query("
            SELECT 
                o.id, 
                o.user_id, 
                u.fullname AS client_name,
                o.is_tyre,
                o.item_id,
                o.amount,
                o.appointment_date,
                o.status,
                o.created_at,
                o.notes,
                o.vehicle_type,
                o.car_model,
                o.plate_number
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ");
        
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // We also need to get the item/service title
        $orders_with_details = [];
        foreach ($orders as $order) {
            if ($order['is_tyre']) {
                $stmt_tyre = $pdo->prepare("SELECT title, brand FROM tyres WHERE id = ?");
                $stmt_tyre->execute([$order['item_id']]);
                $item = $stmt_tyre->fetch(PDO::FETCH_ASSOC);
                $order['service_type'] = $item ? $item['brand'] . ' ' . $item['title'] : 'Unknown Tyre';
            } else {
                $stmt_service = $pdo->prepare("SELECT title FROM services WHERE id = ?");
                $stmt_service->execute([$order['item_id']]);
                $item = $stmt_service->fetch(PDO::FETCH_ASSOC);
                $order['service_type'] = $item ? $item['title'] : 'Unknown Service';
            }
            $orders_with_details[] = $order;
        }

        $response = [
            'status' => 'success',
            'data' => $orders_with_details
        ];
    }
    // Add 'update_order_status' action here...

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>