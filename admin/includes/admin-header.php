<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? ($_SESSION['user_role'] ?? '');
if (!isset($_SESSION['user_id']) || $role !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$admin_page = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body.admin-body {
        background: linear-gradient(135deg, #0f2027 0%, #1c3542 55%, #132833 100%);
        color: #ffffff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }
    .adm-navbar {
        background: #ffffff;
        padding: 10px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        position: sticky;
        top: 0;
        z-index: 1000;
        flex-wrap: wrap;
        gap: 15px;
    }
    .adm-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }
    .adm-brand img {
        height: 58px;
        width: auto;
    }
    .adm-badge {
        background: #e63946;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .adm-links {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .adm-links a {
        color: #123456;
        text-decoration: none;
        font-weight: 700;
        font-size: 14.5px;
        padding: 8px 14px;
        border-radius: 8px;
        transition: 0.25s;
    }
    .adm-links a:hover, .adm-links a.active {
        background: #123456;
        color: #ffffff;
    }
    .adm-links a.btn-site {
        background: #f1f5f9;
        color: #123456;
        border: 1px solid #cbd5e1;
    }
    .adm-links a.btn-out {
        background: #e63946;
        color: #ffffff;
    }
    .adm-container {
        max-width: 1280px;
        margin: 35px auto;
        padding: 0 20px 50px;
    }
</style>

<header class="adm-navbar">
    <a href="index.php" class="adm-brand">
        <img src="../assets/images/logo.png" alt="GM Cargo Logo">
        <span class="adm-badge">Admin Control</span>
    </a>

    <nav class="adm-links">
        <a href="index.php" class="<?= $admin_page == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Overview
        </a>
        <a href="requests.php" class="<?= $admin_page == 'requests.php' ? 'active' : '' ?>">
            <i class="fas fa-boxes"></i> Manage Requests & Cargo
        </a>
        <a href="users.php" class="<?= $admin_page == 'users.php' ? 'active' : '' ?>">
            <i class="fas fa-users-cog"></i> Users
        </a>
        <a href="../dashboard.php" class="btn-site">
            <i class="fas fa-external-link-alt"></i> User View
        </a>
        <a href="../logout.php" class="btn-out">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</header>