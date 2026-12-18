<?php
require_once "db.php";


$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["patient_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = (int)($_POST["age"] ?? 0);
    $gender = $_POST["gender"] ?? "";
    $blood = $_POST["blood_group"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $doctor = $_POST["doctor_name"] ?? "";
    $department = $_POST["department"] ?? "";
    $date = $_POST["appointment_date"] ?? "";
    $time = $_POST["appointment_time"] ?? "";
    $reason = trim($_POST["reason"] ?? "");

    if (
        $name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === "" || $age < 1 || $gender === "" ||
        $doctor === "" || $department === "" ||
        $date === "" || $time === ""
    ) {
        $error = "Please fill all required fields correctly.";
    } else {
        try {
            $pdo->beginTransaction();

            // Check whether patient already exists
            $check = $pdo->prepare(
                "SELECT id FROM patients WHERE email = ?"
            );
            $check->execute([$email]);
            $patient = $check->fetch(PDO::FETCH_ASSOC);

            if ($patient) {
                $patientId = $patient["id"];

                // Update existing patient information
                $update = $pdo->prepare(
                    "UPDATE patients
                     SET patient_name=?, phone=?, age=?, gender=?,
                         blood_group=?, address=?
                     WHERE id=?"
                );

                $update->execute([
                    $name, $phone, $age, $gender,
                    $blood, $address, $patientId
                ]);

            } else {
                // Insert new patient
                $insert = $pdo->prepare(
                    "INSERT INTO patients
                    (patient_name, email, phone, age, gender, blood_group, address)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $insert->execute([
                    $name, $email, $phone, $age,
                    $gender, $blood, $address
                ]);

                $patientId = $pdo->lastInsertId();
            }

            // Save appointment
            $appointment = $pdo->prepare(
                "INSERT INTO appointments
                (patient_id, doctor_name, department,
                 appointment_date, appointment_time, reason)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $appointment->execute([
                $patientId, $doctor, $department,
                $date, $time, $reason
            ]);

            $pdo->commit();

            $message = "Appointment booked successfully! Your Appointment ID is AP-" .
                       str_pad($pdo->lastInsertId(), 4, "0", STR_PAD_LEFT);

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Unable to book appointment. Please check your database connection and try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment | Healthcare Plus">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#eff7fa;color:#254b50}
.sidebar{width:240px;height:100vh;position:fixed;top:0;left:0;background:#087f83;padding:25px 15px}
.logo{text-align:center;color:white;font-size:21px;font-weight:bold;padding:15px 0 35px}
.sidebar a{display:block;color:white;text-decoration:none;padding:14px;margin-bottom:7px;border-radius:8px}
.sidebar a:hover,.sidebar a.active{background:#29999a}
.main{margin-left:240px;padding:30px}
.heading{margin-bottom:25px}
.heading h1{color:#087f83;margin-bottom:8px}
.heading p{color:#71868c;font-size:14px}
.form-card{background:white;padding:28px;border-radius:15px;border:1px solid #e2ecee;max-width:950px}
.form-card h2{color:#087f83;font-size:19px;margin:20px 0 15px}
.form-card h2:first-child{margin-top:0}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}
.field label{display:block;font-size:13px;font-weight:bold;margin-bottom:8px}
.field input,.field select,.field textarea{width:100%;padding:12px;border:1px solid #dce8e9;border-radius:8px;font-size:14px;outline:none;background:white}
.field input:focus,.field select:focus,.field textarea:focus{border-color:#087f83}
.field textarea{min-height:85px;resize:vertical}
.full{grid-column:1/-1}
.submit-btn{border:0;background:#087f83;color:white;padding:13px 25px;border-radius:8px;font-size:14px;font-weight:bold;cursor:pointer;margin-top:22px}
.submit-btn:hover{background:#06696d}
.alert{padding:14px;border-radius:8px;margin-bottom:18px;font-size:14px}
.success{background:#e0f5ed;color:#14734d}
.error{background:#ffeded;color:#b83d4b}
.footer{text-align:center;color:#71868c;font-size:12px;margin-top:25px}
@media(max-width:750px){
.sidebar{position:relative;width:100%;height:auto;padding:12px}
.logo{padding:10px}
.sidebar a{display:inline-block;padding:10px}
.main{margin-left:0;padding:18px}
.form-grid{grid-template-columns:1fr}
.full{grid-column:auto}
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🏥 Healthcare Plus</div>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="services.php">🩺 Services</a>
    <a href="doctors.php">👨‍⚕️ Doctors</a>
    <a href="appointments.php" class="active">📅 Appointments</a>
    <a href="patients.php">👥 Patients</a>
    <a href="contact.php">📞 Contact</a>
    <a href="logout.php">🚪 Logout</a>
</aside>

<main class="main">

<div class="heading">
    <h1>Book Appointment</h1>
    <p>Enter patient information and appointment details.</p>
</div>

<div class="form-card">

<?php if ($message): ?>
    <div class="alert success">
        <?= htmlspecialchars($message) ?>
        <br><br>
        <a href="appointments.php">View Appointments</a> |
        <a href="patients.php">View Patients</a>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">

    <h2>👤 Patient Information</h2>

    <div class="form-grid">

        <div class="field">
            <label>Patient Name *</label>
            <input type="text" name="patient_name" required>
        </div>

        <div class="field">
            <label>Email Address *</label>
            <input type="email" name="email" required>
        </div>

        <div class="field">
            <label>Phone Number *</label>
            <input type="tel" name="phone" required>
        </div>

        <div class="field">
            <label>Age *</label>
            <input type="number" name="age" min="1" max="120" required>
        </div>

        <div class="field">
            <label>Gender *</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="field">
            <label>Blood Group</label>
            <select name="blood_group">
                <option value="">Select Blood Group</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>AB+</option><option>AB-</option>
                <option>O+</option><option>O-</option>
            </select>
        </div>

        <div class="field full">
            <label>Address</label>
            <textarea name="address" placeholder="Enter patient address"></textarea>
        </div>

    </div>

    <h2>📅 Appointment Information</h2>

    <div class="form-grid">

        <div class="field">
            <label>Select Doctor *</label>
            <select name="doctor_name" required>
                <option value="">Choose Doctor</option>
                <option>Dr. Olivia Martinez</option>
                <option>Dr. Damian Sanchez</option>
                <option>Dr. Chloe Harrington</option>
                <option>Dr. Emily Smith</option>
                <option>Dr. Samuel Thompson</option>
                <option>Dr. Sarah Johnson</option>
                <option>Dr. Luke Harrison</option>
                <option>Dr. Andrew Peterson</option>
                <option>Dr. William Carter</option>
                <option>Dr. Mark Wilson</option>
                <option>Dr. Thomas Brown</option>
            </select>
        </div>

        <div class="field">
            <label>Department *</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option>General Medicine</option>
                <option>Cardiology</option>
                <option>Pediatrics</option>
                <option>Dermatology</option>
                <option>Orthopedics</option>
                <option>Neurology</option>
                <option>Internal Medicine</option>
                <option>Dental Care</option>
            </select>
        </div>

        <div class="field">
            <label>Appointment Date *</label>
            <input type="date" name="appointment_date"
                   min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="field">
            <label>Appointment Time *</label>
            <input type="time" name="appointment_time" required>
        </div>

        <div class="field full">
            <label>Reason for Visit</label>
            <textarea name="reason" placeholder="Enter reason for appointment"></textarea>
        </div>

    </div>

    <button type="submit" class="submit-btn">
        Book Appointment →
    </button>

</form>
</div>

<div class="footer">
    © <?= date('Y') ?> Healthcare Plus. All Rights Reserved.
</div>

</main>
</body>
</html>