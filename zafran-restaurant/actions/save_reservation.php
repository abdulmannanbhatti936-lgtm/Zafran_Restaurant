<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = !empty($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : null;
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
    $date = htmlspecialchars(trim($_POST['date'] ?? ''), ENT_QUOTES, 'UTF-8');
    $time = htmlspecialchars(trim($_POST['time'] ?? ''), ENT_QUOTES, 'UTF-8');
    $guests = isset($_POST['guests']) ? (int)$_POST['guests'] : 0;
    $message = !empty($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

    // Server-side validation (matching reservation_handler.php)
    if (empty($name) || empty($phone) || empty($date) || empty($time) || $guests <= 0) {
        header("Location: ../reservation.php?error=validation");
        exit;
    }

    // Insert into database using prepared statements
    $sql = "INSERT INTO reservations (name, phone, date, time, guests, email, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssiss", $name, $phone, $date, $time, $guests, $email, $message);
        
        if ($stmt->execute()) {
            header("Location: ../reservation.php?success=1");
        } else {
            header("Location: ../reservation.php?error=db");
        }
        $stmt->close();
    } else {
        header("Location: ../reservation.php?error=stmt");
    }
    
    $conn->close();
    exit;
}
?>