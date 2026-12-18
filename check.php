
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "<h2>1. PHP Working</h2>";

try {
    require_once 'db.php';
    echo "<h2>2. Database Connected</h2>";
} catch (Throwable $e) {
    die("<h3>DATABASE ERROR: " . htmlspecialchars($e->getMessage()) . "</h3>");
}

try {
    require_once 'auth.php';
    echo "<h2>3. Auth File Connected</h2>";
} catch (Throwable $e) {
    die("<h3>AUTH ERROR: " . htmlspecialchars($e->getMessage()) . "</h3>");
}

echo "<h2>4. Session Started</h2>";

echo "<p>User ID: " .
    htmlspecialchars((string)($_SESSION['user_id'] ?? 'Not Logged In')) .
    "</p>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM appointments");
    $count = $stmt->fetchColumn();

    echo "<h2>5. Appointments Table Working</h2>";
    echo "<p>Total Records: " . (int)$count . "</p>";

} catch (Throwable $e) {
    die("<h3>APPOINTMENT ERROR: " .
        htmlspecialchars($e->getMessage()) . "</h3>");
}

echo "<h2>TEST COMPLETED</h2>";
?>
