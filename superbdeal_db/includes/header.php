<?php
session_start();

/**
 * header.php
 * - Now located in /includes/ folder.
 * - Handles AJAX logout requests (POST action=logout) and returns JSON.
 * - Shows an error banner when ?error=... is present in the URL (sanitized).
 *
 * Notes:
 * - This file is intentionally minimal: it displays an optional error banner and a simple login form.
 * - Adapt action targets (e.g., "login.php") to match your actual authentication endpoint.
 */

/* --- AJAX logout handler --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['action'] ?? '') === 'logout' || ($_GET['action'] ?? '') === 'logout')) {
    // Destroy the session and return a JSON success response for the frontend logout flow.
    session_unset();
    session_destroy();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true]);
    exit;
}

/* --- Read optional error message from query param --- */
$error = '';
if (!empty($_GET['error'])) {
    // urldecode and sanitize for safe output
    $error = htmlspecialchars(urldecode((string)$_GET['error']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login | Dragonfly Systems</title>

    <link rel="stylesheet" href="/assets/css/global.css">
    <style>
        /* Minimal inline styles so the error is visible even if CSS is missing */
        body { font-family: Arial, Helvetica, sans-serif; background:#0a192f; color:#c9d1d9; margin:0; padding:2rem; }
        .container { max-width:420px; margin:2rem auto; background:#0f2436; padding:1.5rem; border-radius:8px; border:1px solid rgba(0,229,255,0.12); }
        .brand { font-weight:700; color:#00e5ff; margin-bottom:1rem; font-size:1.25rem; }
        .alert { padding:0.75rem 1rem; background:#ff6666; color:#111827; border-radius:6px; margin-bottom:1rem; }
        .form-row { margin-bottom:0.75rem; }
        label { display:block; margin-bottom:0.25rem; color:var(--text-secondary,#9aa6b6); font-size:0.9rem; }
        input[type="text"], input[type="password"] { width:100%; padding:0.5rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:#0a1b2b; color:inherit; }
        button.primary { background:#00e5ff; color:#041226; padding:0.6rem 1rem; border-radius:999px; border:0; cursor:pointer; font-weight:700; width:100%; }
        .note { margin-top:0.75rem; font-size:0.85rem; color:var(--text-secondary,#9aa6b6); text-align:center; }
    </style>
</head>
<body>
    <div class="container" role="main">
        <div class="brand">Dragonfly Systems — Staff Portal</div>

        <?php if ($error): ?>
            <div class="alert" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="../login_handler.php" autocomplete="off" novalidate>
            <div class="form-row">
                <label for="username">Email or Username</label>
                <input id="username" name="username" type="text" required />
            </div>
            <div class="form-row">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required />
            </div>
            <div class="form-row">
                <button type="submit" class="primary">Sign In</button>
            </div>
        </form>

        <div class="note">
            If you were redirected here by an authentication check, sign in to continue.
        </div>
    </div>

    <script>
    // If other pages post to header.php?action=logout expecting JSON, this client-side helper is useful for debugging.
    async function debugLogout() {
        try {
            const res = await fetch(window.location.pathname, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'action=logout'
            });
            const data = await res.json();
            console.log('logout response:', data);
        } catch (e) {
            console.error('logout failed', e);
        }
    }
    </script></body>
</html>