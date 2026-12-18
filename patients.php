
<?php
session_start();

require_once "db.php";

// Fetch all patients with appointment count
$stmt = $pdo->query("
    SELECT
        p.id,
        p.patient_name,
        p.email,
        p.phone,
        p.age,
        p.gender,
        p.blood_group,
        p.address,
        p.created_at,

        (
            SELECT COUNT(*)
            FROM appointments a
            WHERE LOWER(TRIM(a.email)) = LOWER(TRIM(p.email))
        ) AS total_appointments

    FROM patients p
    ORDER BY p.id DESC
");

$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Safe output
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Statistics
$totalPatients = count($patients);

$patientsWithAppointments = 0;
$totalAppointments = 0;

foreach ($patients as $p) {

    $count = (int)$p['total_appointments'];

    $totalAppointments += $count;

    if ($count > 0) {
        $patientsWithAppointments++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patients | Healthcare Plus</title>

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

/* SIDEBAR */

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

/* MAIN CONTENT */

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

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    padding: 23px;
    border-radius: 13px;
    border: 1px solid #e0ebed;
    box-shadow: 0 3px 12px rgba(0,0,0,0.03);
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-card .icon {
    font-size: 26px;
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

/* PATIENT TABLE */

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
    box-shadow: 0 0 0 3px #ddf3f1;
}

/* TABLE */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1150px;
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

.patient-id {
    color: #087f83;
    font-weight: bold;
}

.patient-name {
    color: #254b50;
    font-weight: bold;
}

.appointment-count {
    display: inline-block;
    background: #ddf3f1;
    color: #087f83;
    padding: 7px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 12px;
}

.gender {
    background: #eef3ff;
    color: #5575b5;
    padding: 6px 10px;
    border-radius: 15px;
    font-size: 11px;
}

.blood {
    background: #fff0f0;
    color: #d45b65;
    padding: 6px 10px;
    border-radius: 15px;
    font-weight: bold;
    font-size: 11px;
}

.empty {
    text-align: center;
    padding: 40px;
    color: #71868c;
}

/* FOOTER */

.footer {
    text-align: center;
    color: #71868c;
    font-size: 12px;
    margin-top: 28px;
}

/* RESPONSIVE */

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

    <a href="appointments.php">📅 Appointments</a>

    <a href="patients.php" class="active">👥 Patients</a>

    <a href="contact.php">📞 Contact</a>

    <a href="logout.php">🚪 Logout</a>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <div class="header">

        <div>
            <h1>Patients Management</h1>

            <p>
                Manage and view all registered patient information.
            </p>
        </div>

        <div class="admin">
            🏥 Healthcare Admin
        </div>

    </div>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">

            <div class="icon">👥</div>

            <p>Total Registered Patients</p>

            <h2><?= $totalPatients ?></h2>

        </div>

        <div class="stat-card">

            <div class="icon">📅</div>

            <p>Patients With Appointments</p>

            <h2><?= $patientsWithAppointments ?></h2>

        </div>

        <div class="stat-card">

            <div class="icon">🏥</div>

            <p>Total Appointments</p>

            <h2><?= $totalAppointments ?></h2>

        </div>

    </div>

    <!-- PATIENT DETAILS -->

    <div class="panel">

        <div class="panel-top">

            <h2>
                👥 All Patient Details
                (<?= $totalPatients ?>)
            </h2>

            <input
                type="text"
                id="search"
                class="search"
                placeholder="🔍 Search patient..."
            >

        </div>

        <div class="table-wrap">

            <table id="dataTable">

                <thead>

                    <tr>

                        <th>Patient ID</th>

                        <th>Patient Name</th>

                        <th>Email Address</th>

                        <th>Phone Number</th>

                        <th>Age</th>

                        <th>Gender</th>

                        <th>Blood Group</th>

                        <th>Address</th>

                        <th>Total Appointments</th>

                    </tr>

                </thead>

                <tbody>

                <?php if ($patients): ?>

                    <?php foreach ($patients as $p): ?>

                    <tr>

                        <td class="patient-id">
                            PT-<?= str_pad(
                                (int)$p['id'],
                                4,
                                "0",
                                STR_PAD_LEFT
                            ) ?>
                        </td>

                        <td class="patient-name">
                            <?= e($p['patient_name']) ?>
                        </td>

                        <td>
                            <?= e($p['email']) ?>
                        </td>

                        <td>
                            <?= e($p['phone']) ?>
                        </td>

                        <td>
                            <?= e($p['age']) ?> Years
                        </td>

                        <td>
                            <span class="gender">
                                <?= e($p['gender']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="blood">
                                <?= e($p['blood_group'] ?: 'N/A') ?>
                            </span>
                        </td>

                        <td>
                            <?= e($p['address'] ?: 'N/A') ?>
                        </td>

                        <td>
                            <span class="appointment-count">
                                <?= (int)$p['total_appointments'] ?>
                            </span>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="9" class="empty">
                            👥 No patients registered yet.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">

        © <?= date('Y') ?> Healthcare Plus.
        All Rights Reserved.

    </div>

</main>

<!-- SEARCH -->

<script>

document.getElementById("search").addEventListener("input", function() {

    let value = this.value.toLowerCase();

    document.querySelectorAll("#dataTable tbody tr").forEach(row => {

        row.style.display =
            row.innerText.toLowerCase().includes(value) ? "" : "none";

    });

});

</script>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>

</html>
