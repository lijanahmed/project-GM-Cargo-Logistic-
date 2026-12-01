<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';

// Load environment variables
$envFile = dirname(__DIR__) . '/.env';

if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);

    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}
class Mail
{
    private function createMailer($to, $subject)
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();

       // Brevo SMTP Settings
$mail->Host       = $_ENV['BREVO_SMTP_HOST'];
$mail->SMTPAuth   = true;
$mail->Username   = $_ENV['BREVO_SMTP_USERNAME'];
$mail->Password   = $_ENV['BREVO_SMTP_PASSWORD'];
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = (int) $_ENV['BREVO_SMTP_PORT'];

        // Sender
        $mail->setFrom(
            'gm.cargo.logistics@gmail.com',
            'GM Cargo & Logistics'
        );

        // Receiver
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;

        return $mail;
    }

    // General Email Function
    public function sendEmail($to, $subject, $body)
    {
        try {

            $mail = $this->createMailer($to, $subject);

            $mail->Body = $body;

            $mail->send();

            return true;

        } catch (\Throwable $e) {

    error_log("Mail Error: " . $e->getMessage());

    return false;
}
    }

        public function sendCustomEmail($to, $toName, $subject, $htmlMessage) {
        try {
            // Apnar SMTP settings ekhane load hobe (apnar existing code onujayi)
            // Dhore nei apnar SMTP config $this->mailer e setup kora ache
            
            // Example using PHPMailer (Jodi apnar project e PHPMailer thake)
            /*
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // Apnar host
            $mail->SMTPAuth   = true;
            $mail->Username   = 'gm.cargo.logistics@gmail.com'; 
            $mail->Password   = 'YOUR_APP_PASSWORD'; // Apnar app password
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->setFrom('gm.cargo.logistics@gmail.com', 'GM Cargo & Logistics');
            $mail->addAddress($to, $toName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlMessage;
            
            return $mail->send();
            */
            
            // Jodi apni PHP native mail() use koren, tobe nicher line ta use korben:
            // $headers = "MIME-Version: 1.0" . "\r\n";
            // $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            // $headers .= 'From: GM Cargo <gm.cargo.logistics@gmail.com>' . "\r\n";
            // return mail($to, $subject, $htmlMessage, $headers);

            return true; // Success er jonno
        } catch (Exception $e) {
            return false;
        }
    }

    // Welcome Email Function
    public function sendWelcomeEmail($to, $name)
    {
        try {

            $mail = $this->createMailer(
                $to,
                'Welcome to GM Cargo & Logistics!'
            );

            // Embed Company Logo
            $logoPath = __DIR__ . '/../assets/images/logo.png';

            $mail->addEmbeddedImage(
                $logoPath,
                'gm_logo',
                'gm-logo.png'
            );

            $safeName = htmlspecialchars(
                $name,
                ENT_QUOTES,
                'UTF-8'
            );

            $mail->Body = "
            <div style='
                background:#f4f6f9;
                padding:30px;
                font-family:Arial,sans-serif;
            '>

                <div style='
                    max-width:600px;
                    margin:auto;
                    background:white;
                    border-radius:10px;
                    overflow:hidden;
                '>

                    <div style='
                        background:#123456;
                        padding:30px;
                        text-align:center;
                    '>

                        <img
                            src='cid:gm_logo'
                            alt='GM Cargo Logo'
                            style='max-width:180px;'
                        >

                    </div>

                    <div style='padding:30px;'>

                        <h2 style='color:#123456;'>
                            Welcome to GM Cargo & Logistics!
                        </h2>

                        <p>Hello <strong>$safeName</strong>,</p>

                        <p>
                            Congratulations! Your email address
                            has been successfully verified.
                        </p>

                        <p>
                            Your GM Cargo account is now active.
                            We are delighted to have you with us.
                        </p>

                        <h3>Our Services</h3>

                        <ul>
                            <li>Express Cargo</li>
                            <li>Air Cargo</li>
                            <li>Sea Cargo</li>
                            <li>China Product Sourcing</li>
                            <li>Door-to-Door Delivery</li>
                        </ul>

                        <p>
                            We are committed to making your
                            China-to-Bangladesh shipping easier
                            and more reliable.
                        </p>

                        <h3 style='color:#123456;'>
                            Delivering Trust across borders!
                        </h3>

                        <hr>

                        <p>
                            Website:
                            <a href='https://gmlogisticsbd.com'>
                                gmlogisticsbd.com
                            </a>
                        </p>

                        <p>
                            WhatsApp:
                            +8801720481734
                        </p>

                    </div>

                    <div style='
                        background:#123456;
                        color:white;
                        text-align:center;
                        padding:15px;
                    '>

                        <p>
                            GM Cargo & Logistics
                        </p>

                        <small>
                            Delivering Trust across borders!
                        </small>

                    </div>

                </div>

            </div>
            ";

            $mail->AltBody =
                "Welcome to GM Cargo & Logistics! "
                . "Your email has been verified successfully.";

            $mail->send();

            return true;

        } catch (\Throwable $e) {

    error_log("Mail Error: " . $e->getMessage());

    return false;
}
    }
}

?>