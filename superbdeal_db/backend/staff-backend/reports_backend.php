<?php
// Backend for reports.php
require_once __DIR__ . '/../../config.php';

// ---------- Helper: Parse Timeframe params ----------
function get_timeframe() {
    // Default to last 30 days if not specified
    $range = isset($_GET['range']) ? intval($_GET['range']) : 30;
    $start = $_GET['start'] ?? '';
    $end = $_GET['end'] ?? '';

    if ($start && $end) {
        // Custom Range
        return [
            'start' => date('Y-m-d', strtotime($start)),
            'end' => date('Y-m-d', strtotime($end))
        ];
    }
    // Predefined Range (7, 30, 90 days)
    $endDate = date('Y-m-d');
    $startDate = date('Y-m-d', strtotime("-{$range} days", strtotime($endDate)));
    return [
        'start' => $startDate,
        'end' => $endDate
    ];
}

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'metrics':
        // Key metrics, timeframe support
        $tf = get_timeframe();
        $start = $tf['start'];
        $end = $tf['end'];

        // Use prepared statements for all queries
        $stmt1 = $pdo->prepare("SELECT IFNULL(SUM(amount),0) FROM orders WHERE appointment_date BETWEEN :start AND :end");
        $stmt1->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $total_revenue = (float)$stmt1->fetchColumn();

        $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE appointment_date BETWEEN :start AND :end");
        $stmt2->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $total_bookings = (int)$stmt2->fetchColumn();

        $avg_booking_value = $total_bookings ? round($total_revenue / $total_bookings, 2) : 0;

        $stmt3 = $pdo->prepare("SELECT COUNT(*) FROM users WHERE created_at BETWEEN :start AND :end");
        $stmt3->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $new_clients = (int)$stmt3->fetchColumn();

        echo json_encode([
            "total_revenue" => $total_revenue,
            "total_bookings" => $total_bookings,
            "avg_booking_value" => $avg_booking_value,
            "new_clients" => $new_clients,
            "start" => $start,
            "end" => $end
        ]);
        break;

    case 'charts':
        // Chart data, timeframe support
        $tf = get_timeframe();
        $start = $tf['start'];
        $end = $tf['end'];

        // -- Bar chart: Monthly Revenue --
        // Group revenue by month (in range)
        $barSql = "SELECT DATE_FORMAT(appointment_date,'%b %Y') AS month, SUM(amount) AS revenue
                   FROM orders
                   WHERE appointment_date BETWEEN :start AND :end
                   GROUP BY DATE_FORMAT(appointment_date,'%Y-%m')
                   ORDER BY MIN(appointment_date)";
        $stmtBar = $pdo->prepare($barSql);
        $stmtBar->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $barData = $stmtBar->fetchAll(PDO::FETCH_ASSOC);

        // -- Line chart: New Clients by week/quarter --
        // Quarters if >60 days, else weekly
        $intervalDays = (strtotime($end) - strtotime($start)) / 86400;
        if ($intervalDays > 60) {
            // Quarter
            $lineSql = "SELECT QUARTER(appointment_date) AS quarter, YEAR(appointment_date) AS year, COUNT(DISTINCT user_id) AS new_clients
                        FROM orders
                        WHERE appointment_date BETWEEN :start AND :end
                        GROUP BY year, quarter
                        ORDER BY year, quarter";
        } else {
            // Week
            $lineSql = "SELECT WEEK(appointment_date) AS week, YEAR(appointment_date) AS year, COUNT(DISTINCT user_id) AS new_clients
                        FROM orders
                        WHERE appointment_date BETWEEN :start AND :end
                        GROUP BY year, week
                        ORDER BY year, week";
        }
        $stmtLine = $pdo->prepare($lineSql);
        $stmtLine->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $lineData = $stmtLine->fetchAll(PDO::FETCH_ASSOC);

        // -- Doughnut chart: Service popularity --
        $doughnutSql = "SELECT s.category AS service, COUNT(*) AS bookings
                        FROM services s
                        JOIN orders o ON o.item_id = s.id AND o.is_tyre = 0
                        WHERE o.appointment_date BETWEEN :start AND :end
                        GROUP BY service
                        ORDER BY bookings DESC";
        $stmtDoughnut = $pdo->prepare($doughnutSql);
        $stmtDoughnut->execute(['start' => "$start 00:00:00", 'end' => "$end 23:59:59"]);
        $doughnutData = $stmtDoughnut->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "bar" => $barData,
            "line" => $lineData,
            "doughnut" => $doughnutData,
            "start" => $start,
            "end" => $end
        ]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
        break;
}
?>