
<?php

// =====================================
// SESSION CONFIGURATION
// =====================================

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// LOGIN AUTHENTICATION
// =====================================

function require_login()
{
    // Check whether user is logged in
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {

        // Redirect to login page
        header("Location: login.php");
        exit();

    }
}

// =====================================
// GET LOGGED-IN USER DETAILS
// =====================================

function get_logged_in_user()
{
    if (isset($_SESSION['user_id'])) {

        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? 'User'
        ];

    }

    return null;
}

// =====================================
// CHECK LOGIN STATUS
// =====================================

function is_logged_in()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

?>
