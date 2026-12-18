
<?php
// ======================================================
// HEALTHCARE PLUS - PATIENT APPOINTMENT BOOKING
// ======================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// ======================================================
// 1. LOGIN PROTECTION
// ======================================================

if (empty($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'appointment.php';
    $_SESSION['login_message'] = 'Please login to book an appointment.';

    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// ======================================================
// 2. HELPER
// ======================================================

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// ======================================================
// 3. DEPARTMENT-WISE DOCTORS
// ======================================================

$doctors = [
    "General Medicine" => [
        "Dr. Amit Patel",
        "Dr. Neha Shah"
    ],
    "Cardiology" => [
        "Dr. Rahul Mehta",
        "Dr. Priya Desai"
    ],
    "Dentistry" => [
        "Dr. Karan Shah",
        "Dr. Riya Patel"
    ],
    "Emergency" => [
        "Emergency Duty Doctor"
    ],
    "Laboratory" => [
        "Laboratory Specialist"
    ],
    "Pharmacy" => [
        "Pharmacist"
    ]
];

// ======================================================
// 4. TIME SLOTS
// ======================================================

$time_slots = [
    "09:00" => "09:00 AM",
    "10:00" => "10:00 AM",
    "11:00" => "11:00 AM",
    "12:00" => "12:00 PM",
    "13:00" => "01:00 PM",
    "14:00" => "02:00 PM",
    "15:00" => "03:00 PM",
    "16:00" => "04:00 PM"
];

// ======================================================
// 5. CSRF TOKEN
// ======================================================

if (empty($_SESSION['appointment_token'])) {
    $_SESSION['appointment_token'] = bin2hex(random_bytes(32));
}

// ======================================================
// 6. MESSAGES
// ======================================================

$success = $_SESSION['appointment_success'] ?? '';
unset($_SESSION['appointment_success']);

$error = '';

// ======================================================
// 7. FORM VALUES
// ======================================================

$patient_name = '';
$email = '';
$phone = '';
$age = '';
$gender = '';
$address = '';

$department = '';
$doctor = '';
$appointment_date = '';
$appointment_time = '';
$reason = '';

// ======================================================
// 8. PROCESS FORM
// ======================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name = trim($_POST['patient_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $department = trim($_POST['department'] ?? '');
    $doctor = trim($_POST['doctor'] ?? '');
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    $token = $_POST['csrf_token'] ?? '';

    // ==================================================
    // 9. VALIDATION
    // ==================================================

    if (!hash_equals($_SESSION['appointment_token'], $token)) {

        $error = "Invalid request. Please refresh the page.";

    } elseif ($patient_name === '' || strlen($patient_name) > 100) {

        $error = "Please enter a valid patient name.";

    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $patient_name)) {

        $error = "Patient name contains invalid characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {

        $error = "Please enter a valid mobile number.";

    } elseif (
        !filter_var($age, FILTER_VALIDATE_INT) ||
        (int)$age < 1 ||
        (int)$age > 120
    ) {

        $error = "Please enter a valid age between 1 and 120.";

    } elseif (!in_array($gender, ['Male', 'Female', 'Other'], true)) {

        $error = "Please select patient gender.";

    } elseif ($address === '' || strlen($address) > 500) {

        $error = "Please enter a valid patient address.";

    } elseif (!isset($doctors[$department])) {

        $error = "Please select a valid department.";

    } elseif (!in_array($doctor, $doctors[$department], true)) {

        $error = "Please select an available doctor.";

    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointment_date) ||
        !checkdate(
            (int)substr($appointment_date, 5, 2),
            (int)substr($appointment_date, 8, 2),
            (int)substr($appointment_date, 0, 4)
        ) ||
        $appointment_date < date('Y-m-d')
    ) {

        $error = "Please select a valid appointment date.";

    } elseif (!array_key_exists($appointment_time, $time_slots)) {

        $error = "Please select a valid appointment time.";

    } elseif (
        $appointment_date === date('Y-m-d') &&
        $appointment_time <= date('H:i')
    ) {

        $error = "Please select a future appointment time.";

    } elseif ($reason === '' || strlen($reason) > 2000) {

        $error = "Please enter your reason for appointment.";

    } else {

      
// ==================================================
// 10. SAVE PATIENT AND APPOINTMENT
// ==================================================

try {

    $pdo->beginTransaction();

    // Convert time to display format
    $timeLabel = $time_slots[$appointment_time];

    // Check doctor availability
    $check = $pdo->prepare("
        SELECT id
        FROM appointments
        WHERE doctor = ?
        AND appointment_date = ?
        AND appointment_time = ?
        AND LOWER(status) != 'rejected'
        LIMIT 1
        FOR UPDATE
    ");

    $check->execute([
        $doctor,
        $appointment_date,
        $timeLabel
    ]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {

        $pdo->rollBack();

        $error = "This doctor already has an appointment at the selected date and time. Please choose another time.";

    } else {

        // Find existing patient using email
        $patientCheck = $pdo->prepare("
            SELECT id
            FROM patients
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(?))
            LIMIT 1
            FOR UPDATE
        ");

        $patientCheck->execute([$email]);

        $existingPatient = $patientCheck->fetch(PDO::FETCH_ASSOC);

        if ($existingPatient) {

            // Update existing patient details
            $patient_id = (int)$existingPatient['id'];

            $updatePatient = $pdo->prepare("
                UPDATE patients
                SET
                    patient_name = ?,
                    phone = ?,
                    age = ?,
                    gender = ?,
                    address = ?
                WHERE id = ?
            ");

            $updatePatient->execute([
                $patient_name,
                $phone,
                (int)$age,
                $gender,
                $address,
                $patient_id
            ]);

        } else {

            // Insert new patient
            $insertPatient = $pdo->prepare("
                INSERT INTO patients
                (
                    patient_name,
                    email,
                    phone,
                    age,
                    gender,
                    address
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $insertPatient->execute([
                $patient_name,
                $email,
                $phone,
                (int)$age,
                $gender,
                $address
            ]);

            $patient_id = (int)$pdo->lastInsertId();
        }

        // Insert appointment
        $insertAppointment = $pdo->prepare("
            INSERT INTO appointments
            (
                user_id,
                patient_id,
                full_name,
                email,
                phone,
                age,
                gender,
                address,
                department,
                doctor,
                appointment_date,
                appointment_time,
                reason,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
        ");

        $insertAppointment->execute([
            $user_id,
            $patient_id,
            $patient_name,
            $email,
            $phone,
            (int)$age,
            $gender,
            $address,
            $department,
            $doctor,
            $appointment_date,
            $timeLabel,
            $reason
        ]);

        $pdo->commit();

        $_SESSION['appointment_success'] =
            "Appointment booked successfully! Patient information has also been saved.";

        $_SESSION['appointment_token'] =
            bin2hex(random_bytes(32));

        header("Location: appointment.php");
        exit();
    }

} catch (PDOException $ex) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Appointment Error: " . $ex->getMessage());

    $error = "Unable to save appointment. Please check your database table columns.";
}

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment | Healthcare Plus</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f7fa;
    color: #263238;
}

/* HEADER */

.header {
    background: linear-gradient(120deg, #087e8b, #16aa9c);
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.header h2 {
    font-size: 25px;
}

.header a {
    color: white;
    text-decoration: none;
    background: rgba(255,255,255,.17);
    padding: 12px 18px;
    border-radius: 8px;
}

/* MAIN */

.container {
    max-width: 1050px;
    width: 92%;
    margin: 35px auto;
}

.page-title {
    margin-bottom: 25px;
}

.page-title h1 {
    color: #087e8b;
    font-size: 30px;
    margin-bottom: 10px;
}

.page-title p {
    color: #718087;
    line-height: 1.6;
}

/* FORM CARD */

.form-card {
    background: white;
    padding: 32px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,.06);
}

.section-title {
    color: #087e8b;
    font-size: 20px;
    padding-bottom: 13px;
    margin: 10px 0 23px;
    border-bottom: 1px solid #e4ebef;
}

.section-description {
    color: #78868d;
    font-size: 13px;
    margin-top: -12px;
    margin-bottom: 22px;
}

/* GRID */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.full {
    grid-column: 1 / -1;
}

label {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
    color: #34495e;
}

input,
select,
textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #dce5eb;
    border-radius: 9px;
    background: #fff;
    outline: none;
    font-size: 14px;
    transition: .3s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #0b9997;
    box-shadow: 0 0 0 3px rgba(8,127,131,.10);
}

textarea {
    min-height: 120px;
    resize: vertical;
}

/* ALERTS */

.alert {
    padding: 14px;
    border-radius: 9px;
    margin-bottom: 22px;
    font-size: 14px;
    line-height: 1.5;
}

.success {
    background: #e6f8ed;
    color: #176b37;
    border: 1px solid #b7e7c8;
}

.error {
    background: #fff0ef;
    color: #b42318;
    border: 1px solid #f5c5c0;
}

/* BUTTON */

.submit-btn {
    width: 100%;
    padding: 16px;
    margin-top: 28px;
    background: linear-gradient(120deg, #087e8b, #16aa9c);
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.submit-btn:hover {
    background: #066671;
    transform: translateY(-2px);
}

/* FOOTER */

.footer {
    text-align: center;
    padding: 25px;
    color: #718087;
    font-size: 13px;
}

/* MOBILE */

@media(max-width:650px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .form-card {
        padding: 20px;
    }

    .page-title h1 {
        font-size: 25px;
    }

}

</style>

</head>

<body>

<!-- HEADER -->

<header class="header">

    <h2>🏥 Healthcare Plus</h2>

    <a href="dashboard.php">← Back to Dashboard</a>

</header>


<!-- MAIN CONTENT -->

<main class="container">

    <div class="page-title">

        <h1>Book an Appointment</h1>

        <p>
            Enter patient information and select your
            preferred department, doctor and appointment time.
        </p>

    </div>


    <div class="form-card">

        <?php if ($success): ?>

            <div class="alert success">
                ✓ <?php echo e($success); ?>
            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="alert error">
                ⚠ <?php echo e($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="appointment.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo e($_SESSION['appointment_token']); ?>"
            >


            <!-- PATIENT INFORMATION -->

            <h3 class="section-title">
                Patient Information
            </h3>

            <p class="section-description">
                Enter the details of the person who needs medical care.
            </p>


            <div class="form-grid">

                <div class="form-group">

                    <label>Patient Full Name *</label>

                    <input
                        type="text"
                        name="patient_name"
                        placeholder="Enter patient full name"
                        maxlength="100"
                        value="<?php echo e($patient_name); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Email Address *</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter patient email"
                        maxlength="190"
                        value="<?php echo e($email); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Mobile Number *</label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter mobile number"
                        maxlength="20"
                        value="<?php echo e($phone); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Patient Age *</label>

                    <input
                        type="number"
                        name="age"
                        placeholder="Enter age"
                        min="1"
                        max="120"
                        value="<?php echo e($age); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Gender *</label>

                    <select name="gender" required>

                        <option value="">Select Gender</option>

                        <option value="Male"
                            <?php echo $gender === 'Male' ? 'selected' : ''; ?>>
                            Male
                        </option>

                        <option value="Female"
                            <?php echo $gender === 'Female' ? 'selected' : ''; ?>>
                            Female
                        </option>

                        <option value="Other"
                            <?php echo $gender === 'Other' ? 'selected' : ''; ?>>
                            Other
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Patient Address *</label>

                    <input
                        type="text"
                        name="address"
                        placeholder="Enter city / full address"
                        maxlength="500"
                        value="<?php echo e($address); ?>"
                        required
                    >

                </div>

            </div>


            <!-- APPOINTMENT INFORMATION -->

            <h3 class="section-title" style="margin-top:38px;">

                Appointment Information

            </h3>

            <div class="form-grid">


                <!-- DEPARTMENT -->

                <div class="form-group">

                    <label>Department *</label>

                    <select
                        name="department"
                        id="department"
                        required
                    >

                        <option value="">Select Department</option>

                        <?php foreach ($doctors as $dept => $list): ?>

                            <option
                                value="<?php echo e($dept); ?>"
                                <?php echo $department === $dept ? 'selected' : ''; ?>
                            >
                                <?php echo e($dept); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- AVAILABLE DOCTOR -->

                <div class="form-group">

                    <label>Available Doctors *</label>

                    <select
                        name="doctor"
                        id="doctor"
                        required
                    >

                        <option value="">Select Doctor</option>

                    </select>

                </div>


                <!-- DATE -->

                <div class="form-group">

                    <label>Appointment Date *</label>

                    <input
                        type="date"
                        name="appointment_date"
                        id="appointment_date"
                        min="<?php echo date('Y-m-d'); ?>"
                        value="<?php echo e($appointment_date); ?>"
                        required
                    >

                </div>


                <!-- TIME -->

                <div class="form-group">

                    <label>Available Time *</label>

                    <select name="appointment_time" required>

                        <option value="">Select Time</option>

                        <?php foreach ($time_slots as $value => $label): ?>

                            <option
                                value="<?php echo e($value); ?>"
                                <?php echo $appointment_time === $value ? 'selected' : ''; ?>
                            >
                                <?php echo e($label); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- REASON -->

                <div class="form-group full">

                    <label>Reason for Appointment *</label>

                    <textarea
                        name="reason"
                        placeholder="Describe symptoms or reason for visiting..."
                        maxlength="2000"
                        required
                    ><?php echo e($reason); ?></textarea>

                </div>

            </div>


            <!-- SUBMIT -->

            <button type="submit" class="submit-btn">

                Book Appointment →

            </button>

        </form>

    </div>

</main>


<footer class="footer">

    © <?php echo date('Y'); ?>
    Healthcare Plus. All Rights Reserved.

</footer>


<!-- DYNAMIC DOCTOR DROPDOWN -->

<script>

const doctorList = <?php echo json_encode(
    $doctors,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
); ?>;

const departmentSelect =
    document.getElementById("department");

const doctorSelect =
    document.getElementById("doctor");

const previousDoctor =
    <?php echo json_encode($doctor); ?>;


function updateDoctors(selectedDoctor = "") {

    const department = departmentSelect.value;

    doctorSelect.innerHTML = "";

    const defaultOption = document.createElement("option");

    defaultOption.value = "";

    defaultOption.textContent =
        department ? "Select Doctor" : "Select Department First";

    doctorSelect.appendChild(defaultOption);

    doctorSelect.disabled = !department;

    if (department && doctorList[department]) {

        doctorList[department].forEach(function(name) {

            const option = document.createElement("option");

            option.value = name;

            option.textContent = name;

            if (name === selectedDoctor) {
                option.selected = true;
            }

            doctorSelect.appendChild(option);

        });

    }

}

departmentSelect.addEventListener("change", function() {

    updateDoctors();

});

updateDoctors(previousDoctor);

</script>

</body>
</html>
