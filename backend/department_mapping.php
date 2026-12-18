
<?php

// ==========================================
// HEALTHCARE PLUS - PYTHON AI CONNECTION
// ==========================================

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}

// Get health concern
$healthConcern = trim($_POST["health_concern"] ?? "");

// Validate input
if (strlen($healthConcern) < 5 || strlen($healthConcern) > 1000) {

    echo json_encode([
        "success" => false,
        "department" => null,
        "urgent" => false,
        "message" => "Please enter a valid health concern."
    ]);

    exit;
}

// Python file path
$pythonFile = realpath(
    __DIR__ . "/../python_ai/department_mapping.py"
);

// Check file
if (!$pythonFile || !file_exists($pythonFile)) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Python recommendation file not found."
    ]);

    exit;
}

// Python executable
$python = "python";

// Execute Python safely
$command = escapeshellarg($python) . " "
         . escapeshellarg($pythonFile)
         . " 2>&1";

$descriptors = [
    0 => ["pipe", "r"],
    1 => ["pipe", "w"],
    2 => ["pipe", "w"]
];

$process = proc_open($command, $descriptors, $pipes);

if (!is_resource($process)) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to start Python."
    ]);

    exit;
}

// Send concern to Python
fwrite($pipes[0], $healthConcern);
fclose($pipes[0]);

$output = stream_get_contents($pipes[1]);
fclose($pipes[1]);

$errorOutput = stream_get_contents($pipes[2]);
fclose($pipes[2]);

$returnCode = proc_close($process);

// Decode Python JSON
$result = json_decode(trim($output), true);

if ($returnCode !== 0 || !is_array($result)) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Python processing failed.",
        "details" => $errorOutput ?: $output
    ]);

    exit;
}

// Return result to JavaScript
echo json_encode($result);

?>
