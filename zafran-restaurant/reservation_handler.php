<?php
header('Content-Type: application/json');
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
$date = htmlspecialchars(trim($_POST['date'] ?? ''), ENT_QUOTES, 'UTF-8');
$time = htmlspecialchars(trim($_POST['time'] ?? ''), ENT_QUOTES, 'UTF-8');
$guests = isset($_POST['guests']) ? (int)$_POST['guests'] : 0;
$email = !empty($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : null;
$message = !empty($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

// Server-side validation
if (empty($name) || empty($phone) || empty($date) || empty($time) || $guests <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

if ($guests < 1 || $guests > 20) {
    echo json_encode(['success' => false, 'message' => 'Number of guests must be between 1 and 20.']);
    exit;
}

$today = date('Y-m-d');
if ($date < $today) {
    echo json_encode(['success' => false, 'message' => 'Date cannot be in the past.']);
    exit;
}

// Insert into database using prepared statements
$sql = "INSERT INTO reservations (name, phone, date, time, guests, email, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("ssssiss", $name, $phone, $date, $time, $guests, $email, $message);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again later.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'System error. Please contact support.']);
}

$conn->close();
?>
