<?php

$message = "";

require_once "classes/Database.php";
require_once "classes/User.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $db = new Database();
    $user = new User($db);

    $message = $user->register(
        $name,
        $email,
        $password
    );

    // Redirect to OTP verification page
    if (strpos($message, "Registration successful!") === 0) {

        header(
            "Location: verify-email.php?email=" . urlencode($email)
        );

        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account - GM Cargo</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <section class="register-section">

        <!-- Company Logo -->
        <div style="text-align:center; margin-bottom:20px;">

            <img
                src="assets/images/llogo.png"
                alt="GM Cargo Logo"
                style="width:160px; max-width:100%;"
            >

        </div>

        <h2>Create Account</h2>

        <p style="color:#666; margin-bottom:20px;">
            Join GM Cargo & Logistics
        </p>

        <?php if (!empty($message)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form id="registerForm" method="POST" action="">

            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                required
            >

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password"
                required
            >

            <label for="confirmPassword">Confirm Password</label>

            <input
                type="password"
                id="confirmPassword"
                placeholder="Confirm your password"
                required
            >

            <button type="submit">
                Create Account
            </button>

            <p id="message"></p>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

        <p>
            <a href="index.php">← Back to Home</a>
        </p>

    </section>

    <script src="assets/js/script.js"></script>

</body>

</html>