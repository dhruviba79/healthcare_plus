
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Logged-in users can access features
if (isset($_SESSION['user_id'])) {
    return;
}

// Start visitor timer if not started
if (!isset($_SESSION['visit_started_at'])) {
    $_SESSION['visit_started_at'] = time();
}

// Calculate visitor time
$elapsed = time() - $_SESSION['visit_started_at'];

$remaining = 300 - $elapsed;

// 5 minutes completed
if ($remaining <= 0) {

    $_SESSION['login_message'] =
        "Your 5-minute visitor access has expired. Please login to continue.";

    header("Location: login.php");
    exit;
}
