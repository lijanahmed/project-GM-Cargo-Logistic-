<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>Our Services | GM Cargo & Logistics</title>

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
        .services-hero {
            text-align: center;
            padding: 100px 20px 60px;
            background: radial-gradient(circle at center, rgba(52, 152, 219, 0.15) 0%, transparent 70%);
        }

        .services-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            background: -webkit-linear-gradient(45deg, #3498db, #f1c40f, #e63946);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        .services-hero p {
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

        /* --- Services Grid --- */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        /* --- 3D Glassmorphism Card --- */
        .service-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            box-sizing: border-box;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.08);
        }

        .service-card::before {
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

        .service-card:hover::before {
            opacity: 1;
        }

        .service-icon {
            font-size: 50px;
            margin-bottom: 20px;
            background: -webkit-linear-gradient(45deg, #3498db, #f1c40f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            transition: transform 0.4s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .service-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #fff;
            font-weight: bold;
        }

        .service-card p {
            color: #bbb;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1; /* Pushes the list to bottom */
        }

        /* --- Features List inside card --- */
        .features-list {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
            text-align: left;
        }

        .features-list li {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .features-list li i {
            color: #2ecc71;
            font-size: 14px;
        }

        /* --- Call to Action Button --- */
        .btn-apply {
            display: block;
            width: 100%;
            text-align: center;
            background: linear-gradient(90deg, #e63946, #ff4757);
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
            margin-top: auto;
        }

        .btn-apply:hover {
            background: linear-gradient(90deg, #ff4757, #e63946);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
            transform: translateY(-2px);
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
            .services-hero h1 {
                font-size: 2.5rem;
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
            <a href="services.php" style="color: #f1c40f;">Services</a>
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
    <section class="services-hero">
        <h1>Our Premium Services</h1>
        <p>
            From shipping your products to expanding your business in China, 
            we provide end-to-end solutions to make your journey seamless and successful.
        </p>
    </section>

    <div class="container">
        <div class="services-grid">

            <!-- 1. Cargo & Logistics -->
            <div class="service-card">
                <i class="fas fa-shipping-fast service-icon"></i>
                <h3>Logistics & Cargo</h3>
                <p>Reliable shipping services between China and Bangladesh with door-to-door delivery.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Express Cargo (1 Day Delivery)</li>
                    <li><i class="fas fa-check-circle"></i> Air Cargo (6-7 Days Delivery)</li>
                    <li><i class="fas fa-check-circle"></i> Sea Cargo (30-45 Days Delivery)</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 2. Product Sourcing -->
            <div class="service-card">
                <i class="fas fa-search-dollar service-icon" style="background: -webkit-linear-gradient(45deg, #2ecc71, #f1c40f); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Product Sourcing</h3>
                <p>Finding the best products from trusted Chinese suppliers at the most competitive prices.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Supplier Verification</li>
                    <li><i class="fas fa-check-circle"></i> Price Negotiation</li>
                    <li><i class="fas fa-check-circle"></i> Quality Checking Support</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 3. Business Tour -->
            <div class="service-card">
                <i class="fas fa-plane-departure service-icon" style="background: -webkit-linear-gradient(45deg, #e63946, #f1c40f); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Business Tour Packages</h3>
                <p>Explore Chinese markets and attend trade fairs with our guided business tours.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Canton Fair Travel Support</li>
                    <li><i class="fas fa-check-circle"></i> Market Visit Guidance</li>
                    <li><i class="fas fa-check-circle"></i> Hotel & Interpreter Support</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 4. Student Admission -->
            <div class="service-card">
                <i class="fas fa-user-graduate service-icon" style="background: -webkit-linear-gradient(45deg, #3498db, #9b59b6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Student Admission</h3>
                <p>Complete guidance for students dreaming to study at top universities in China.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> University Selection</li>
                    <li><i class="fas fa-check-circle"></i> Application Processing</li>
                    <li><i class="fas fa-check-circle"></i> Scholarship Guidance</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 5. Buying Support -->
            <div class="service-card">
                <i class="fas fa-hand-holding-usd service-icon" style="background: -webkit-linear-gradient(45deg, #f39c12, #e74c3c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Buying Support</h3>
                <p>Hassle-free payment coordination and purchasing assistance for your business.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> WeChat / Alipay Payment</li>
                    <li><i class="fas fa-check-circle"></i> Bank Transfer Coordination</li>
                    <li><i class="fas fa-check-circle"></i> Order Tracking</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 6. Canton Fair Support -->
            <div class="service-card">
                <i class="fas fa-building service-icon" style="background: -webkit-linear-gradient(45deg, #1abc9c, #3498db); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Canton Fair Support</h3>
                <p>Specialized travel and business support for attendees of the Canton Fair in China.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Buyer Card Assistance</li>
                    <li><i class="fas fa-check-circle"></i> Booth Visit Planning</li>
                    <li><i class="fas fa-check-circle"></i> Transportation</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- 7. Visa Processing -->
            <div class="service-card">
                <i class="fas fa-passport service-icon" style="background: -webkit-linear-gradient(45deg, #8e44ad, #3498db); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h3>Visa Processing</h3>
                <p>End-to-end assistance for China Visa processing to ensure a smooth journey.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Business Visa (M)</li>
                    <li><i class="fas fa-check-circle"></i> Student Visa (X1/X2)</li>
                    <li><i class="fas fa-check-circle"></i> Tourist Visa (L)</li>
                </ul>
                <a href="dashboard.php" class="btn-apply">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer style="text-align: center; padding: 30px; border-top: 1px solid rgba(255,255,255,0.1); color: #888; margin-top: 20px;">
        <p>&copy; <?php echo date("Y"); ?> GM Cargo & Logistics. All Rights Reserved.</p>
        <p>Delivering Trust across borders!</p>
    </footer>

</body>

</html>