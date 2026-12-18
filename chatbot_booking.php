
<?php
session_start();
header('Content-Type: application/json');

require_once 'db.php';

// Login required
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login before booking.',
        'login_required' => true
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$department = trim($data['department'] ?? '');
$doctor = trim($data['doctor'] ?? '');
$date = trim($data['date'] ?? '');
$time = trim($data['time'] ?? '');
$phone = trim($data['phone'] ?? '');
$problem = trim($data['problem'] ?? '');

$departments = [
    'General Medicine' => ['Dr. Amit Patel', 'Dr. Neha Shah'],
    'Cardiology' => ['Dr. Rahul Mehta', 'Dr. Priya Desai'],
    'Dental Department' => ['Dr. Karan Shah', 'Dr. Riya Patel'],
    'Emergency' => ['Emergency Duty Doctor'],
    'Laboratory' => ['Laboratory Specialist'],
    'Pharmacy' => ['Pharmacist']
];

$times = [
    '09:00 AM', '10:00 AM', '11:00 AM',
    '12:00 PM', '02:00 PM', '03:00 PM',
    '04:00 PM', '05:00 PM'
];

if (
    !isset($departments[$department]) ||
    !in_array($doctor, $departments[$department], true) ||
    !in_array($time, $times, true) ||
    !preg_match('/^[0-9+\-\s]{10,20}$/', $phone) ||
    $problem === ''
) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide valid appointment details.'
    ]);
    exit;
}

// Validate date
$dateObject = DateTime::createFromFormat('Y-m-d', $date);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $date ||
    $date < date('Y-m-d')
) {
    echo json_encode([
        'success' => false,
        'message' => 'Please select a valid future date.'
    ]);
    exit;
}

$name = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';

if ($name === '' || $email === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Your account details are missing. Please login again.'
    ]);
    exit;
}

try {
    // Prevent duplicate booking for the same doctor and time
    $check = $pdo->prepare("
        SELECT id FROM appointments
        WHERE doctor = ?
        AND appointment_date = ?
        AND appointment_time = ?
        AND status != 'Rejected'
        LIMIT 1
    ");

    $check->execute([$doctor, $date, $time]);

    if ($check->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'This time slot is already booked. Please choose another time.'
        ]);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO appointments
        (
            service, name, email, phone,
            department, doctor,
            appointment_date, appointment_time,
            problem, status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
    ");

    $stmt->execute([
        'Online Appointment',
        $name,
        $email,
        $phone,
        $department,
        $doctor,
        $date,
        $time,
        $problem
    ]);

    $bookingId = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Your appointment has been booked successfully!',
        'booking_id' => 'AP-' . str_pad($bookingId, 4, '0', STR_PAD_LEFT),
        'doctor' => $doctor,
        'date' => $date,
        'time' => $time,
        'status' => 'Pending'
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Unable to book your appointment. Please try again.'
    ]);
}
