<?php
require_once 'config/db.php';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zafran Restaurant</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Outfit:wght@300;400;500&display=swap"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css?v=1.1">
</head>

<body class="<?= $current == 'index.php' ? 'preloader-active' : '' ?>">
    <?php if ($current == 'index.php'): ?>
    <!-- PRELOADER -->
    <div id="preloader">
        <div id="lottie-cooking"></div>
    </div>
    <?php endif; ?>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="assets/img/logo.png" alt="Zafran Logo">
                <span>Zaf</span>ran
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="<?= $current == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="menu.php" class="<?= $current == 'menu.php' ? 'active' : '' ?>">Menu</a></li>
                <li><a href="about.php" class="<?= $current == 'about.php' ? 'active' : '' ?>">Our Story</a></li>
                <li><a href="contact.php" class="<?= $current == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
            </ul>
            <a href="reservation.php" class="btn-nav">Reserve a Table</a>
            <button class="hamburger" id="hamburger">&#9776;</button>
        </div>
    </nav>

    <?php include 'includes/reservation_modal.php'; ?>