<?php
// Start Session only if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL
$base_url = "/project_GM_cargo";

// Language System
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] === 'bn') ? 'bn' : 'en';
}
$current_lang = $_SESSION['lang'] ?? 'en';

$lang_file = __DIR__ . "/lang/{$current_lang}.php";
$lang = file_exists($lang_file) ? require $lang_file : [];

// Translation Function
if (!function_exists('t')) {
    function t($key) {
        global $lang;
        return $lang[$key] ?? $key;
    }
}

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: " . $base_url . "/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | GM Cargo</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Style -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    
    <!-- Dashboard Style -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/dashboard.css">
</head>
<body class="dash-body">

    <header class="dash-header">
        <!-- Logo -->
        <div class="logo">
            <a href="<?php echo $base_url; ?>/dashboard.php">
                <img src="<?php echo $base_url; ?>/assets/images/logo.png" alt="GM Cargo Logo">
            </a>
        </div>

        <!-- Main Menu -->
        <div class="main-menu">
            <a href="<?php echo $base_url; ?>/index.php">Home</a>
            <a href="<?php echo $base_url; ?>/about.php">About</a>
            <a href="<?php echo $base_url; ?>/services.php">Services</a>
            <a href="<?php echo $base_url; ?>/tracking.php">Tracking</a>
            <a href="<?php echo $base_url; ?>/contact.php">Contact</a>
        </div>

        <!-- User Nav -->
        <div class="user-nav">
            <a href="?lang=en" style="color: <?php echo $current_lang == 'en' ? '#f1c40f' : '#fff'; ?>;">EN</a> | 
            <a href="?lang=bn" style="color: <?php echo $current_lang == 'bn' ? '#f1c40f' : '#fff'; ?>;">বাংলা</a>
            
            <span class="user-name" style="margin-left: 10px;">
                👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
            </span>
            
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="<?php echo $base_url; ?>/admin/index.php" class="btn-admin">Admin Panel</a>
            <?php endif; ?>
            
            <a href="<?php echo $base_url; ?>/logout.php" class="btn-logout">Logout</a>
        </div>
    </header>