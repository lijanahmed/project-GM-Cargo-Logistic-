<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>Contact Us | GM Cargo & Logistics</title>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Global Dark Theme Setup --- */
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-attachment: fixed;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* --- Premium Header --- */
        header {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 8%;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header .logo img {
            height: 70px;
            width: auto;
            object-fit: contain;
            background: white;
            padding: 5px 10px;
            border-radius: 8px;
        }

        header nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        header nav a, header nav span {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        header nav a:hover {
            color: #e63946;
        }

        /* --- Hero Section --- */
        .contact-hero {
            text-align: center;
            padding: 100px 20px 60px;
            background: radial-gradient(circle at center, rgba(230, 57, 70, 0.15) 0%, transparent 70%);
        }

        .contact-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            background: -webkit-linear-gradient(45deg, #e63946, #f1c40f, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        .contact-hero h2 {
            font-size: 1.5rem;
            color: #f1c40f;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .contact-hero p {
            max-width: 700px;
            margin: auto;
            color: #ccc;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* --- Container --- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #e63946, #f1c40f);
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        /* --- Contact Grid --- */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* --- 3D Glass Card --- */
        .contact-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .contact-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.08);
        }

        /* Icon Styling */
        .contact-icon {
            font-size: 45px;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transition: transform 0.4s ease, background 0.4s ease;
        }

        .contact-card:hover .contact-icon {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.2);
        }

        .contact-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #fff;
            font-weight: bold;
        }

        .contact-card p {
            color: #bbb;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        /* Buttons & Links inside cards */
        .contact-card a {
            display: inline-block;
            color: #f1c40f;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            padding: 10px 20px;
            border: 1px solid rgba(241, 196, 15, 0.3);
            border-radius: 6px;
            transition: 0.3s;
            width: 100%;
            box-sizing: border-box;
        }

        .contact-card a:hover {
            background: #f1c40f;
            color: #000;
            box-shadow: 0 5px 15px rgba(241, 196, 15, 0.4);
        }

        /* --- Contact CTA --- */
        .contact-cta {
            background: linear-gradient(135deg, rgba(230, 57, 70, 0.1), rgba(52, 152, 219, 0.1));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 60px 30px;
            text-align: center;
            backdrop-filter: blur(10px);
            margin-top: 70px;
        }

        .contact-cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #f1c40f;
        }

        .contact-cta p {
            font-size: 1.1rem;
            color: #ccc;
            margin-bottom: 30px;
        }

        .contact-cta a {
            display: inline-block;
            background: #e63946;
            color: #fff;
            padding: 15px 40px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
        }

        .contact-cta a:hover {
            background: #ff4757;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.6);
        }

        /* --- Responsive --- */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 15px;
            }
            header nav {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            .contact-hero h1 {
                font-size: 2.5rem;
            }
            .section-title {
                font-size: 2rem;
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
            <a href="contact.php" style="color: #f1c40f;">Contact</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="dashboard.php" style="color: #e63946; font-weight: bold;">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" style="background: #e63946; padding: 8px 20px; border-radius: 6px;">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="contact-hero">
        <h1>Get in Touch With Us</h1>
        <h2>We're Here to Help You!</h2>
        <p>
            Whether you need cargo shipping, product sourcing, student admission or business tour services in China, GM Cargo & Logistics is ready to support you.
        </p>
    </section>

    <div class="container">
        
        <h2 class="section-title">Contact Information</h2>

        <div class="contact-grid">

            <!-- Facebook -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #1877F2;">
                    <i class="fab fa-facebook-f"></i>
                </div>
                <h3>Facebook Page</h3>
                <p>Follow our Facebook page for company updates and offers.</p>
                <a href="https://www.facebook.com/gmcargologistics" target="_blank">Visit Facebook →</a>
            </div>

            <!-- Email -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #EA4335;">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Address</h3>
                <p>Send us your questions and business inquiries.</p>
                <a href="mailto:gm.cargo.logistics@gmail.com">Send an Email →</a>
            </div>

            <!-- Bangladesh WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #25D366;">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3>WhatsApp (Bangladesh)</h3>
                <p>Contact our Bangladesh support team for any inquiries.</p>
                <a href="https://wa.me/8801720481734" target="_blank">+880 1720-481734 →</a>
            </div>

            <!-- China WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #25D366;">
                    <i class="fab fa-whatsapp-square"></i>
                </div>
                <h3>WhatsApp (China)</h3>
                <p>Contact our China support team directly.</p>
                <a href="https://wa.me/8613128296807" target="_blank">+86 131 2829 6807 →</a>
            </div>

            <!-- WeChat -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #07C160;">
                    <i class="fab fa-weixin"></i>
                </div>
                <h3>WeChat</h3>
                <p>Connect with our China team through WeChat.</p>
                <p style="margin-bottom: 0; color: #fff;"><strong>ID:</strong> +86 131 2829 6807</p>
            </div>

            <!-- Bangladesh Office -->
            <div class="contact-card">
                <div class="contact-icon" style="color: #e63946;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Bangladesh Office</h3>
                <p>
                    House 1, Road 4,<br>
                    Dolipara, Jasim Uddin Avenue,<br>
                    Uttara, Dhaka, Bangladesh.
                </p>
            </div>

        </div>

        <!-- Contact CTA -->
        <div class="contact-cta">
            <h2>Let's Start a Conversation!</h2>
            <p>Have a shipment or business inquiry? Contact us today. We're happy to help.</p>
            <a href="https://wa.me/8801720481734" target="_blank">
                <i class="fab fa-whatsapp"></i> Chat With Us on WhatsApp
            </a>
        </div>

    </div>

    <!-- Footer -->
    <footer style="text-align: center; padding: 30px; border-top: 1px solid rgba(255,255,255,0.1); color: #888; margin-top: 20px;">
        <p>&copy; <?php echo date("Y"); ?> GM Cargo & Logistics. All Rights Reserved.</p>
        <p>Delivering Trust across borders!</p>
    </footer>

</body>

</html>