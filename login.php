<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'classes/Database.php';
require_once 'classes/User.php';

// ইতিমধ্যে লগইন করা থাকলে রোল অনুযায়ী সরাসরি সঠিক প্যানেলে পাঠাবে
if (isset($_SESSION['user_id'])) {
    $currentRole = $_SESSION['role'] ?? ($_SESSION['user_role'] ?? 'customer');
    if ($currentRole === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $db = new Database();
        $userObj = new User($db);
        $user = $userObj->login($email, $password);

        if (is_array($user) && isset($user['id'])) {
            $role = $user['role'] ?? 'customer';
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role']       = $role;
            $_SESSION['user_role']  = $role;

            // অ্যাডমিন হলে সরাসরি Admin Panel-এ নিয়ে যাবে
            if ($role === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid email, password, or your account is not verified yet.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — GM Cargo & Logistics</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #162e3a 0%, #1f4050 55%, #183442 100%);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 40px 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        }
        .login-card h1 {
            color: #f1c40f;
            font-size: 28px;
            margin-bottom: 8px;
            text-align: center;
        }
        .login-card p.sub {
            color: #cfdbe2;
            font-size: 14px;
            text-align: center;
            margin-bottom: 28px;
        }
        .error-alert {
            background: rgba(230, 57, 70, 0.2);
            border: 1px solid #e63946;
            color: #ffb3b8;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }
        .input-group { margin-bottom: 20px; }
        .input-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #f1c40f;
            margin-bottom: 8px;
        }
        .input-group input {
            width: 100%;
            padding: 13px 15px;
            background: rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            color: #fff;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }
        .input-group input:focus {
            border-color: #f1c40f;
            background: rgba(0, 0, 0, 0.4);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #e63946;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }
        .btn-login:hover {
            background: #ff4757;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(230, 57, 70, 0.4);
        }
        .login-footer-links {
            margin-top: 22px;
            text-align: center;
            font-size: 14px;
            color: #cfdbe2;
        }
        .login-footer-links a {
            color: #f1c40f;
            text-decoration: none;
            font-weight: 600;
        }
        .login-footer-links a:hover { text-decoration: underline; }
        footer {
            background: #0d1d26;
            text-align: center;
            padding: 20px;
            color: #9cb0bc;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <?php include_once 'header.php'; ?>

    <section class="login-section">
        <div class="login-card">
            <h1><i class="fas fa-user-lock"></i> Welcome Back</h1>
            <p class="sub">Sign in to manage your cargo shipments & requests</p>

            <?php if (!empty($error)): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login Now
                </button>
            </form>

            <div class="login-footer-links">
                Don't have an account? <a href="register.php">Create Account</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 GM Cargo & Logistics. All Rights Reserved.</p>
    </footer>

</body>
</html>