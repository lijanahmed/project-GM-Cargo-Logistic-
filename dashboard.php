<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// অ্যাডমিন হলে কাস্টমার ড্যাশবোর্ড স্কিপ করে সরাসরি Admin Panel-এ পাঠাবে
$role = $_SESSION['role'] ?? ($_SESSION['user_role'] ?? 'customer');
if ($role === 'admin') {
    header("Location: admin/index.php");
    exit();
}

require_once 'config/constants.php';
$services = require 'config/services.php';
$current_lang = $_SESSION['lang'] ?? 'en';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — GM Cargo & Logistics</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/3d-style.css">
</head>
<body class="dash-body">

    <?php require_once 'header.php'; ?>

    <div class="dash-container">
        <h2 style="color: #f1c40f; margin-bottom: 25px; font-size: 26px;">
            <?php echo function_exists('t') ? t('choose_service') : 'Choose Service'; ?>
        </h2>

        <!-- Service Cards -->
        <div class="service-grid">
            <?php foreach ($services as $key => $service): ?>
                <?php 
                    $link = ($key === 'logistics') ? "logistics-booking.php" : "submit-request.php?service=" . urlencode($key);
                ?>
                <a href="<?php echo $link; ?>" class="s-card">
                    <span class="s-icon"><?php echo $service['icon']; ?></span>
                    <div class="s-title"><?php echo $service['title'][$current_lang] ?? $service['title']['en']; ?></div>
                    <div class="s-desc"><?php echo $service['desc'][$current_lang] ?? $service['desc']['en']; ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>