<?php
// Backend for dashboard.php
// Fetches all dynamic data for the manager overview

require_once __DIR__ . '/../../config.php';

header('Content-Type: application/json');

/**
 * Sends a successful JSON response.
 * @param mixed $data The data to send
 */
function json_response($data) {
    echo json_encode(['status' => 'success', 'data' => $data]);
    exit;
}

/**
 * Sends an error JSON response.
 * @param string $message The error message
 * @param int $code The HTTP response code
 */
function json_error($message, $code = 400) {
    http_response_code($code);
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        /**
         * Fetches the 4 main statistics cards
         */
        case 'stats':
            $stats = [];
            
            // 1. Total Revenue (Completed)
            $stats['total_revenue'] = (float)$pdo->query("
                SELECT IFNULL(SUM(amount), 0) 
                FROM orders 
                WHERE status = 'completed'
            ")->fetchColumn();

            // 2. New Work Orders (Today)
            $stats['new_orders'] = (int)$pdo->query("
                SELECT COUNT(*) 
                FROM orders 
                WHERE DATE(created_at) = CURDATE()
            ")->fetchColumn();

            // 3. Total Tyre Stock
            $stats['total_stock'] = (int)$pdo->query("
                SELECT IFNULL(SUM(stock), 0) 
                FROM tyres
            ")->fetchColumn();

            // 4. Active Staff (Staff, Manager, Admin)
            $stats['active_staff'] = (int)$pdo->query("
                SELECT COUNT(*) 
                FROM users 
                WHERE role IN ('staff', 'manager', 'admin')
            ")->fetchColumn();

            json_response($stats);
            break;

        /**
         * Fetches revenue data for the last 6 months (for line chart)
         */
        case 'revenue_chart':
            // 1. Initialize an array for the last 6 months with 0 revenue
            $months = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = new DateTime("first day of -$i months");
                $month_key = $date->format('Y-m');
                $months[$month_key] = 0; // '2025-06' => 0
            }

            // 2. Fetch actual revenue data from the DB
            $sql = "SELECT 
                        DATE_FORMAT(appointment_date, '%Y-%m') AS month, 
                        SUM(amount) AS monthly_revenue 
                    FROM orders 
                    WHERE 
                        status = 'completed' AND 
                        appointment_date >= ?
                    GROUP BY month 
                    ORDER BY month ASC";
            
            $six_months_ago = (new DateTime("first day of -5 months"))->format('Y-m-d');
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$six_months_ago]);
            $db_revenue = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // '2025-06' => 1200.50

            // 3. Merge db data into our 6-month array
            $months = array_merge($months, $db_revenue);

            // 4. Reformat for Chart.js
            $revenue_data = [];
            foreach ($months as $month => $revenue) {
                $revenue_data[] = ['month' => $month, 'monthly_revenue' => (float)$revenue];
            }

            json_response($revenue_data);
            break;

        /**
         * Fetches counts for each order status (for doughnut chart)
         */
        case 'order_status_chart':
            $sql = "SELECT status, COUNT(*) as status_count 
                    FROM orders 
                    GROUP BY status";
            $status_data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            json_response($status_data);
            break;

        /**
         * Fetches the 4 most recent completed transactions
         */
        case 'recent_transactions':
            $sql = "SELECT o.id, u.fullname as client, o.amount 
                    FROM orders o
                    LEFT JOIN users u ON o.user_id = u.id
                    WHERE o.status = 'completed'
                    ORDER BY o.created_at DESC
                    LIMIT 4";
            $transactions = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            json_response($transactions);
            break;

        /**
         * Fetches counts for the notification dropdown
         */
        case 'notifications':
            $pending_orders = (int)$pdo->query("
                SELECT COUNT(*) FROM orders WHERE status = 'pending'
            ")->fetchColumn();
            
            // Using 10 as the 'low stock' threshold
            $low_stock_items = (int)$pdo->query("
                SELECT COUNT(*) FROM tyres WHERE stock < 10
            ")->fetchColumn();

            $notifications = [
                'pending_orders' => $pending_orders,
                'low_stock_items' => $low_stock_items,
                'total' => $pending_orders + $low_stock_items
            ];
            
            json_response($notifications);
            break;

        default:
            json_error('Unknown action', 404);
            break;
    }

} catch (\PDOException $e) {
    // Catch any database errors
    json_error('Database error: ' . $e->getMessage(), 500);
} catch (\Exception $e) {
    // Catch any other general errors
    json_error('An unexpected error occurred: ' . $e->getMessage(), 500);
}
?>