<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = "/project_GM_cargo";

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] === 'bn') ? 'bn' : 'en';
}
$current_lang = $_SESSION['lang'] ?? 'en';

$lang_file = __DIR__ . "/lang/{$current_lang}.php";
$lang = file_exists($lang_file) ? require $lang_file : [];

function t($key) {
    global $lang;
    return $lang[$key] ?? $key;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | GM Cargo</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/dashboard.css">
</head>
<body class="dash-body">

    <header class="dash-header">
        <div class="logo">
            <a href="<?php echo $base_url; ?>/dashboard.php">
                <img src="<?php echo $base_url; ?>/assets/images/logo.png" alt="GM Cargo Logo">
            </a>
        </div>

        <div class="user-nav">
            <a href="?lang=en" style="color: <?php echo $current_lang == 'en' ? '#f1c40f' : '#fff'; ?>;">EN</a> | 
            <a href="?lang=bn" style="color: <?php echo $current_lang == 'bn' ? '#f1c40f' : '#fff'; ?>;">বাংলা</a>
            
            <span class="user-name">
                👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="<?php echo $base_url; ?>/admin/index.php" class="btn-admin">Admin Panel</a>
            <?php endif; ?>
            
            <a href="<?php echo $base_url; ?>/logout.php" class="btn-logout"><?php echo t('logout'); ?></a>
        </div>
    </header>