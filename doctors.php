
<?php

// Same doctors list as appointment.php
$departments = [
    'General Medicine' => [
        'Dr. Amit Patel',
        'Dr. Neha Shah'
    ],

    'Cardiology' => [
        'Dr. Raj Mehta',
        'Dr. Priya Desai'
    ],

    'Dental Department' => [
        'Dr. Karan Shah',
        'Dr. Riya Patel'
    ],

    'Emergency' => [
        'Emergency Duty Doctor'
    ],

    'Laboratory' => [
        'Laboratory Specialist'
    ],

    'Pharmacy' => [
        'Pharmacist'
    ]
];

$totalDoctors = 0;

foreach ($departments as $doctors) {
    $totalDoctors += count($doctors);
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Doctors | Healthcare Plus</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eff7fa;
    color: #254b50;
}

.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #087f83;
    padding: 25px 15px;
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
    margin-bottom: 7px;
    border-radius: 8px;
    font-size: 14px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #29999a;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.header h1 {
    color: #087f83;
    font-size: 28px;
    margin-bottom: 7px;
}

.header p {
    color: #71868c;
    font-size: 14px;
}

.admin {
    background: #ddf3f1;
    color: #087f83;
    padding: 11px 17px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: bold;
}

.summary {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.summary-card {
    background: white;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 4px 15px #254b5010;
}

.summary-card h2 {
    color: #087f83;
    font-size: 28px;
    margin-bottom: 8px;
}

.summary-card p {
    color: #71868c;
    font-size: 14px;
}

.panel {
    background: white;
    border-radius: 14px;
    padding: 22px;
    border: 1px solid #e2ecee;
    box-shadow: 0 4px 15px #254b5010;
}

.panel-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.panel-top h2 {
    font-size: 19px;
    color: #254b50;
}

.search {
    padding: 11px 14px;
    border: 1px solid #dce8e9;
    border-radius: 8px;
    outline: none;
    width: 250px;
}

.search:focus {
    border-color: #087f83;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th {
    background: #f0f8f8;
    color: #087f83;
    text-align: left;
    font-size: 13px;
    padding: 15px 12px;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf1f2;
    font-size: 14px;
}

tr:hover td {
    background: #f8fcfc;
}

.doctor {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
}

.avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #ddf3f1;
    display: grid;
    place-items: center;
    font-size: 19px;
}

.department {
    display: inline-block;
    padding: 7px 10px;
    background: #e6f6f4;
    color: #087f83;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.footer {
    text-align: center;
    color: #71868c;
    font-size: 12px;
    margin-top: 25px;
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

    .summary {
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

    <div class="logo">
        🏥 Healthcare Plus
    </div>

    <a href="dashboard.php">📊 Dashboard</a>

    <a href="services.php">🩺 Services</a>

    <a href="doctors.php" class="active">👨‍⚕️ Doctors</a>

    <a href="appointments.php">📅 Appointments</a>

    <a href="patients.php">👥 Patients</a>

    <a href="contact.php">📞 Contact</a>

    <a href="logout.php">🚪 Logout</a>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <div class="header">

        <div>
            <h1>Doctors Management</h1>

            <p>
                View doctors and their departments at Healthcare Plus.
            </p>
        </div>

        <div class="admin">
            🏥 Healthcare Admin
        </div>

    </div>

    <!-- SUMMARY -->

    <div class="summary">

        <div class="summary-card">
            <h2><?= $totalDoctors ?></h2>
            <p>Total Doctors and Specialists</p>
        </div>

        <div class="summary-card">
            <h2><?= count($departments) ?></h2>
            <p>Available Departments</p>
        </div>

    </div>

    <!-- DOCTORS TABLE -->

    <div class="panel">

        <div class="panel-top">

            <h2>👨‍⚕️ Doctors Details</h2>

            <input
                type="text"
                id="search"
                class="search"
                placeholder="🔍 Search doctor or department..."
            >

        </div>

        <div class="table-wrap">

            <table id="dataTable">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Doctor Name</th>
                        <th>Department</th>
                    </tr>

                </thead>

                <tbody>

                    <?php $number = 1; ?>

                    <?php foreach ($departments as $department => $doctors): ?>

                        <?php foreach ($doctors as $doctor): ?>

                            <tr>

                                <td><?= $number++ ?></td>

                                <td>
                                    <div class="doctor">

                                        <span class="avatar">👨‍⚕️</span>

                                        <?= e($doctor) ?>

                                    </div>
                                </td>

                                <td>
                                    <span class="department">
                                        <?= e($department) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="footer">
        © <?= date('Y') ?> Healthcare Plus. All Rights Reserved.
    </div>

</main>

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
