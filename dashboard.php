
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==========================================
// 1. SESSION AND DATABASE
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// ==========================================
// 2. LOGIN PROTECTION
// ==========================================

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Patient';
$userEmail = $_SESSION['user_email'] ?? '';

// ==========================================
// 3. SECURITY FUNCTION
// ==========================================

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// ==========================================
// 4. INITIAL VARIABLES
// ==========================================

$appointments = [];

$total = 0;
$pending = 0;
$approved = 0;
$rejected = 0;

$dbError = '';
$successMessage = '';

$predictionDate = '';
$predictionDepartment = '';
$predictionResult = null;
$predictionError = '';

$allowedDepartments = [
    'General Medicine',
    'Cardiology',
    'Dentistry',
    'Emergency',
    'Laboratory',
    'Pharmacy'
];

// ==========================================
// 5. SUCCESS MESSAGE
// ==========================================

if (isset($_SESSION['appointment_success'])) {
    $successMessage = $_SESSION['appointment_success'];
    unset($_SESSION['appointment_success']);
}

// ==========================================
// 6. CSRF TOKEN
// ==========================================

if (empty($_SESSION['prediction_token'])) {
    $_SESSION['prediction_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// 7. AI APPOINTMENT DEMAND PREDICTION
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'predict_demand'
) {

    $predictionDate = trim($_POST['prediction_date'] ?? '');

    $predictionDepartment = trim(
        $_POST['prediction_department'] ?? ''
    );

    $token = $_POST['prediction_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['prediction_token'], $token)
    ) {

        $predictionError = 'Invalid request. Please refresh the page.';

    } elseif (
        !in_array($predictionDepartment, $allowedDepartments, true)
    ) {

        $predictionError = 'Please select a valid department.';

    } else {

        $dateObject = DateTime::createFromFormat(
            '!Y-m-d',
            $predictionDate
        );

        $dateErrors = DateTime::getLastErrors();

        $validDate = $dateObject &&
            $dateObject->format('Y-m-d') === $predictionDate &&
            (
                $dateErrors === false ||
                (
                    $dateErrors['warning_count'] === 0 &&
                    $dateErrors['error_count'] === 0
                )
            );

        if (!$validDate) {

            $predictionError = 'Please select a valid date.';

        } elseif ($dateObject < new DateTime('today')) {

            $predictionError = 'Please select today or a future date.';

        } elseif (!function_exists('curl_init')) {

            $predictionError = 'PHP cURL extension is not enabled.';

        } else {

            $payload = json_encode([
                'date' => $predictionDate,
                'department' => $predictionDepartment
            ]);

            $ch = curl_init(
                'http://127.0.0.1:5000/api/predict-demand'
            );

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ],
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 20
            ]);

            $response = curl_exec($ch);

            $httpCode = curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

            $curlError = curl_error($ch);

            curl_close($ch);

            if ($response === false) {

                error_log('AI API Error: ' . $curlError);

                $predictionError =
                    'Unable to connect to AI server. Please start Flask.';

            } else {

                $result = json_decode($response, true);

                if (
                    $httpCode === 200 &&
                    is_array($result) &&
                    ($result['success'] ?? false) === true &&
                    isset($result['predicted_appointments']) &&
                    is_numeric($result['predicted_appointments'])
                ) {

                    $predictionResult = max(
                        0,
                        (int)$result['predicted_appointments']
                    );

                } else {

                    $predictionError = is_array($result)
                        ? ($result['message'] ?? 'AI prediction failed.')
                        : 'Invalid response from AI server.';
                }
            }
        }
    }
}

// ==========================================
// 8. FETCH USER APPOINTMENTS
// ==========================================

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM appointments
        WHERE user_id = ?
        ORDER BY appointment_date DESC,
                 appointment_time DESC
    ");

    $stmt->execute([$user_id]);

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = count($appointments);

    foreach ($appointments as $appointment) {

        $status = strtolower(
            trim($appointment['status'] ?? 'pending')
        );

        if ($status === 'pending') {
            $pending++;
        } elseif ($status === 'approved') {
            $approved++;
        } elseif ($status === 'rejected') {
            $rejected++;
        }
    }

} catch (PDOException $ex) {

    error_log('Dashboard Database Error: ' . $ex->getMessage());

    $dbError = 'Unable to load appointments. Please check your database.';
}

// ==========================================
// 9. PROFILE INITIAL
// ==========================================

$initial = strtoupper(substr($userName, 0, 1));

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | Healthcare Plus</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ==========================================
   GENERAL
========================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #EFF7FA;
    color: #263B40;
}

/* ==========================================
   SIDEBAR
========================================== */

.sidebar {
    width: 250px;
    height: 100vh;
    background: #087F83;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 18px;
    color: white;
    overflow-y: auto;
    z-index: 10;
}

.logo {
    text-align: center;
    padding: 10px 0 30px;
    border-bottom: 1px solid rgba(255,255,255,0.25);
}

.logo i {
    font-size: 35px;
    margin-bottom: 10px;
}

.logo h2 {
    font-size: 21px;
}

.logo p {
    font-size: 12px;
    margin-top: 5px;
    color: #DDF3F1;
}

.menu-title {
    font-size: 12px;
    margin: 28px 10px 12px;
    color: #DDF3F1;
    letter-spacing: 1px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 14px;
    margin: 7px 0;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    transition: 0.3s;
    font-size: 14px;
}

.sidebar a i {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #DDF3F1;
    color: #087F83;
}

.sidebar .logout {
    margin-top: 35px;
    background: rgba(255,255,255,0.12);
}

/* ==========================================
   MAIN CONTENT
========================================== */

.main {
    margin-left: 250px;
    padding: 28px 35px;
}

/* ==========================================
   TOPBAR
========================================== */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    gap: 15px;
}

.topbar h2 {
    color: #06696D;
    font-size: 25px;
}

.topbar p {
    color: #71858A;
    font-size: 13px;
    margin-top: 5px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
    background: white;
    padding: 9px 16px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.profile-icon {
    width: 42px;
    height: 42px;
    background: #DDF3F1;
    color: #087F83;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    font-weight: bold;
    font-size: 18px;
}

.profile h4 {
    font-size: 14px;
}

.profile span {
    color: #829397;
    font-size: 12px;
}

/* ==========================================
   MESSAGES
========================================== */

.success-message {
    background: #DFF6E9;
    color: #218A52;
    padding: 15px 18px;
    border-radius: 9px;
    margin-bottom: 22px;
    border: 1px solid #B9E8CA;
    font-size: 14px;
}

.error-message {
    background: #FFE5E5;
    color: #B83232;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
}

/* ==========================================
   WELCOME BANNER
========================================== */

.welcome {
    background: linear-gradient(120deg, #087F83, #20AAA5);
    color: white;
    padding: 30px;
    border-radius: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    box-shadow: 0 7px 20px rgba(8,127,131,0.15);
}

.welcome h1 {
    font-size: 25px;
    margin-bottom: 10px;
}

.welcome p {
    color: #E5FFFF;
    font-size: 14px;
    line-height: 1.6;
}

.welcome-icon {
    font-size: 65px;
    opacity: 0.8;
    margin-right: 20px;
}

/* ==========================================
   SECTION TITLE
========================================== */

.section-title {
    color: #06696D;
    font-size: 19px;
    margin-bottom: 17px;
}

/* ==========================================
   APPOINTMENT STATISTICS
========================================== */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 13px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    border: 1px solid #E1EEEE;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.blue {
    background: #E1F1FF;
    color: #2786C8;
}

.orange {
    background: #FFF0DB;
    color: #E89A2D;
}

.green {
    background: #DFF6E9;
    color: #269C60;
}

.red {
    background: #FFE5E5;
    color: #D95353;
}

.stat-card h3 {
    font-size: 28px;
    margin-top: 17px;
    color: #263B40;
}

.stat-card p {
    color: #829397;
    font-size: 13px;
    margin-top: 5px;
}

/* ==========================================
   QUICK ACCESS
========================================== */

.services {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 30px;
}

.service-card {
    background: white;
    border: 1px solid #E1EEEE;
    border-radius: 13px;
    padding: 22px;
    text-decoration: none;
    color: #263B40;
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 18px rgba(8,127,131,0.10);
}

.service-card i {
    color: #087F83;
    background: #DDF3F1;
    width: 45px;
    height: 45px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    font-size: 20px;
    margin-bottom: 14px;
}

.service-card h3 {
    font-size: 16px;
    margin-bottom: 7px;
}

.service-card p {
    color: #829397;
    font-size: 12px;
    line-height: 1.5;
}

/* ==========================================
   AI PREDICTION
========================================== */

.ai-prediction {
    background: white;
    padding: 25px;
    border-radius: 14px;
    border: 1px solid #E1EEEE;
    margin-bottom: 30px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
}

.ai-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}

.ai-heading-icon {
    width: 45px;
    height: 45px;
    background: #DDF3F1;
    color: #087F83;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    font-size: 20px;
}

.ai-prediction h2 {
    color: #06696D;
    font-size: 19px;
}

.ai-description {
    color: #829397;
    font-size: 13px;
    margin-bottom: 22px;
    line-height: 1.6;
}

.ai-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}

.ai-field label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
    color: #53676B;
}

.ai-field input,
.ai-field select {
    width: 100%;
    padding: 12px;
    border: 1px solid #D8E5E5;
    border-radius: 8px;
    outline: none;
    background: #FAFCFC;
    color: #263B40;
    font-size: 14px;
}

.ai-field input:focus,
.ai-field select:focus {
    border-color: #087F83;
}

.ai-button {
    background: #087F83;
    color: white;
    border: none;
    padding: 13px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 13px;
    transition: 0.3s;
    white-space: nowrap;
}

.ai-button:hover {
    background: #056467;
}

.ai-result {
    margin-top: 22px;
    padding: 20px;
    background: #DFF6E9;
    border: 1px solid #B9E8CA;
    border-radius: 10px;
    color: #218A52;
}

.ai-result strong {
    font-size: 32px;
    display: block;
    margin: 9px 0;
}

.ai-result p {
    font-size: 13px;
    line-height: 1.8;
    margin-top: 10px;
}

.ai-error {
    margin-top: 18px;
    background: #FFE5E5;
    color: #B83232;
    padding: 13px;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.5;
}

.ai-note {
    color: #829397;
    font-size: 12px;
    margin-top: 18px;
    line-height: 1.6;
}

/* ==========================================
   RECENT APPOINTMENTS
========================================== */

.table-box {
    background: white;
    border-radius: 14px;
    padding: 22px;
    border: 1px solid #E1EEEE;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    overflow-x: auto;
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    gap: 10px;
}

.table-heading h2 {
    font-size: 19px;
    color: #06696D;
}

.view-all {
    color: #087F83;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1450px;
}

th {
    background: #EFF7FA;
    color: #06696D;
    padding: 14px 12px;
    text-align: left;
    font-size: 13px;
    white-space: nowrap;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #EDF2F3;
    font-size: 13px;
    color: #53676B;
    vertical-align: top;
    max-width: 220px;
    overflow-wrap: anywhere;
}

tr:last-child td {
    border-bottom: none;
}

/* ==========================================
   STATUS
========================================== */

.status {
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    display: inline-block;
}

.pending {
    background: #FFF0D9;
    color: #C78319;
}

.approved {
    background: #DFF6E9;
    color: #218A52;
}

.rejected {
    background: #FFE5E5;
    color: #D34A4A;
}

/* ==========================================
   NO APPOINTMENTS
========================================== */

.no-data {
    text-align: center;
    padding: 35px 15px;
    color: #829397;
}

.no-data i {
    font-size: 35px;
    color: #A5CFCB;
    margin-bottom: 12px;
}

.no-data h3 {
    margin-bottom: 8px;
}

.book-btn {
    display: inline-block;
    margin-top: 15px;
    background: #087F83;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 7px;
    font-size: 13px;
}

.book-btn:hover {
    background: #056467;
}

/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 1100px) {

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .services {
        grid-template-columns: repeat(2, 1fr);
    }

    .ai-form {
        grid-template-columns: 1fr 1fr;
    }

    .ai-button {
        grid-column: 1 / -1;
    }
}

@media (max-width: 700px) {

    .sidebar {
        width: 75px;
        padding: 20px 10px;
    }

    .logo h2,
    .logo p,
    .menu-title,
    .sidebar a span {
        display: none;
    }

    .logo i {
        font-size: 27px;
    }

    .sidebar a {
        justify-content: center;
        padding: 14px 5px;
    }

    .sidebar a i {
        font-size: 18px;
    }

    .main {
        margin-left: 75px;
        padding: 20px 13px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .welcome {
        padding: 22px;
    }

    .welcome h1 {
        font-size: 20px;
    }

    .welcome-icon {
        font-size: 38px;
        margin-right: 0;
    }

    .stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }

    .services {
        grid-template-columns: 1fr;
    }

    .profile {
        padding: 7px 10px;
    }

    .ai-form {
        grid-template-columns: 1fr;
    }

    .ai-button {
        grid-column: auto;
        width: 100%;
    }

    .ai-prediction {
        padding: 18px;
    }

    .table-box {
        padding: 15px;
    }
}

</style>

</head>

<body>

<!-- ==========================================
     SIDEBAR
========================================== -->

<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-heart-pulse"></i>

        <h2>Healthcare Plus</h2>

        <p>Your Health, Our Priority</p>

    </div>

    <p class="menu-title">MAIN MENU</p>

    <a href="dashboard.php" class="active">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="services.php">
        <i class="fa-solid fa-stethoscope"></i>
        <span>Services</span>
    </a>

    <a href="doctors.php">
        <i class="fa-solid fa-user-doctor"></i>
        <span>Doctors</span>
    </a>

    <a href="appointment.php">
        <i class="fa-solid fa-calendar-check"></i>
        <span>Appointments</span>
    </a>

    <a href="patients.php">
        <i class="fa-solid fa-hospital-user"></i>
        <span>Patients</span>
    </a>

    <a href="contact.php">
        <i class="fa-solid fa-envelope"></i>
        <span>Contact</span>
    </a>

    <a href="logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>

</div>

<!-- ==========================================
     MAIN CONTENT
========================================== -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>
            <h2>Dashboard</h2>
            <p>Welcome to your Healthcare Plus account</p>
        </div>

        <div class="profile">

            <div class="profile-icon">
                <?php echo e($initial); ?>
            </div>

            <div>
                <h4><?php echo e($userName); ?></h4>
                <span>Patient Account</span>
            </div>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->

    <?php if ($successMessage !== ''): ?>

        <div class="success-message">
            <i class="fa-solid fa-circle-check"></i>
            <?php echo e($successMessage); ?>
        </div>

    <?php endif; ?>

    <!-- DATABASE ERROR -->

    <?php if ($dbError !== ''): ?>

        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?php echo e($dbError); ?>
        </div>

    <?php endif; ?>

    <!-- WELCOME BANNER -->

    <div class="welcome">

        <div>
            <h1>Hello, <?php echo e($userName); ?>!</h1>

            <p>
                Welcome back to Healthcare Plus.<br>
                Manage your appointments and take care of your health.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

    </div>

    <!-- APPOINTMENT OVERVIEW -->

    <h2 class="section-title">Appointment Overview</h2>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h3><?php echo $total; ?></h3>
                    <p>Total Appointments</p>
                </div>

                <div class="stat-icon blue">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h3><?php echo $pending; ?></h3>
                    <p>Pending Appointments</p>
                </div>

                <div class="stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h3><?php echo $approved; ?></h3>
                    <p>Approved Appointments</p>
                </div>

                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h3><?php echo $rejected; ?></h3>
                    <p>Rejected Appointments</p>
                </div>

                <div class="stat-icon red">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
            </div>
        </div>

    </div>

<!-- QUICK ACCESS -->

<h2 class="section-title">Quick Access</h2>

<div class="services">

    <!-- BOOK APPOINTMENT -->
    <a href="appointment.php" class="service-card">

        <i class="fa-solid fa-calendar-plus"></i>

        <h3>Book Appointment</h3>

        <p>Schedule your appointment with a doctor.</p>

    </a>

    <!-- OUR SERVICES -->
    <a href="services.php" class="service-card">

        <i class="fa-solid fa-stethoscope"></i>

        <h3>Our Services</h3>

        <p>Explore the healthcare services we provide.</p>

    </a>

    <!-- CONTACT US -->
    <a href="contact.php" class="service-card">

        <i class="fa-solid fa-headset"></i>

        <h3>Contact Us</h3>

        <p>Contact our team for help and support.</p>

    </a>

    <!-- SMART DOCTOR AI -->
    <a href="smart-doctor.php" class="service-card">

        <i class="fa-solid fa-user-doctor"></i>

        <h3>Smart Doctor AI</h3>

        <p>
            Get AI-based department and doctor recommendations
            based on your health concern.
        </p>

    </a>

</div>

    <!-- AI APPOINTMENT DEMAND PREDICTION -->

    <div class="ai-prediction">

        <div class="ai-heading">

            <div class="ai-heading-icon">
                <i class="fa-solid fa-brain"></i>
            </div>

            <h2>AI Appointment Demand Prediction</h2>

        </div>

        <p class="ai-description">
            Use Artificial Intelligence to estimate appointment demand
            for your selected department and date.
        </p>

        <form method="POST" action="dashboard.php" class="ai-form">

            <input type="hidden" name="action" value="predict_demand">

            <input
                type="hidden"
                name="prediction_token"
                value="<?php echo e($_SESSION['prediction_token']); ?>"
            >

            <div class="ai-field">

                <label for="prediction_date">
                    <i class="fa-solid fa-calendar"></i>
                    Select Date
                </label>

                <input
                    type="date"
                    id="prediction_date"
                    name="prediction_date"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo e($predictionDate); ?>"
                    required
                >

            </div>

            <div class="ai-field">

                <label for="prediction_department">
                    <i class="fa-solid fa-hospital"></i>
                    Select Department
                </label>

                <select
                    id="prediction_department"
                    name="prediction_department"
                    required
                >

                    <option value="">Choose Department</option>

                    <?php foreach ($allowedDepartments as $department): ?>

                        <option
                            value="<?php echo e($department); ?>"
                            <?php echo (
                                $predictionDepartment === $department
                            ) ? 'selected' : ''; ?>
                        >
                            <?php echo e($department); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="ai-button">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                Predict Demand

            </button>

        </form>

        <!-- PREDICTION RESULT -->

        <?php if ($predictionResult !== null): ?>

            <div class="ai-result">

                <i class="fa-solid fa-circle-check"></i>

                Prediction Completed Successfully

                <strong>
                    <?php echo e($predictionResult); ?>
                </strong>

                Estimated Appointments

                <p>
                    Department:
                    <?php echo e($predictionDepartment); ?>

                    <br>

                    Date:
                    <?php echo e($predictionDate); ?>
                </p>

            </div>

        <?php endif; ?>

        <!-- PREDICTION ERROR -->

        <?php if ($predictionError !== ''): ?>

            <div class="ai-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?php echo e($predictionError); ?>

            </div>

        <?php endif; ?>

        <p class="ai-note">

            <i class="fa-solid fa-circle-info"></i>

            This is an experimental estimate based on sample training
            data. It is not a confirmed appointment count.

        </p>

    </div>

    <!-- RECENT APPOINTMENTS -->

    <div class="table-box">

        <div class="table-heading">

            <h2>Recent Appointments</h2>

            <a href="appointment.php" class="view-all">
                Book Appointment
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

        <?php if (!empty($appointments)): ?>

            <table>

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Department</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Additional Message</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($appointments as $index => $appointment): ?>

                        <?php

                        $statusText = $appointment['status'] ?? 'Pending';

                        $statusClass = strtolower(trim($statusText));

                        if (!in_array(
                            $statusClass,
                            ['pending', 'approved', 'rejected'],
                            true
                        )) {
                            $statusClass = 'pending';
                            $statusText = 'Pending';
                        }

                        $date = 'N/A';

                        if (!empty($appointment['appointment_date'])) {

                            $timestamp = strtotime(
                                $appointment['appointment_date']
                            );

                            if ($timestamp !== false) {
                                $date = date('d-m-Y', $timestamp);
                            }
                        }

                        ?>

                        <tr>

                            <td>
                                <?php echo $index + 1; ?>
                            </td>

                            <td>
                                <?php echo e($appointment['full_name'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['email'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['phone'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['age'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['gender'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['address'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['department'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['doctor'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($date); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['appointment_time'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['reason'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo e($appointment['additional_message'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <span class="status <?php echo e($statusClass); ?>">
                                    <?php echo e(ucfirst($statusText)); ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="no-data">

                <i class="fa-solid fa-calendar-xmark"></i>

                <h3>No Appointments Found</h3>

                <p>You have not booked any appointments yet.</p>

                <a href="appointment.php" class="book-btn">

                    <i class="fa-solid fa-calendar-plus"></i>

                    Book Appointment

                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php
// ==========================================
// CHATBOT
// ==========================================

if (file_exists(__DIR__ . '/chatbot-widget.php')) {
    include_once __DIR__ . '/chatbot-widget.php';
}
?>

</body>
</html>
