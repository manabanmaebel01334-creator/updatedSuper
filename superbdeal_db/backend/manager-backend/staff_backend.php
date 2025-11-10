<?php
// backend/manager-backend/staff_backend.php
// Handles data requests for the staff management page (staff.php)

header('Content-Type: application/json');
ini_set('display_errors', 1); // This is crucial for debugging
error_reporting(E_ALL); // Also good for debugging

require_once __DIR__ . '/../../config.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    $action = $_REQUEST['action'] ?? 'get_list';

    if ($action == 'get_list') {
        // Fetch all staff and managers for the roster table and stat card
        $stmt = $pdo->prepare("SELECT id, fullname, username, email, role, created_at FROM users WHERE role='staff' OR role='manager'");
        $stmt->execute();
        $staff_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $response = [
            'status' => 'success',
            'data' => $staff_list
        ];

    } elseif ($action == 'add_staff' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = $_POST['name'] ?? null;
        $role = $_POST['role'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        if (empty($fullname) || empty($role) || empty($email) || empty($password)) {
            $response['message'] = 'All fields are required.';
        } else {
            // Check for duplicate email
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$email]);
            if ($checkStmt->fetch()) {
                $response['message'] = 'An account with this email address already exists.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $username = $email; // Use email as username
                $stmt = $pdo->prepare("INSERT INTO users (fullname, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$fullname, $username, $email, $hashed_password, $role]);
                $response = [
                    'status' => 'success',
                    'message' => 'Staff member added successfully.'
                ];
                // NOTE: We are not adding to audit_trail here as we don't know
                // which manager performed the action (no session data).
            }
        }
    } elseif ($action == 'edit_staff' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        $fullname = $_POST['name'] ?? null;
        $role = $_POST['role'] ?? null;
        $email = $_POST['email'] ?? null;
        if (empty($id) || empty($fullname) || empty($role) || empty($email)) {
            $response['message'] = 'All fields are required.';
        } else {
            // Check if email is being changed to one that already exists
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $checkStmt->execute([$email, $id]);
            if ($checkStmt->fetch()) {
                $response['message'] = 'Another account is already using this email address.';
            } else {
                $username = $email; // Keep username synced with email
                if (!empty($_POST['password'])) {
                    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET fullname=?, email=?, username=?, password=?, role=? WHERE id=?");
                    $stmt->execute([$fullname, $email, $username, $hashed_password, $role, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET fullname=?, email=?, username=?, role=? WHERE id=?");
                    $stmt->execute([$fullname, $email, $username, $role, $id]);
                }
                $response = [
                    'status' => 'success',
                    'message' => 'Staff member updated successfully.'
                ];
            }
        }
    } elseif ($action == 'delete_staff' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        if (empty($id)) {
            $response['message'] = 'Invalid staff member ID.';
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id=? AND (role='staff' OR role='manager')");
            $stmt->execute([$id]);
            if ($stmt->rowCount() > 0) {
                $response = [
                    'status' => 'success',
                    'message' => 'Staff member deleted successfully.'
                ];
            } else {
                $response['message'] = 'Could not delete staff member (or staff not found).';
            }
        }
    } elseif ($action == 'get_dashboard_stats') {
        // --- Dynamic stat cards using only current schema ---
        // Only total_employees is supported by the DB.
        $total = $pdo->query("SELECT COUNT(*) FROM users WHERE role='staff' OR role='manager'")->fetchColumn();

        $response = [
            'status' => 'success',
            'data' => [
                'total_employees' => (int)$total
            ]
        ];
    
    /* --- NEW ACTION --- */
    } elseif ($action == 'get_audit_trail') {
        // Fetches the most recent audit log entries, joining with the users table
        // to get the name of the user who performed the action.
        $stmt = $pdo->prepare("
            SELECT a.action, a.timestamp, u.fullname, u.role
            FROM audit_trail a
            JOIN users u ON a.user_id = u.id
            ORDER BY a.timestamp DESC
            LIMIT 15
        ");
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response = ['status' => 'success', 'data' => $logs];
    }
    /* --- END NEW ACTION --- */

} catch (PDOException $e) {
    // Handle database errors
    $response['message'] = "Database Error: " . $e->getMessage();
    // In production, you should log this error instead of sending it to the client
} catch (Exception $e) {
    // Handle other potential errors
    $response['message'] = "General Error: " . $e->getMessage();
}

echo json_encode($response);
?>