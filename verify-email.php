<?php

require_once "classes/Database.php";
require_once "classes/Mail.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $otp = trim($_POST["otp"]);

    $db = new Database();
    $conn = $db->connection;

    // Check OTP and expiry time
    $stmt = $conn->prepare(
        "SELECT id, name FROM users
         WHERE email = ?
         AND verification_code = ?
         AND verification_expires > NOW()
         AND is_verified = 0"
    );

    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify account
        $update = $conn->prepare(
            "UPDATE users
             SET is_verified = 1,
                 verification_code = NULL,
                 verification_expires = NULL
             WHERE id = ?"
        );

        $update->bind_param("i", $user["id"]);

        if ($update->execute()) {

            // Send Welcome Email
            $mail = new Mail();

            $mail->sendWelcomeEmail(
                $email,
                $user["name"]
            );

            header("Location: login.php?verified=1");
            exit;

        } else {

            $message = "Verification failed. Please try again.";

        }

    } else {

        $message = "Invalid or expired OTP!";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verify Email - GM Cargo</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <section class="register-section">

        <!-- Company Logo -->
        <div style="text-align:center; margin-bottom:20px;">

            <img
                src="assets/images/gm-logo.png"
                alt="GM Cargo Logo"
                style="width:160px; max-width:100%;"
            >

        </div>

        <h2>Verify Your Email</h2>

        <p style="color:#666; margin-bottom:20px;">
            We've sent a 6-digit verification code to your email address.
        </p>

        <?php if (!empty($message)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($_GET['email'] ?? $_POST['email'] ?? ''); ?>"
                required
            >

            <label>Verification Code</label>

            <input
                type="text"
                name="otp"
                maxlength="6"
                pattern="[0-9]{6}"
                inputmode="numeric"
                placeholder="Enter 6-digit OTP"
                required
            >

            <p style="font-size:13px; color:#777; margin-top:10px;">
                Your verification code expires after 5 minutes.
            </p>

            <button type="submit">
                Verify My Account
            </button>

        </form>

        <p>
            Already verified?
            <a href="login.php">Login</a>
        </p>

        <p>
            <a href="index.php">← Back to Home</a>
        </p>

    </section>

</body>

</html>