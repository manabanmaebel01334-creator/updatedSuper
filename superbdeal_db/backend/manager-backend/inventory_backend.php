<?php
// backend/manager-backend/inventory_backend.php
// Handles data requests for the inventory management page (inventory.php)

header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/../../config.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    $action = $_REQUEST['action'] ?? 'get_tyres'; // Use $_REQUEST to handle GET or POST

    if ($action == 'get_tyres') {
        // --- 1. Get Tyre Inventory ---
        $stmt = $pdo->query("
            SELECT 
                id, 
                brand, 
                title, 
                size, 
                stock, 
                prices, 
                category 
            FROM tyres
            ORDER BY brand, title
        ");
        $tyres = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Decode JSON prices for easier frontend use
        foreach ($tyres as &$tyre) {
            $tyre['prices'] = json_decode($tyre['prices'], true);
            // Add a simple 'unit_price' field, e.g., passenger price
            $tyre['unit_price'] = $tyre['prices']['passenger'] ?? 'N/A';
        }

        $response = [
            'status' => 'success',
            'data' => $tyres
        ];

    } elseif ($action == 'add_stock' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        // --- 2. Add Stock to Inventory ---
        $tyre_id = $_POST['tyre_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;
        // purchase_price is not in the 'tyres' table, but you might want to log it elsewhere

        if (empty($tyre_id) || empty($quantity) || !is_numeric($quantity) || $quantity <= 0) {
            $response['message'] = 'Invalid Tyre ID or quantity.';
        } else {
            // Update stock by adding to the current amount
            $stmt = $pdo->prepare("UPDATE tyres SET stock = stock + ? WHERE id = ?");
            $stmt->execute([$quantity, $tyre_id]);

            $response = [
                'status' => 'success',
                'message' => "Stock updated successfully for Tyre ID {$tyre_id}."
            ];
        }
    }
    // Add 'get_services', 'add_tyre', 'edit_tyre' actions here...

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>