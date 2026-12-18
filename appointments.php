<?php
session_start();

require_once "db.php";

// Fetch all appointments directly from appointments table
$stmt = $pdo->query("
    SELECT
        id,
        user_id,
        full_name,
        email,
        phone,
        gender,
        department,
        doctor,
        appointment_date,
        appointment_time,
        reason,
        status
    FROM appointments
    ORDER BY id DESC
");

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Safe output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Total appointments
$totalAppointments = count($appointments);

// Total registered patients
$totalPatients = (int)$pdo->query("
    SELECT COUNT(*) FROM patients
")->fetchColumn();

// Patients who have booked appointments
$patientCount = (int)$pdo->query("
    SELECT COUNT(DISTINCT email)
    FROM appointments
    WHERE email IS NOT NULL AND email != ''
")->fetchColumn();

// Appointment status counts
$pending = 0;
$approved = 0;
$completed = 0;
$cancelled = 0;

foreach ($appointments as $a) {

    $status = strtolower(trim($a['status'] ?? 'pending'));

    if ($status === 'pending') {
        $pending++;
    } elseif ($status === 'approved') {
        $approved++;
    } elseif ($status === 'completed') {
        $completed++;
    } elseif ($status === 'cancelled') {
        $cancelled++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Appointments | Healthcare Plus</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eff7f8;
    color: #254b50;
}

/* Sidebar */

.sidebar {
    width: 245px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #087f83;
    padding: 25px 15px;
    overflow-y: auto;
}

.logo {
    text-align: center;
    color: white;
    font-size: 21px;
    font-weight: bold;
    padding: 15px 0 35px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 9px;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #29999a;
    padding-left: 20px;
}

/* Main */

.main {
    margin-left: 245px;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 28px;
}

.header h1 {
    color: #087f83;
    font-size: 28px;
    margin-bottom: 8px;
}

.header p {
    color: #71868c;
    font-size: 14px;
}

.admin {
    background: #ddf3f1;
    color: #087f83;
    padding: 12px 18px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: bold;
}

/* Statistics */

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 13px;
    border: 1px solid #e0ebed;
    box-shadow: 0 3px 12px rgba(0,0,0,0.03);
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-card .icon {
    font-size: 25px;
    margin-bottom: 13px;
}

.stat-card p {
    color: #71868c;
    font-size: 13px;
    margin-bottom: 9px;
}

.stat-card h2 {
    color: #087f83;
    font-size: 28px;
}

.pending-card h2 { color: #d69a28; }
.approved-card h2 { color: #159b87; }
.completed-card h2 { color: #5575c5; }
.cancelled-card h2 { color: #d45b65; }

/* Panel */

.panel {
    background: white;
    border-radius: 14px;
    padding: 23px;
    border: 1px solid #e2ecee;
    box-shadow: 0 3px 12px rgba(0,0,0,0.03);
}

.panel-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.panel-top h2 {
    font-size: 19px;
    color: #254b50;
}

.search {
    padding: 12px 15px;
    border: 1px solid #dce8e9;
    border-radius: 8px;
    outline: none;
    width: 270px;
    font-size: 13px;
}

.search:focus {
    border-color: #087f83;
}

/* Table */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

th {
    background: #e9f6f6;
    color: #087f83;
    text-align: left;
    font-size: 12px;
    padding: 15px 12px;
    white-space: nowrap;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf1f2;
    font-size: 13px;
    white-space: nowrap;
}

tr:hover td {
    background: #f7fbfb;
}

.id {
    color: #087f83;
    font-weight: bold;
}

/* Status */

.status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.pending {
    background: #fff4dc;
    color: #b77a16;
}

.approved {
    background: #ddf5f2;
    color: #087f83;
}

.completed {
    background: #eaf0ff;
    color: #4568b5;
}

.cancelled {
    background: #ffeded;
    color: #d45b65;
}

.empty {
    text-align: center;
    padding: 40px;
    color: #71868c;
}

.footer {
    text-align: center;
    color: #71868c;
    font-size: 12px;
    margin-top: 28px;
}

/* Responsive */

@media(max-width:1100px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:750px) {

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 12px;
    }

    .logo {
        padding: 10px;
    }

    .sidebar a {
        display: inline-block;
        padding: 10px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .header,
    .panel-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .search {
        width: 100%;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->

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

<!-- MAIN CONTENT -->

<main class="main">

    <div class="header">

        <div>
            <h1>Appointments Management</h1>
            <p>Manage and monitor all patient appointment bookings.</p>
        </div>

        <div class="admin">🏥 Healthcare Admin</div>

    </div>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">
            <div class="icon">📅</div>
            <p>Total Appointments</p>
            <h2><?= $totalAppointments ?></h2>
        </div>

        <div class="stat-card">
            <div class="icon">👥</div>
            <p>Patients With Appointments</p>
            <h2><?= $patientCount ?></h2>
        </div>

        <div class="stat-card">
            <div class="icon">⏳</div>
            <p>Pending Appointments</p>
            <h2><?= $pending ?></h2>
        </div>

        <div class="stat-card approved-card">
            <div class="icon">✔️</div>
            <p>Approved Appointments</p>
            <h2><?= $approved ?></h2>
        </div>

        <div class="stat-card completed-card">
            <div class="icon">🏥</div>
            <p>Completed Appointments</p>
            <h2><?= $completed ?></h2>
        </div>

        <div class="stat-card cancelled-card">
            <div class="icon">❌</div>
            <p>Cancelled Appointments</p>
            <h2><?= $cancelled ?></h2>
        </div>

    </div>

    <!-- APPOINTMENT DETAILS -->

    <div class="panel">

        <div class="panel-top">

            <h2>
                📋 All Appointment Details
                (<?= $totalAppointments ?>)
            </h2>

            <input
                type="text"
                id="search"
                class="search"
                placeholder="🔍 Search patient, doctor, phone..."
            >

        </div>

        <div class="table-wrap">

            <table id="dataTable">

                <thead>
                    <tr>
                        <th>Appointment ID</th>
                        <th>Patient Name</th>
                        <th>Email Address</th>
                        <th>Doctor Name</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($appointments): ?>

                    <?php foreach ($appointments as $a): ?>

                    <?php
                    $status = strtolower(trim($a['status'] ?? 'pending'));

                    $allowed = [
                        'pending',
                        'approved',
                        'completed',
                        'cancelled'
                    ];

                    $statusClass = in_array($status, $allowed, true)
                        ? $status
                        : 'pending';
                    ?>

                    <tr>

                        <td class="id">
                            AP-<?= str_pad((int)$a['id'], 4, "0", STR_PAD_LEFT) ?>
                        </td>

                        <td><?= e($a['full_name']) ?></td>

                        <td><?= e($a['email']) ?></td>

                        <td><?= e($a['doctor']) ?></td>

                        <td><?= e($a['department']) ?></td>

                        <td>
                            <?= !empty($a['appointment_date'])
                                ? date('d M Y', strtotime($a['appointment_date']))
                                : 'N/A' ?>
                        </td>

                        <td>
                            <?= !empty($a['appointment_time'])
                                ? date('h:i A', strtotime($a['appointment_time']))
                                : 'N/A' ?>
                        </td>

                        <td><?= e($a['phone']) ?></td>

                        <td><?= e($a['gender']) ?></td>

                        <td><?= e($a['reason']) ?></td>

                        <td>
                            <span class="status <?= e($statusClass) ?>">
                                <?= e(ucfirst($status)) ?>
                            </span>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="11" class="empty">
                            📅 No appointments found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <