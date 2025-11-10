<?php
// Backend for payments.php
require_once __DIR__ . '/../../config.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        // Get all payment transactions, optionally filter by search
        $search = trim($_GET['search'] ?? '');
        $sql = "SELECT o.id AS transaction_id, u.fullname AS client_name, 
                COALESCE(t.title, s.title) AS service, o.amount, o.status, o.appointment_date, o.purchase_type, o.buy_subtype,
                o.shipping_fee, o.delivery_address, o.contact_phone, o.notes
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0
                LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
                WHERE o.amount > 0";
        if ($search) {
            $sql .= " AND (u.fullname LIKE :search OR COALESCE(t.title, s.title) LIKE :search OR o.id LIKE :search)";
            $stmt = $pdo->prepare($sql . " ORDER BY o.appointment_date DESC LIMIT 100");
            $stmt->execute(['search' => "%$search%"]);
        } else {
            $stmt = $pdo->query($sql . " ORDER BY o.appointment_date DESC LIMIT 100");
        }
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($transactions);
        break;

    case 'details':
        // Transaction details
        $tid = intval($_GET['transaction_id'] ?? 0);
        $stmt = $pdo->prepare("SELECT o.id AS transaction_id, u.fullname AS client_name, 
                COALESCE(t.title, s.title) AS service, o.amount, o.status, o.appointment_date, o.purchase_type, o.buy_subtype,
                o.shipping_fee, o.delivery_address, o.contact_phone, o.notes
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN services s ON o.item_id = s.id AND o.is_tyre = 0
                LEFT JOIN tyres t ON o.item_id = t.id AND o.is_tyre = 1
                WHERE o.id = :id");
        $stmt->execute(['id' => $tid]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        break;

    case 'mark_paid':
        // Mark transaction as paid
        parse_str(file_get_contents("php://input"), $_POST);
        $tid = intval($_POST['transaction_id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE orders SET status='paid' WHERE id = :id");
        $stmt->execute(['id' => $tid]);
        echo json_encode(['success' => true]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>