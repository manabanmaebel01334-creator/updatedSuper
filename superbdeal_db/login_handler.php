<?php
session_start();
// Include the database configuration
require_once __DIR__ . '/config.php';

// --- Define redirect paths ---
$login_page = '/includes/header.php';
$dashboard_page = '/index.php'; // This is your Staff Dashboard

// 1. Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Not a POST request, send back to login
    header('Location: ' . $login_page . '?error=' . urlencode('Invalid request.'));
    exit;
}

// 2. Get form data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    // Missing credentials, send back to login
    header('Location: ' . $login_page . '?error=' . urlencode('Please enter username and password.'));
    exit;
}

// 3. Find the user in the database
//
// !!! IMPORTANT !!!
// This is an example. You must change `users`, `email`, `username`,
// `password_hash`, `user_id`, `fullname`, and `avatar_url`
// to match YOUR database table and column names.
//
try {
    // Check for a 'staff' user matching the email or username
    $sql = "SELECT * FROM users 
            WHERE (username = :username OR email = :username) 
            AND role = 'staff'";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // 4. Verify user and password
    // This assumes your password is hashed using password_hash()
    if ($user && password_verify($password, $user['password_hash'])) { // <-- CHECK YOUR COLUMN NAME
        // Password is correct!
        
        // 5. Store user data in session (but NOT the password)
        session_regenerate_id(true); // Security: Prevent session fixation
        
        $_SESSION['user'] = [
            'id' => $user['user_id'],       // <-- CHECK YOUR COLUMN NAME
            'fullname' => $user['fullname'],  // <-- CHECK YOUR COLUMN NAME
            'role' => $user['role'],
            'avatar' => $user['avatar_url'] ?? null // <-- CHECK YOUR COLUMN NAME
        ];

        // 6. Redirect to the staff dashboard
        header('Location: ' . $dashboard_page);
        exit;

    } else {
        // Invalid credentials
        header('Location: ' . $login_page . '?error=' . urlencode('Invalid username or password.'));
        exit;
    }

} catch (PDOException $e) {
    // Database error
    error_log('Login failed: ' . $e->getMessage());
    header('Location: ' . $login_page . '?error=' . urlencode('A database error occurred.'));
    exit;
}
?>