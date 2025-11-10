<?php
// backend/manager-backend/reports_backend.php
// Handles data requests for the charts and tables on the reports page (reports.php)

header('Content-Type: application/json');
ini_set('display_errors', 0); // Suppress errors in production
error_reporting(0); // Suppress errors in production

// Adjust path as needed to reach config.php from this file's location
require_once __DIR__ . '/../../config.php'; 

$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    $action = $_GET['action'] ?? 'get_charts';

    if ($action == 'get_charts') {
        // --- 1. Get Monthly Sales Chart Data ---
        $stmt_sales = $pdo->query("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') AS month,
                SUM(amount) AS monthly_sales
            FROM orders
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY month
            ORDER BY month ASC
        ");
        $sales_data = $stmt_sales->fetchAll(PDO::FETCH_ASSOC);

        // --- 2. Staff Productivity Chart Data Removed ---
        // This was removed because the 'orders' table does not have
        // a 'staff_id' column to link orders to staff members.

        $response = [
            'status' => 'success',
            'data' => [
                'sales_chart' => $sales_data
                // 'staff_chart' data removed
            ]
        ];
    }
    // Add 'get_archive' action for the reports table...

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>