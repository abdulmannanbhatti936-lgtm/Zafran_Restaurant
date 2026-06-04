<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/db.php';

// Handle AJAX actions (Status update & Delete)
if (isset($_GET['ajax_action'])) {
    header('Content-Type: application/json');
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'update_status' && isset($_POST['status'])) {
        $status = $_POST['status'];
        $stmt = $conn->prepare("UPDATE reservations SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) echo json_encode(['success' => true]);
        else echo json_encode(['success' => false]);
        $stmt->close();
    } elseif ($action == 'delete') {
        $type = $_POST['type'] ?? '';
        $table = '';
        if ($type == 'msg') $table = 'contacts';
        elseif ($type == 'res') $table = 'reservations';
        elseif ($type == 'menu') $table = 'menu_items';
        
        if ($table) {
            $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) echo json_encode(['success' => true]);
            else echo json_encode(['success' => false]);
            $stmt->close();
        }
    }
    exit;
}

// Handle Menu Add/Edit (Standard Form Post)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'save_menu') {
    $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
    $category = htmlspecialchars(trim($_POST['category']), ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars(trim($_POST['price']), ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $image_path = htmlspecialchars(trim($_POST['existing_image'] ?? ''), ENT_QUOTES, 'UTF-8');

    // Secure Image Upload
    if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['dish_image']['tmp_name'];
        $fileName = $_FILES['dish_image']['name'];
        $fileSize = $_FILES['dish_image']['size'];
        $fileType = $_FILES['dish_image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = array('jpg', 'jpeg', 'png', 'webp');
        if (in_array($fileExtension, $allowedfileExtensions) && $fileSize < 2000000) {
            $newFileName = uniqid() . '.' . $fileExtension;
            $uploadFileDir = '../assets/img/dishes/';
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $image_path = 'assets/img/dishes/' . $newFileName;
            }
        }
    }
    
    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu_items SET name=?, category=?, price=?, description=?, image_path=?, is_featured=? WHERE id=?");
        $stmt->bind_param("sssssii", $name, $category, $price, $description, $image_path, $is_featured, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO menu_items (name, category, price, description, image_path, is_featured) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $name, $category, $price, $description, $image_path, $is_featured);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: index.php?page=menu");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

// Stats queries (Robust checking)
$today_res = $conn->query("SELECT COUNT(*) as c FROM reservations WHERE date = CURDATE()");
$today_count = ($today_res) ? ($today_res->fetch_assoc()['c'] ?? 0) : 0;

$pending_res = $conn->query("SELECT COUNT(*) as c FROM reservations WHERE status='pending'");
$pending_count = ($pending_res) ? ($pending_res->fetch_assoc()['c'] ?? 0) : 0;

$messages_res = $conn->query("SELECT COUNT(*) as c FROM contacts");
$messages_count = ($messages_res) ? ($messages_res->fetch_assoc()['c'] ?? 0) : 0;
$revenue = "284,500"; // Placeholder as requested

// Data Fetching
$reservations = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC LIMIT 10");
$schedule = $conn->query("SELECT * FROM reservations WHERE date = CURDATE() ORDER BY time ASC");
$messages = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 3");

// Percentage Calculations
$total_q = $conn->query("SELECT COUNT(*) as c FROM reservations");
$total_all = ($total_q) ? ($total_q->fetch_assoc()['c'] ?? 0) : 0;

$confirmed_q = $conn->query("SELECT COUNT(*) as c FROM reservations WHERE status='confirmed'");
$confirmed_all = ($confirmed_q) ? ($confirmed_q->fetch_assoc()['c'] ?? 0) : 0;

$pending_q = $conn->query("SELECT COUNT(*) as c FROM reservations WHERE status='pending'");
$pending_all = ($pending_q) ? ($pending_q->fetch_assoc()['c'] ?? 0) : 0;
$total_denom = max(1, $total_all);
$conf_pct = round(($confirmed_all / $total_denom) * 100);
$pend_pct = round(($pending_all / $total_denom) * 100);

function time_ago($timestamp) {
    $time_ago = strtotime($timestamp);
    $cur_time = time();
    $time_elapsed = $cur_time - $time_ago;
    $seconds = $time_elapsed;
    $minutes = round($time_elapsed / 60);
    $hours = round($time_elapsed / 3600);
    $days = round($time_elapsed / 86400);
    
    if ($seconds <= 60) return "Just now";
    else if ($minutes <= 60) return $minutes == 1 ? "1 min ago" : "$minutes mins ago";
    else if ($hours <= 24) return $hours == 1 ? "1 hr ago" : "$hours hrs ago";
    else return $days == 1 ? "Yesterday" : "$days days ago";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zafran | Admin Master Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #111113;
            --bg-sidebar: #1C1C1E;
            --bg-card: #2A2A2D;
            --accent-red: #FF4D4D;
            --accent-gold: #FFB830;
            --text-main: #F5F5F0;
            --text-muted: rgba(255, 255, 255, 0.35);
            --border: rgba(255, 255, 255, 0.08);
            --sidebar-width: 220px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-gold);
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            background-image: 
                radial-gradient(circle at 2px 2px, rgba(212, 168, 67, 0.05) 1px, transparent 0);
            background-size: 20px 20px;
        }

        .sidebar-logo {
            padding: 40px 25px;
            text-align: center;
        }

        .sidebar-logo h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--accent-gold);
            letter-spacing: 2px;
            font-weight: 600;
            line-height: 1;
        }

        .sidebar-logo span {
            display: block;
            font-family: 'Outfit', sans-serif;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 15px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 8px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .nav-link:hover {
            color: var(--text-main);
            background: rgba(255,255,255,0.03);
        }

        .nav-link.active {
            background: var(--accent-red);
            color: #fff;
            box-shadow: 0 4px 15px rgba(200, 80, 26, 0.3);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--bg-dark);
        }

        .user-info h4 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info p {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 30px;
            max-width: 1400px;
            width: 100%;
        }

        /* --- TOP BAR --- */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .page-title h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 600;
        }

        .page-title p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 2px;
        }

        .live-clock {
            background: var(--bg-card);
            border: 1px solid var(--border);
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 500;
            color: var(--accent-gold);
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .live-clock span:first-child {
            font-size: 1.2rem;
            font-family: 'Outfit', sans-serif;
            font-variant-numeric: tabular-nums;
        }

        .live-clock span:last-child {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* --- STATS ROW --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 168, 67, 0.3);
            box-shadow: var(--shadow);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--card-accent);
        }

        .stat-icon {
            font-size: 1.8rem;
            margin-bottom: 15px;
            display: block;
        }

        .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 600;
            color: var(--accent-gold);
            line-height: 1;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            background: rgba(200, 80, 26, 0.15);
            color: var(--accent-red);
        }

        /* --- TWO COLUMN LAYOUT --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 30px;
        }

        .panel {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .panel-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 600;
        }

        /* --- TABLE --- */
        .table-container {
            width: 100%;
            overflow-x: auto;
            max-height: 500px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px 15px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            background: var(--bg-card);
            z-index: 10;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            font-size: 0.9rem;
            transition: var(--transition);
        }

        tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        tr:nth-child(even) td {
            background: rgba(255,255,255,0.01);
        }

        .guest-name {
            font-weight: 600;
            color: var(--text-main);
        }

        .guest-phone {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: block;
        }

        .status-pill {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-pending { background: rgba(255, 184, 48, 0.15); color: #FFB830; }
        .status-confirmed { background: rgba(46, 204, 113, 0.15); color: #2ECC71; }
        .status-cancelled { background: rgba(255, 77, 77, 0.15); color: #FF4D4D; }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .btn-confirm {
            background: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
        }
        .btn-confirm:hover {
            background: #2ecc71;
            color: #fff;
        }

        .btn-cancel {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        .btn-cancel:hover {
            background: #e74c3c;
            color: #fff;
        }

        /* --- WIDGETS --- */
        .widget-stack {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .widget-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Schedule Widget */
        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .schedule-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px;
            border-radius: 12px;
            background: rgba(255,255,255,0.02);
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .schedule-item:hover {
            border-color: var(--border);
            background: rgba(255,255,255,0.04);
        }

        .time-mark {
            background: var(--accent-gold);
            color: var(--bg-dark);
            padding: 5px 10px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            min-width: 55px;
            text-align: center;
        }

        .guest-info h5 {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .guest-info span {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Quick Stats Chart */
        .chart-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 10px;
        }

        .bar-group {
            width: 100%;
        }

        .bar-label-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            margin-bottom: 6px;
        }

        .bar-track {
            height: 10px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1s ease-in-out;
        }

        /* Messages Widget */
        .message-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message-item {
            display: flex;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }

        .message-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .msg-avatar {
            width: 34px;
            height: 34px;
            background: var(--accent-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .msg-body {
            flex: 1;
        }

        .msg-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3px;
        }

        .msg-name {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .msg-time {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        .msg-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media (max-width: 1280px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h1>ZAFRAN</h1>
            <span>PREMIUM DINING</span>
        </div>

        <nav class="sidebar-nav">
            <a href="index.php?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                <i>📊</i> Dashboard
            </a>
            <a href="index.php?page=reservations" class="nav-link <?= $page == 'reservations' ? 'active' : '' ?>">
                <i>📅</i> Reservations
            </a>
            <a href="index.php?page=messages" class="nav-link <?= $page == 'messages' ? 'active' : '' ?>">
                <i>✉</i> Messages
            </a>
            <a href="index.php?page=menu" class="nav-link <?= $page == 'menu' ? 'active' : '' ?>">
                <i>📜</i> Menu Management
            </a>
            <div style="margin-top: 20px; padding: 0 18px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted);">
                System
            </div>
            <a href="logout.php" class="nav-link">
                <i>🚪</i> Logout
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">AD</div>
                <div class="user-info">
                    <h4>Administrator</h4>
                    <p>Super Admin</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        
        <!-- TOP BAR -->
        <header class="top-bar">
            <div class="page-title">
                <h2>Dashboard</h2>
                <p>Overview and real-time statistics</p>
            </div>
            <div class="live-clock">
                <span id="time-now">00:00:00</span>
                <span id="date-now">Friday, 24 April</span>
            </div>
        </header>

        <?php if ($page == 'dashboard'): ?>
            <!-- STATS -->
            <section class="stats-grid">
                <div class="stat-card" style="--card-accent: var(--accent-gold);">
                    <span class="stat-icon">🗓️</span>
                    <div class="stat-value"><?= $today_count ?></div>
                    <div class="stat-label">Today's Reservations</div>
                </div>
                <div class="stat-card" style="--card-accent: var(--accent-red);">
                    <span class="stat-icon">⏳</span>
                    <div class="stat-value"><?= $pending_count ?></div>
                    <div class="stat-label">Pending Approval</div>
                    <?php if($pending_count > 0): ?>
                        <span class="stat-badge">Action Needed</span>
                    <?php endif; ?>
                </div>
                <div class="stat-card" style="--card-accent: #2ecc71;">
                    <span class="stat-icon">✉️</span>
                    <div class="stat-value"><?= $messages_count ?></div>
                    <div class="stat-label">Total Messages</div>
                </div>
                <div class="stat-card" style="--card-accent: var(--accent-gold);">
                    <span class="stat-icon">💰</span>
                    <div class="stat-value" style="font-size: 2rem;">Rs. <?= $revenue ?></div>
                    <div class="stat-label">Est. Weekly Revenue</div>
                    <span class="stat-badge" style="background: rgba(46, 204, 113, 0.15); color: #2ecc71;">+12%</span>
                </div>
            </section>

            <!-- MAIN GRID -->
            <div class="dashboard-grid">
                
                <!-- LEFT COLUMN: RESERVATIONS -->
                <div class="panel">
                    <div class="panel-header">
                        <h3>Recent Reservations</h3>
                        <a href="?page=reservations" style="color: var(--accent-gold); font-size: 0.8rem; text-decoration: none;">View All →</a>
                    </div>
                    <div class="table-container">
                        <table>
                                <thead>
                                    <tr>
                                        <th>Guest</th>
                                        <th>Date/Time</th>
                                        <th>Guests</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    while($row = $reservations->fetch_assoc()): 
                                    ?>
                                    <tr id="res-row-<?= $row['id'] ?>">
                                        <td>
                                            <span class="guest-name"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="guest-phone"><?= htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 500;"><?= date('M d, Y', strtotime($row['date'])) ?></div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted);"><?= date('h:i A', strtotime($row['time'])) ?></div>
                                        </td>
                                        <td style="font-weight: 600; text-align: center;"><?= htmlspecialchars($row['guests'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="status-pill status-<?= $row['status'] ?>">
                                                <?= ucfirst(htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8')) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                <button onclick="updateResStatus(<?= $row['id'] ?>, 'confirmed')" class="btn-icon btn-confirm" title="Confirm">✓</button>
                                                <button onclick="updateResStatus(<?= $row['id'] ?>, 'cancelled')" class="btn-icon btn-cancel" title="Cancel">✗</button>
                                                <?php 
                                                $phone = preg_replace('/[^0-9]/', '', $row['phone']);
                                                if (strpos($phone, '0') === 0) { $phone = '92' . substr($phone, 1); }
                                                elseif (strpos($phone, '92') !== 0) { $phone = '92' . $phone; }
                                                $wa_msg = "Hello " . $row['name'] . "! Your reservation at Zafran for " . date('M d', strtotime($row['date'])) . " at " . date('h:i A', strtotime($row['time'])) . " has been CONFIRMED. See you soon!";
                                                $wa_url = "https://api.whatsapp.com/send?phone=" . $phone . "&text=" . urlencode($wa_msg);
                                                ?>
                                                <a href="<?= $wa_url ?>" target="_blank" class="btn-icon" style="background: rgba(37, 211, 102, 0.15); color: #25D366;" title="Send WhatsApp Confirmation">💬</a>
                                                <button onclick="deleteItem(<?= $row['id'] ?>, 'res')" class="btn-icon" style="background: rgba(255,255,255,0.05);" title="Delete">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                        </table>
                    </div>
                </div>

                <!-- RIGHT COLUMN: WIDGETS -->
                <div class="widget-stack">
                    <div class="panel">
                        <h4 class="widget-title">📅 Today's Schedule</h4>
                        <div class="schedule-list">
                            <?php while($s = $schedule->fetch_assoc()): ?>
                            <div class="schedule-item">
                                <div class="time-mark"><?= date('h:i A', strtotime($s['time'])) ?></div>
                                <div class="guest-info">
                                    <h5><?= htmlspecialchars($s['name']) ?></h5>
                                    <span><?= $s['guests'] ?> Persons</span>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="panel">
                        <h4 class="widget-title">📊 Quick Stats</h4>
                        <div class="chart-container">
                            <div class="bar-group">
                                <div class="bar-label-row"><span>Confirmed</span><span><?= $confirmed_all ?> (<?= $conf_pct ?>%)</span></div>
                                <div class="bar-track"><div class="bar-fill" style="width: <?= $conf_pct ?>%; background: #2ecc71;"></div></div>
                            </div>
                            <div class="bar-group">
                                <div class="bar-label-row"><span>Pending</span><span><?= $pending_all ?> (<?= $pend_pct ?>%)</span></div>
                                <div class="bar-track"><div class="bar-fill" style="width: <?= $pend_pct ?>%; background: var(--accent-gold);"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page == 'reservations'): ?>
            <!-- RESERVATIONS PAGE -->
            <div class="panel">
                <div class="panel-header">
                    <h3>All Reservations</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Email</th>
                                <th>Date/Time</th>
                                <th>Guests</th>
                                <th>Special Requests</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $all_res = $conn->query("SELECT * FROM reservations ORDER BY date DESC, time DESC");
                            while($row = $all_res->fetch_assoc()): 
                            ?>
                            <tr id="res-row-all-<?= $row['id'] ?>">
                                <td>
                                    <div class="guest-name"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="guest-phone"><?= htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td style="font-size: 0.85rem; color: var(--text-muted);">
                                    <?= $row['email'] ? htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') : '—' ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($row['date'])) ?> at <?= date('h:i A', strtotime($row['time'])) ?></td>
                                <td style="text-align: center; font-weight: 600;"><?= htmlspecialchars($row['guests'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td style="max-width: 200px; font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8') ?: '—' ?></td>
                                <td><span class="status-pill status-<?= $row['status'] ?>"><?= ucfirst(htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8')) ?></span></td>
                                <td>
                                    <div class="actions">
                                        <button onclick="updateResStatus(<?= $row['id'] ?>, 'confirmed')" class="btn-icon btn-confirm" title="Confirm">✓</button>
                                        <button onclick="updateResStatus(<?= $row['id'] ?>, 'cancelled')" class="btn-icon btn-cancel" title="Cancel">✗</button>
                                        <?php 
                                        $phone = preg_replace('/[^0-9]/', '', $row['phone']);
                                        if (strpos($phone, '0') === 0) { $phone = '92' . substr($phone, 1); }
                                        elseif (strpos($phone, '92') !== 0) { $phone = '92' . $phone; }
                                        $wa_msg = "Hello " . $row['name'] . "! Your reservation at Zafran for " . date('M d', strtotime($row['date'])) . " at " . date('h:i A', strtotime($row['time'])) . " has been CONFIRMED. See you soon!";
                                        $wa_url = "https://api.whatsapp.com/send?phone=" . $phone . "&text=" . urlencode($wa_msg);
                                        ?>
                                        <a href="<?= $wa_url ?>" target="_blank" class="btn-icon" style="background: rgba(37, 211, 102, 0.15); color: #25D366;" title="Send WhatsApp Confirmation">💬</a>
                                        <button onclick="deleteItem(<?= $row['id'] ?>, 'res')" class="btn-icon" style="background: rgba(255,255,255,0.05);" title="Delete">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page == 'messages'): ?>
            <!-- MESSAGES PAGE -->
            <div class="panel">
                <div class="panel-header">
                    <h3>Contact Messages</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $all_msg = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
                            while($row = $all_msg->fetch_assoc()): 
                            ?>
                            <tr id="msg-row-<?= $row['id'] ?>">
                                <td style="font-size: 0.8rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <div class="guest-name"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="guest-phone"><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td style="font-weight: 500;"><?= htmlspecialchars($row['subject'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td style="max-width: 300px; font-size: 0.85rem; color: var(--text-muted);"><?= htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <button onclick="deleteItem(<?= $row['id'] ?>, 'msg')" class="btn-icon" style="background: rgba(255,255,255,0.05);" title="Delete">🗑️</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php elseif ($page == 'menu'): ?>
            <!-- MENU MANAGEMENT PAGE -->
            <div class="panel" style="margin-bottom: 2rem;">
                <div class="panel-header">
                    <h3><?= isset($_GET['edit']) ? 'Edit Dish' : 'Add New Dish' ?></h3>
                </div>
                <?php 
                $edit_item = ['id'=>'', 'name'=>'', 'category'=>'starters', 'price'=>'', 'description'=>'', 'image_path'=>'', 'is_featured'=>0];
                if (isset($_GET['edit'])) {
                    $eid = (int)$_GET['edit'];
                    $edit_item = $conn->query("SELECT * FROM menu_items WHERE id=$eid")->fetch_assoc();
                }
                ?>
                <form method="POST" enctype="multipart/form-data" style="padding: 1.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <input type="hidden" name="action" value="save_menu">
                    <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                    <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_item['image_path'], ENT_QUOTES, 'UTF-8') ?>">
                    
                    <div class="form-group">
                        <label>Dish Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($edit_item['name'], ENT_QUOTES, 'UTF-8') ?>" required placeholder="e.g. Saffron Lamb Karahi" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: white; padding: 12px; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: white; padding: 12px; border-radius: 8px;">
                            <option value="starters" <?= $edit_item['category'] == 'starters' ? 'selected' : '' ?>>Starters</option>
                            <option value="mains" <?= $edit_item['category'] == 'mains' ? 'selected' : '' ?>>Main Course</option>
                            <option value="grills" <?= $edit_item['category'] == 'grills' ? 'selected' : '' ?>>Grills</option>
                            <option value="rice" <?= $edit_item['category'] == 'rice' ? 'selected' : '' ?>>Rice & Biryani</option>
                            <option value="desserts" <?= $edit_item['category'] == 'desserts' ? 'selected' : '' ?>>Desserts</option>
                            <option value="drinks" <?= $edit_item['category'] == 'drinks' ? 'selected' : '' ?>>Drinks</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="text" name="price" value="<?= htmlspecialchars($edit_item['price'], ENT_QUOTES, 'UTF-8') ?>" required placeholder="Rs. 2,800" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: white; padding: 12px; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label>Dish Image (Max 2MB)</label>
                        <input type="file" name="dish_image" accept="image/png, image/jpeg, image/jpg, image/webp" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: white; padding: 8px; border-radius: 8px; font-size: 0.8rem;">
                        <?php if ($edit_item['image_path']): ?>
                            <small style="color: var(--text-muted); margin-top: 5px; display: block;">Current: <?= basename($edit_item['image_path']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Description</label>
                        <textarea name="description" rows="3" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: white; padding: 12px; border-radius: 8px;"><?= htmlspecialchars($edit_item['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div style="grid-column: span 2; display: flex; align-items: center; gap: 10px;">
                        <input type="checkbox" name="is_featured" id="is_feat" <?= $edit_item['is_featured'] ? 'checked' : '' ?>>
                        <label for="is_feat" style="margin: 0; cursor: pointer;">Feature on Homepage</label>
                    </div>
                    <div style="grid-column: span 2;">
                        <button type="submit" style="padding: 12px 30px; background: var(--accent-red); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Save Dish</button>
                        <?php if(isset($_GET['edit'])): ?>
                            <a href="?page=menu" style="margin-left: 15px; color: var(--text-muted); text-decoration: none;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Current Menu</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Img</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php 
                             $all_items = $conn->query("SELECT * FROM menu_items ORDER BY category, name");
                             while($row = $all_items->fetch_assoc()): 
                             ?>
                             <tr id="menu-row-<?= $row['id'] ?>">
                                 <td><img src="../<?= htmlspecialchars($row['image_path'], ENT_QUOTES, 'UTF-8') ?>" style="width: 40px; height: 40px; border-radius: 6px; object-fit: cover;"></td>
                                 <td class="guest-name"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                 <td style="text-transform: capitalize;"><?= htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                 <td style="color: var(--accent-gold); font-weight: 600;"><?= htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8') ?></td>
                                 <td><?= $row['is_featured'] ? '✅' : '❌' ?></td>
                                 <td>
                                     <div class="actions">
                                         <a href="?page=menu&edit=<?= $row['id'] ?>" class="btn-icon" style="background: rgba(46, 204, 113, 0.15); color: #2ECC71;" title="Edit">✏️</a>
                                         <button onclick="deleteItem(<?= $row['id'] ?>, 'menu')" class="btn-icon" style="background: rgba(255, 77, 77, 0.15); color: #FF4D4D;" title="Delete">🗑️</button>
                                     </div>
                                 </td>
                             </tr>
                             <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <script>
        function updateTime() {
            const timeEl = document.getElementById('time-now');
            const dateEl = document.getElementById('date-now');
            const now = new Date();
            let h = now.getHours();
            let m = now.getMinutes();
            let s = now.getSeconds();
            let ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            m = m < 10 ? '0' + m : m;
            s = s < 10 ? '0' + s : s;
            timeEl.innerText = `${h}:${m}:${s} ${ampm}`;
            dateEl.innerText = now.toLocaleDateString('en-US', { weekday: 'long', day: 'numeric', month: 'long' });
        }

        async function updateResStatus(id, status) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('status', status);
            formData.append('action', 'update_status');
            
            try {
                const res = await fetch('index.php?ajax_action=1', { method: 'POST', body: formData });
                const result = await res.json();
                if (result.success) {
                    const rows = document.querySelectorAll(`#res-row-${id}, #res-row-all-${id}`);
                    rows.forEach(row => {
                        const pill = row.querySelector('.status-pill');
                        pill.className = `status-pill status-${status}`;
                        pill.innerText = status.charAt(0).toUpperCase() + status.slice(1);
                    });
                }
            } catch (e) { alert('Action failed'); }
        }

        async function deleteItem(id, type) {
            if (!confirm(`Are you sure you want to delete this ${type === 'res' ? 'reservation' : type === 'menu' ? 'dish' : 'message'}?`)) return;
            
            const formData = new FormData();
            formData.append('id', id);
            formData.append('type', type);
            formData.append('action', 'delete');
            
            try {
                const res = await fetch('index.php?ajax_action=1', { method: 'POST', body: formData });
                const result = await res.json();
                if (result.success) {
                    const rows = document.querySelectorAll(`#res-row-${id}, #res-row-all-${id}, #menu-row-${id}, #msg-row-${id}`);
                    rows.forEach(r => r.style.opacity = '0');
                    setTimeout(() => rows.forEach(r => r.remove()), 300);
                }
            } catch (e) { alert('Delete failed'); }
        }

        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>
