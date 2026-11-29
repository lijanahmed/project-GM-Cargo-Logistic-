<?php

session_start();

$message = "";
$successMessage = "";

if (isset($_GET['verified']) && $_GET['verified'] == 1) {
    $successMessage = "Your email has been successfully verified! You can now log in.";
}

require_once "classes/Database.php";
require_once "classes/User.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $db = new Database();
    $user = new User($db);

    $loginUser = $user->login($email, $password);

    if ($loginUser) {

        $_SESSION['user_id'] = $loginUser['id'];
        $_SESSION['user_name'] = $loginUser['name'];
        $_SESSION['user_role'] = $loginUser['role'];

        header("Location: index.php");
        exit();

    } else {
        $message = "Invalid Email or Password!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Login - GM Cargo</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <section class="register-section">

        <div style="text-align:center; margin-bottom:20px;">
            <img src="assets/images/logo.png"
                 alt="GM Cargo Logo"
                 style="width:160px; max-width:100%;">
        </div>

        <h2>Welcome Back!</h2>

        <p style="color:#666; margin-bottom:20px;">
            Login to your GM Cargo account
        </p>

        <?php if (!empty($successMessage)): ?>
            <div class="success-message">
                ✓ <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login to Account</button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

        <p>
            <a href="index.php">← Back to Home</a>
        </p>

    </section>

</body>
</html>