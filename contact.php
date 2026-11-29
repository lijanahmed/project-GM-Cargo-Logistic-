<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | GM Cargo & Logistics</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* Contact Hero */
        .contact-hero {
            background: linear-gradient(135deg, #123456, #1d527e);
            color: white;
            text-align: center;
            padding: 70px 20px;
        }

        .contact-hero h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .contact-hero h2 {
            color: #e63946;
            margin-bottom: 15px;
        }

        .contact-hero p {
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
            font-size: 16px;
        }

        /* Contact Section */
        .contact-section {
            padding: 60px 8%;
            text-align: center;
            background: #f5f7fa;
        }

        .contact-section > h2 {
            color: #123456;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .contact-intro {
            color: #666;
            margin-bottom: 40px;
        }

        /* Contact Cards */
        .contact-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .contact-card {
            background: white;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            border-bottom: 4px solid #123456;
        }

        .contact-card:hover {
            transform: translateY(-8px);
            border-bottom-color: #e63946;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
        }

        .contact-icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .contact-card h3 {
            color: #123456;
            margin-bottom: 12px;
            font-size: 20px;
        }

        .contact-card p {
            color: #666;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .contact-card a {
            display: inline-block;
            color: #e63946;
            text-decoration: none;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .contact-card a:hover {
            color: #123456;
            text-decoration: underline;
        }

        /* Contact CTA */
        .contact-cta {
            background: #123456;
            color: white;
            text-align: center;
            padding: 55px 20px;
        }

        .contact-cta h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .contact-cta p {
            margin-bottom: 25px;
        }

        .contact-cta a {
            display: inline-block;
            background: #e63946;
            color: white;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .contact-cta a:hover {
            background: white;
            color: #123456;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .contact-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .contact-container {
                grid-template-columns: 1fr;
            }

            .contact-hero h1 {
                font-size: 28px;
            }

            .contact-section {
                padding: 40px 5%;
            }
        }
    </style>

</head>

<body>

    <!-- Header -->
    <header>

        <div class="logo">
            <img src="assets/images/logo.png" alt="GM Cargo Logo">
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="tracking.php">Tracking</a>
            <a href="contact.php">Contact</a>

            <?php if (isset($_SESSION['user_id'])): ?>

                <span>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </span>

                <a href="logout.php">Logout</a>

            <?php else: ?>

                <a href="login.php">Login</a>
                <a href="register.php">Register</a>

            <?php endif; ?>

        </nav>

    </header>


    <!-- Contact Hero -->
    <section class="contact-hero">

        <h1>Get in Touch With Us</h1>

        <h2>We're Here to Help You!</h2>

        <p>
            Whether you need cargo shipping, product sourcing,
            student admission or business tour services in China,
            GM Cargo & Logistics is ready to support you.
        </p>

    </section>


    <!-- Contact Information -->
    <section class="contact-section">

        <h2>Contact Information</h2>

        <p class="contact-intro">
            Connect with us through your preferred communication channel.
        </p>

        <div class="contact-container">

            <!-- Facebook -->
            <div class="contact-card">
                <div class="contact-icon">📘</div>
                <h3>Facebook Page</h3>
                <p>Follow our Facebook page for company updates and offers.</p>
                <a href="https://www.facebook.com/gmcargologistics" target="_blank">
                    Visit Facebook Page →
                </a>
            </div>


            <!-- Email -->
            <div class="contact-card">
                <div class="contact-icon">📧</div>
                <h3>Email Address</h3>
                <p>Send us your questions and business inquiries.</p>
                <a href="mailto:gm.cargo.logistics@gmail.com">
                    gm.cargo.logistics@gmail.com
                </a>
            </div>


            <!-- Bangladesh WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon">💬</div>
                <h3>WhatsApp Bangladesh</h3>
                <p>Contact our Bangladesh support team.</p>
                <a href="https://wa.me/8801720481734" target="_blank">
                    +880 1720-481734 →
                </a>
            </div>


            <!-- China WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon">🇨🇳</div>
                <h3>WhatsApp China</h3>
                <p>Contact our China support team.</p>
                <a href="https://wa.me/8613128296807" target="_blank">
                    +86 131 2829 6807 →
                </a>
            </div>


            <!-- WeChat -->
            <div class="contact-card">
                <div class="contact-icon">🟢</div>
                <h3>WeChat</h3>
                <p>Connect with our China team through WeChat.</p>
                <p><strong>Contact:</strong> +86 131 2829 6807</p>
            </div>


            <!-- Bangladesh Office -->
            <div class="contact-card">
                <div class="contact-icon">📍</div>
                <h3>Bangladesh Office</h3>
                <p>
                    House 1, Road 4,<br>
                    Dolipara, Jasim Uddin Avenue,<br>
                    Uttara, Dhaka, Bangladesh.
                </p>
            </div>

        </div>

    </section>


    <!-- Contact CTA -->
    <section class="contact-cta">

        <h2>Let's Start a Conversation!</h2>

        <p>
            Have a shipment or business inquiry?
            Contact us today. We're happy to help.
        </p>

        <a href="https://wa.me/8801720481734" target="_blank">
            Chat With Us on WhatsApp
        </a>

    </section>


    <!-- Footer -->
    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            GM Cargo & Logistics. All Rights Reserved.
        </p>

        <p>Delivering Trust across borders!</p>

    </footer>

</body>

</html>