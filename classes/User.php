<?php

require_once __DIR__ . '/Mail.php';

class User
{
    private $connection;

    public function __construct($db)
    {
        $this->connection = $db->connection;
    }

    public function register($name, $email, $password)
    {
        // Check if email already exists
        $check = $this->connection->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {
            return "Email already exists";
        }

        // Generate 6 digit OTP
        $otp = (string) random_int(100000, 999999);

    

        // Hash password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Insert unverified user
    $stmt = $this->connection->prepare(
    "INSERT INTO users
    (name, email, password, is_verified, verification_code, verification_expires)
    VALUES (?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))"
);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $hashedPassword,
    $otp
);

        if (!$stmt->execute()) {
            return "Registration failed";
        }

        // Send OTP Email
        $mail = new Mail();

        $subject = "GM Cargo - Email Verification";

        $body = "
            <h2>Welcome to GM Cargo & Logistics!</h2>

            <p>Your email verification code is:</p>

            <h1>$otp</h1>

            <p>This code will expire in 5 minutes.</p>

            <p>Thank you for choosing GM Cargo & Logistics.</p>
        ";

        if ($mail->sendEmail($email, $subject, $body)) {
            return "Registration successful! Please check your email for OTP.";
        }

        // Delete unverified account if email sending fails
        $delete = $this->connection->prepare(
            "DELETE FROM users WHERE id = ? AND is_verified = 0"
        );

        $userId = $this->connection->insert_id;

        $delete->bind_param("i", $userId);
        $delete->execute();

        return "Email could not be sent. Please try again.";
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                if ($user['is_verified'] == 0) {
                    return false;
                }

                return $user;
            }
        }

        return false;
    }
}

?>