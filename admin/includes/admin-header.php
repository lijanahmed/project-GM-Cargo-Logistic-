<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = "/project_GM_cargo";

// Admin Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: " . $base_url . "/login.php");
    exit();
}

// Language System
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] === 'bn') ? 'bn' : 'en';
}
$current_lang = $_SESSION['lang'] ?? 'en';
$lang_file = __DIR__ . "/../../lang/{$current_lang}.php";
$lang = file_exists($lang_file) ? require $lang_file : [];
function t($key) {
    global $lang;
    return $lang[$key] ?? $key;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | GM Cargo</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/dashboard.css">
    <style>
        .admin-header { background: #1a1a2e; color: white; display: flex; justify-content: space-between; padding: 15px 5%; align-items: center; }
        .admin-header a { color: #fff; text-decoration: none; margin-left: 15px; }
        .admin-header a:hover { color: #e63946; }
        .admin-nav { display: flex; gap: 10px; }
        .admin-nav .active { background: #e63946; padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body class="dash-body">

    <header class="admin-header">
        <div class="logo" style="font-weight: bold; font-size: 20px; color: #e63946;">
            GM CARGO <span style="color: white; font-size: 14px;">| Admin</span>
        </div>
        
        <div class="admin-nav">
            <a href="<?php echo $base_url; ?>/admin/index.php">📊 Dashboard</a>
            <a href="<?php echo $base_url; ?>/admin/requests.php">📋 All Requests</a>
            <a href="<?php echo $base_url; ?>/dashboard.php">👤 Customer View</a>
            <a href="?lang=en">EN</a> | <a href="?lang=bn">বাংলা</a>
            <a href="<?php echo $base_url; ?>/logout.php" style="background: #e63946; padding: 5px 10px; border-radius: 4px;">Logout</a>
        </div>
    </header>