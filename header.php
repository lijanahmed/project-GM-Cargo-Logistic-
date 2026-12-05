<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_lang = $_SESSION['lang'] ?? 'en';
$lang = $current_lang;

$langFile = __DIR__ . '/lang/' . $current_lang . '.php';
if (file_exists($langFile)) {
    require_once $langFile;
}

if (!function_exists('t')) {
    function t($key) {
        global $translations;
        return $translations[$key] ?? ucwords(str_replace('_', ' ', $key));
    }
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* --- Universal GM Cargo White Header --- */
    .gm-header, .gm-header * {
        box-sizing: border-box;
    }

    .gm-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        max-width: 100vw;
        z-index: 1000;
        background: #ffffff !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 8px 4% !important;
        min-height: 85px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .gm-header .logo {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .gm-header .logo img {
        height: 75px !important;
        width: auto !important;
        max-width: 220px !important;
        object-fit: contain;
        display: block;
        transform: none !important;
    }

    .gm-nav {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-shrink: 0;
    }

    .gm-nav > a {
        color: #123456;
        text-decoration: none;
        font-weight: 600;
        font-size: 15.5px;
        transition: 0.3s;
        white-space: nowrap;
    }

    .gm-nav > a:hover,
    .gm-nav > a.active {
        color: #e63946;
    }

    /* --- Person Account Dropdown --- */
    .account-menu {
        position: relative;
        display: inline-block;
        flex-shrink: 0;
    }

    .account-trigger {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f0f4f8;
        color: #123456;
        border: 1px solid #d5e0ea;
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 14.5px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        white-space: nowrap;
    }

    .account-trigger:hover {
        background: #123456;
        color: #ffffff;
    }

    .account-trigger i.fa-user-circle {
        font-size: 20px;
        color: #e63946;
    }

    .account-trigger:hover i.fa-user-circle {
        color: #f1c40f;
    }

    .account-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        background: #ffffff;
        min-width: 210px;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
        border: 1px solid #e6ecf2;
        overflow: hidden;
        z-index: 1050;
    }

    .account-dropdown.show { display: block; }

    .dropdown-header {
        padding: 12px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
        font-size: 13px;
        color: #64748b;
    }

    .dropdown-header strong {
        display: block;
        color: #123456;
        font-size: 15px;
    }

    .account-dropdown a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        color: #123456;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .account-dropdown a:hover {
        background: #f1f5f9;
        color: #e63946;
    }

    .account-dropdown a.logout-link {
        color: #e63946;
        border-top: 1px solid #edf2f7;
    }

    .gm-mobile-btn {
        display: none;
        font-size: 28px;
        color: #123456;
        cursor: pointer;
        margin-left: auto;
        padding: 8px 12px;
    }

    .gm-header-spacer { height: 92px; }

    @media (max-width: 992px) {
        .gm-header { padding: 10px 5% !important; }
        .gm-header .logo img { height: 68px !important; }
        .gm-mobile-btn { display: flex; align-items: center; }
        .gm-nav {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: #ffffff;
            flex-direction: column;
            align-items: flex-start;
            padding: 15px 6%;
            gap: 0;
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.18);
            display: none;
        }
        .gm-nav.active { display: flex; }
        .gm-nav > a {
            width: 100%;
            padding: 13px 0;
            border-bottom: 1px solid #eee;
        }
        .account-menu { width: 100%; padding: 12px 0; }
        .account-trigger { width: 100%; justify-content: space-between; }
        .account-dropdown {
            position: static;
            box-shadow: none;
            border: 1px solid #eee;
            margin-top: 8px;
        }
    }
</style>

<header class="gm-header">
    <div class="logo">
        <a href="index.php"><img src="assets/images/logo.png" alt="GM Cargo Logo"></a>
    </div>

    <div class="gm-mobile-btn" onclick="toggleGmMenu()">
        <i class="fas fa-bars"></i>
    </div>

    <nav class="gm-nav" id="gmMainNav">
        <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About</a>
        <a href="services.php" class="<?= $current_page == 'services.php' ? 'active' : '' ?>">Services</a>
        <a href="tracking.php" class="<?= $current_page == 'tracking.php' ? 'active' : '' ?>">Tracking</a>
        <a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a>

        <div class="account-menu">
            <button type="button" class="account-trigger" onclick="toggleAccountMenu(event)">
                <i class="fas fa-user-circle"></i>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <?php else: ?>
                    <span>Account</span>
                <?php endif; ?>
                <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
            </button>

            <div class="account-dropdown" id="gmAccountDropdown">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown-header">
                        Signed in as
                        <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                    </div>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin/index.php" style="color:#e63946;"><i class="fas fa-user-shield"></i> Admin Panel</a>
                    <?php endif; ?>
                    <a href="profile.php"><i class="fas fa-id-card"></i> My Profile</a>
                    <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<div class="gm-header-spacer"></div>

<script>
function toggleGmMenu() {
    document.getElementById('gmMainNav').classList.toggle('active');
}

function toggleAccountMenu(e) {
    e.stopPropagation();
    document.getElementById('gmAccountDropdown').classList.toggle('show');
}

document.addEventListener('click', function() {
    const dropdown = document.getElementById('gmAccountDropdown');
    if (dropdown) dropdown.classList.remove('show');
});
</script>