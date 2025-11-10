<?php
// backend/manager-backend/payments_backend.php
// Handles data requests for the payments management page (payments.php)

header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ .  '/../../config.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    $action = $_GET['action'] ?? 'get_data';

    if ($action == 'get_data') {
        // --- 1. Get Payment Stats ---
        // Total Revenue (Month)
        // UPDATED: Changed status from 'pending' to 'complete' for logical accuracy of "Revenue"
        $stmt_revenue = $pdo->query("
            SELECT SUM(amount) 
            FROM orders 
            WHERE status = 'complete' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())
        ");
        $revenue_month = $stmt_revenue->fetchColumn() ?? 0;

        // Pending Payments (Count)
        $stmt_pending = $pdo->query("SELECT COUNT(id) FROM orders WHERE status = 'pending'");
        $pending_count = $stmt_pending->fetchColumn() ?? 0;

        // Pending Payments (Total Amount)
        $stmt_pending_total = $pdo->query("SELECT SUM(amount) FROM orders WHERE status = 'pending'");
        $pending_total = $stmt_pending_total->fetchColumn() ?? 0;

        // --- 2. Get Recent Transactions Log ---
        // This will be similar to the orders_backend.php query
        $stmt_transactions = $pdo->query("
            SELECT 
                o.id, 
                u.fullname AS client_name,
                o.amount,
                o.status,
                o.created_at,
                o.notes
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 10
        ");
        $transactions = $stmt_transactions->fetchAll(PDO::FETCH_ASSOC);

        // --- 3. Get Chart Data ---
        // This is the same query from dashboard_backend.php.
        // Consider creating a shared function for this.
        $stmt_chart = $pdo->query("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') AS month,
                SUM(amount) AS monthly_revenue
            FROM orders
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY month
            ORDER BY month ASC
        ");
        $revenue_chart_data = $stmt_chart->fetchAll(PDO::FETCH_ASSOC);
        
        $response = [
            'status' => 'success',
            'data' => [
                'stats' => [
                    'revenue_month' => $revenue_month,
                    'pending_count' => $pending_count,
                    'pending_total' => $pending_total
                    // Add other stats as needed
                ],
                'transactions' => $transactions,
                'revenue_chart' => $revenue_chart_data
                // Add payment method chart data here
            ]
        ];
    }

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>