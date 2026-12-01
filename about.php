<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>About Us | GM Cargo & Logistics</title>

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

        /* --- Colorful Hero Section --- */
        .about-hero {
            text-align: center;
            padding: 100px 20px 60px;
            background: radial-gradient(circle at center, rgba(230, 57, 70, 0.2) 0%, transparent 70%);
        }

        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            background: -webkit-linear-gradient(45deg, #f1c40f, #e63946, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        .about-hero h2 {
            font-size: 1.5rem;
            color: #3498db;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .about-hero p {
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
            padding: 40px 20px;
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

        /* --- Glass Cards Grid --- */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .glass-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #e63946, #f1c40f);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .glass-card:hover::before {
            opacity: 1;
        }

        .glass-card i {
            font-size: 45px;
            margin-bottom: 20px;
            background: -webkit-linear-gradient(45deg, #e63946, #f1c40f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #fff;
        }

        .glass-card p {
            color: #bbb;
            font-size: 15px;
            line-height: 1.6;
        }

        /* --- About Text Block --- */
        .about-text-block {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            padding: 50px;
            margin-bottom: 50px;
            border-left: 5px solid #e63946;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .about-text-block p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #ddd;
            margin-bottom: 20px;
        }

        .about-text-block p:last-child {
            margin-bottom: 0;
        }

        /* --- Contact CTA --- */
        .contact-cta {
            background: linear-gradient(135deg, rgba(230, 57, 70, 0.1), rgba(52, 152, 219, 0.1));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 60px 30px;
            text-align: center;
            backdrop-filter: blur(10px);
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
            .about-hero h1 {
                font-size: 2.5rem;
            }
            .about-text-block {
                padding: 30px 20px;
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
            <a href="about.php" style="color: #f1c40f;">About</a>
            <a href="services.php">Services</a>
            <a href="tracking.php">Tracking</a>
            <a href="contact.php">Contact</a>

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
    <section class="about-hero">
        <h1>About GM Cargo & Logistics</h1>
        <h2>Beyond Cargo, Connecting Opportunities!</h2>
        <p>
            Your trusted partner for shipping, sourcing, education
            and business opportunities between China and Bangladesh.
        </p>
    </section>

    <div class="container">
        
        <!-- Who We Are -->
        <h2 class="section-title">Who We Are</h2>
        <div class="about-text-block">
            <p>
                <strong>GM Cargo & Logistics</strong> is a service-oriented company dedicated
                to connecting China and Bangladesh through reliable logistics,
                cargo transportation and business support services.
            </p>
            <p>
                We help individuals and businesses transport products,
                source goods from China and manage their shipping needs
                with confidence and convenience.
            </p>
            <p>
                Beyond logistics, we also provide student admission support
                in China and business tour packages for entrepreneurs
                interested in exploring Chinese markets and opportunities.
            </p>
        </div>

        <!-- What We Do -->
        <h2 class="section-title">What We Do</h2>
        <div class="grid-3" style="margin-bottom: 80px;">
            
            <div class="glass-card">
                <i class="fas fa-shipping-fast"></i>
                <h3>Cargo & Logistics</h3>
                <p>Reliable shipping services between China and Bangladesh through Express, Air Cargo and Sea Cargo.</p>
            </div>

            <div class="glass-card">
                <i class="fas fa-search-dollar"></i>
                <h3>Product Sourcing</h3>
                <p>Helping customers find, verify and purchase products from Chinese suppliers.</p>
            </div>

            <div class="glass-card">
                <i class="fas fa-hand-holding-usd"></i>
                <h3>Buying Support</h3>
                <p>Assistance with product purchasing and payment coordination in China.</p>
            </div>

            <div class="glass-card">
                <i class="fas fa-user-graduate"></i>
                <h3>Student Admission</h3>
                <p>Support and guidance for students interested in studying at universities in China.</p>
            </div>

            <div class="glass-card">
                <i class="fas fa-plane-departure"></i>
                <h3>Business Tour Packages</h3>
                <p>Business travel support and market exploration opportunities in China.</p>
            </div>

            <div class="glass-card">
                <i class="fas fa-passport"></i>
                <h3>Visa Processing</h3>
                <p>Complete visa assistance for Business, Student, and Tourist visas to China.</p>
            </div>

        </div>

        <!-- Mission & Vision -->
        <h2 class="section-title">Our Mission & Vision</h2>
        <div class="grid-3">
            <div class="glass-card" style="text-align: left; border-left: 4px solid #3498db;">
                <h3 style="color: #3498db;"><i class="fas fa-bullseye" style="font-size: 25px; margin-bottom: 10px;"></i> Our Mission</h3>
                <p>To make international shipping, business expansion and educational opportunities between China and Bangladesh easier, more accessible and more reliable.</p>
            </div>

            <div class="glass-card" style="text-align: left; border-left: 4px solid #f1c40f;">
                <h3 style="color: #f1c40f;"><i class="fas fa-eye" style="font-size: 25px; margin-bottom: 10px;"></i> Our Vision</h3>
                <p>To become a trusted bridge connecting people, businesses and opportunities between China and Bangladesh.</p>
            </div>
            
            <div class="glass-card" style="text-align: left; border-left: 4px solid #e63946;">
                <h3 style="color: #e63946;"><i class="fas fa-handshake" style="font-size: 25px; margin-bottom: 10px;"></i> Why Choose Us?</h3>
                <p>We prioritize trust, care and reliability in every service. From product sourcing to shipment delivery, we support you completely.</p>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="contact-cta" style="margin-top: 80px;">
            <h2>Let's Connect!</h2>
            <p>Looking for cargo shipping, product sourcing, student admission or a business tour in China? We are ready to help.</p>
            <p style="font-size: 1.2rem; color: #fff; margin-bottom: 20px;">
                <i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp: +8801720481734
            </p>
            <a href="contact.php">Contact Us Now</a>
        </div>

    </div>

    <!-- Footer -->
    <footer style="text-align: center; padding: 30px; border-top: 1px solid rgba(255,255,255,0.1); color: #888; margin-top: 50px;">
        <p>&copy; <?php echo date("Y"); ?> GM Cargo & Logistics. All Rights Reserved.</p>
        <p>Delivering Trust across borders!</p>
    </footer>

</body>

</html>