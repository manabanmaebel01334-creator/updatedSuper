<?php
// Start the session so we can destroy it
session_start();

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// --- Redirect to index.php, not login.php ---
// (Your original file was already correct)
header('Location: index.php');
exit;
?>