<?php

// =====================================
// HEALTHCARE PLUS - DATABASE CONNECTION
// =====================================


// =====================================
// ERROR REPORTING
// =====================================

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');


// =====================================
// DATABASE CONFIGURATION
// =====================================

$host = "localhost";
$dbname = "healthcare_plus";
$username = "root";
$password = "";


// =====================================
// DATABASE CONNECTION
// =====================================

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );


    // =====================================
    // CONNECTION STATUS
    // =====================================

    // Database connected successfully.
    // PDO connection variable: $pdo


} catch (PDOException $e) {

    // Store actual error in error log
    error_log("Database Connection Error: " . $e->getMessage());

    // Display connection error
    die(
        "<div style='
            font-family: Arial;
            text-align: center;
            margin: 50px auto;
            padding: 25px;
            max-width: 500px;
            background: #EFF7FA;
            border: 1px solid #087F83;
            border-radius: 10px;
        '>

            <h2 style='color: #087F83;'>
                Healthcare Plus
            </h2>

            <h3 style='color: red;'>
                Database Connection Failed!
            </h3>

            <p>
                Please check XAMPP MySQL
                and database name.
            </p>

        </div>"
    );

}


// =====================================
// END DATABASE CONNECTION
// =====================================

// Do not add echo or print here.
// This file is included in other PHP pages.

?>