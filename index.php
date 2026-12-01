<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>GM Cargo & Logistics</title>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Global Dark Theme Setup --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #132833;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* --- Premium White Header --- */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: #ffffff !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            display: flex !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 8px 6% !important;
            min-height: 85px;
        }

        header .logo {
            display: flex;
            align-items: center;
        }

        header .logo img {
            height: 80px !important;
            width: auto !important;
            max-width: 240px;
            object-fit: contain;
        }

        header nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        header nav a, header nav span {
            color: #123456;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        header nav a:hover {
            color: #e63946;
        }

        .btn-register {
            background: #123456;
            color: white !important;
            padding: 10px 24px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #e63946 !important;
        }

        /* --- Mobile Menu Button (Right Side) --- */
        .mobile-menu-btn {
            display: none;
            font-size: 28px;
            color: #123456;
            cursor: pointer;
            margin-left: auto;
            padding: 8px 12px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .mobile-menu-btn:hover {
            background: rgba(18, 52, 86, 0.08);
        }

        /* --- Hero Section (Lighter Slate-Blue Gradient) --- */
        .hero-map-wrapper {
            position: relative;
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #162e3a 0%, #1f4050 55%, #183442 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 135px 6% 60px;
            overflow: hidden;
        }

        /* Background Subtle Logo Watermark */
        .hero-bg-watermark {
            position: absolute;
            top: 54%;
            left: 22%;
            transform: translate(-50%, -50%);
            width: 480px;
            opacity: 0.05;
            pointer-events: none;
            z-index: 1;
            filter: grayscale(100%) brightness(220%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 46%;
        }

        /* Hero Section Brand Logo Box */
        .hero-brand-box {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 10px 18px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
        }

        .hero-brand-logo-wrap {
            width: 54px;
            height: 54px;
            background: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .hero-brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-brand-fallback {
            display: none;
            font-size: 24px;
            color: #123456;
        }

        .hero-brand-text {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .hero-brand-text .brand-tag {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #f1c40f;
            font-weight: 700;
        }

        .hero-brand-text .brand-sub {
            font-size: 13px;
            color: #f0f6fa;
            font-weight: 500;
        }

        .hero-content h1 {
            font-size: 3.4rem;
            line-height: 1.15;
            margin-bottom: 14px;
            background: -webkit-linear-gradient(45deg, #ffffff, #f1c40f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        .hero-content h2 {
            font-size: 1.75rem;
            color: #ff5c69;
            margin-bottom: 16px;
            text-shadow: 1px 2px 6px rgba(0,0,0,0.45);
        }

        .hero-content h3 {
            font-size: 1.2rem;
            margin-bottom: 18px;
            color: #5dade2;
        }

        .hero-content p {
            font-size: 1.08rem;
            line-height: 1.65;
            margin-bottom: 18px;
            color: #d6e2e8;
        }

        /* --- Real Interactive SVG Map Area --- */
        .map-visual {
            position: relative;
            z-index: 2;
            width: 52%;
            height: 480px;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1200px;
        }

        .map-box {
            position: relative;
            width: 100%;
            max-width: 650px;
            aspect-ratio: 16 / 10;
            background: radial-gradient(circle at center, rgba(93, 173, 226, 0.18) 0%, rgba(22, 46, 58, 0) 72%);
            border-radius: 20px;
            transform: rotateX(10deg) rotateY(-4deg);
            transition: transform 0.5s ease;
        }

        .map-visual:hover .map-box {
            transform: rotateX(0deg) rotateY(0deg) scale(1.03);
        }

        .trade-map-svg {
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        /* Background Map Grid & Landmasses */
        .map-grid {
            stroke: rgba(255, 255, 255, 0.08);
            stroke-width: 1;
        }

        .land-region {
            fill: rgba(255, 255, 255, 0.07);
            stroke: rgba(255, 255, 255, 0.22);
            stroke-width: 1.5;
            transition: 0.3s;
        }

        .land-china {
            fill: rgba(230, 57, 70, 0.22);
            stroke: rgba(255, 92, 105, 0.7);
            stroke-width: 2;
        }

        .land-bd {
            fill: rgba(46, 204, 113, 0.32);
            stroke: rgba(46, 204, 113, 0.95);
            stroke-width: 2;
        }

        /* Export-Import Route Lines */
        .route-glow {
            fill: none;
            stroke: #f1c40f;
            stroke-width: 6;
            filter: blur(5px);
            opacity: 0.45;
        }

        .route-export {
            fill: none;
            stroke: url(#exportGrad);
            stroke-width: 3;
            stroke-dasharray: 8 6;
            animation: flowExport 1.5s linear infinite;
        }

        .route-import-sea {
            fill: none;
            stroke: #5dade2;
            stroke-width: 2.2;
            stroke-dasharray: 4 6;
            opacity: 0.85;
            animation: flowExport 2.5s linear infinite;
        }

        @keyframes flowExport {
            to { stroke-dashoffset: -28; }
        }

        /* Pulsing Dots */
        .pulse-circle {
            transform-origin: center;
            transform-box: fill-box;
            animation: svgPulse 2s infinite ease-out;
        }

        @keyframes svgPulse {
            0% { transform: scale(1); opacity: 0.9; }
            100% { transform: scale(3.2); opacity: 0; }
        }

        /* HTML Floating Badges on Map */
        .map-badge {
            position: absolute;
            background: rgba(18, 40, 51, 0.92);
            backdrop-filter: blur(8px);
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.35);
            pointer-events: none;
            white-space: nowrap;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .badge-cn {
            top: 24%;
            right: 8%;
            border-left: 4px solid #e63946;
        }

        .badge-bd {
            bottom: 22%;
            left: 16%;
            border-left: 4px solid #2ecc71;
        }

        .badge-status {
            top: 6%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(241, 196, 15, 0.18);
            border: 1px solid rgba(241, 196, 15, 0.5);
            color: #f1c40f;
            font-size: 12px;
            padding: 5px 14px;
            border-radius: 20px;
        }

        /* --- Modern Sections --- */
        .section-wrapper {
            padding: 100px 6%;
            position: relative;
            background: #132833;
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            color: #fff;
            margin-bottom: 60px;
            position: relative;
            font-weight: bold;
        }

        .section-title::after {
            content: '';
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #e63946, #f1c40f);
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        /* --- Services Section --- */
        .services {
            background: #11232d;
        }

        .service-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 28px;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 36px 28px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #f1c40f);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #f1c40f;
        }

        .service-card p {
            color: #cfdbe2;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .service-card .delivery-time {
            font-size: 14px;
            color: #2ecc71;
            font-weight: bold;
            margin-top: 15px;
            display: inline-block;
            background: rgba(46, 204, 113, 0.15);
            padding: 5px 10px;
            border-radius: 4px;
        }

        /* --- About / Why Choose Us --- */
        .about {
            background: #132833;
            text-align: center;
        }

        .about-text-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 45px 35px;
            border-radius: 20px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .about-text-box p {
            font-size: 1.15rem;
            line-height: 1.8;
            color: #dce6ec;
        }

        /* --- Contact Section --- */
        .contact {
            background: linear-gradient(135deg, #1f3c4a, #2c5364);
            text-align: center;
        }

        .contact h2 {
            font-size: 2.8rem;
            color: #f1c40f;
            margin-bottom: 20px;
        }

        .contact p {
            font-size: 1.15rem;
            color: #fff;
            margin-bottom: 35px;
        }

        .btn-whatsapp {
            display: inline-block;
            background: #25D366;
            color: #fff;
            padding: 15px 38px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.15rem;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
        }

        .btn-whatsapp:hover {
            background: #128C7E;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.6);
        }

        /* --- Footer --- */
        footer {
            background: #0d1d26;
            text-align: center;
            padding: 30px 15px;
            color: #9cb0bc;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* --- Responsive Mobile & Tablet --- */
        @media (max-width: 992px) {
            header {
                padding: 10px 5% !important;
                min-height: 82px;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            /* Logo Left Side & Bigger */
            header .logo img {
                height: 72px !important;
                max-width: 210px !important;
            }

            /* 3-bar/dot Menu Button Right Side */
            .mobile-menu-btn {
                display: flex !important;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                color: #123456;
                margin-left: auto !important;
            }

            header nav {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #ffffff;
                flex-direction: column;
                align-items: flex-start;
                padding: 15px 6%;
                gap: 0;
                box-shadow: 0 12px 20px rgba(0,0,0,0.18);
                display: none;
            }

            header nav.active {
                display: flex;
            }

            header nav a, header nav span {
                width: 100%;
                padding: 13px 0;
                border-bottom: 1px solid #eee;
                text-align: left;
            }

            header nav .btn-register {
                margin-top: 10px;
                text-align: center;
            }

            .hero-map-wrapper {
                flex-direction: column;
                padding: 115px 5% 50px;
                text-align: center;
            }

            .hero-bg-watermark {
                left: 50%;
                top: 28%;
                width: 300px;
            }

            .hero-brand-box {
                margin: 0 auto 20px;
                padding: 8px 14px;
            }

            .hero-brand-logo-wrap {
                width: 44px;
                height: 44px;
            }

            .hero-content, .map-visual {
                width: 100%;
            }

            .hero-content h1 { font-size: 2.3rem; }
            .hero-content h2 { font-size: 1.4rem; }
            .hero-content h3 { font-size: 1.05rem; }
            .hero-content p { font-size: 0.98rem; }

            .map-visual {
                height: auto;
                margin-top: 35px;
            }

            .map-box {
                transform: rotateX(0deg) rotateY(0deg);
            }

            .badge-cn {
                top: 20%;
                right: 2%;
                padding: 5px 9px;
                font-size: 10px;
            }

            .badge-bd {
                bottom: 14%;
                left: 4%;
                padding: 5px 9px;
                font-size: 10px;
            }

            .badge-status {
                top: 2%;
                font-size: 10px;
                padding: 4px 10px;
            }

            .section-title {
                font-size: 2.1rem;
            }
        }
    </style>
</head>

<body>

    <!-- Header Section -->
    <header>
        <div class="logo">
            <img src="assets/images/logo.png" alt="GM Cargo Logo">
        </div>

        <div class="mobile-menu-btn" onclick="toggleMenu()" aria-label="Toggle Menu">
            <i class="fas fa-bars"></i>
        </div>

        <nav id="mainNav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="tracking.php">Tracking</a>
            <a href="contact.php">Contact</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="dashboard.php" style="color: #e63946; font-weight: bold;">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-register">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Hero Section with Map -->
    <section class="hero-map-wrapper">
        <!-- Subtle Background Watermark Logo -->
        <img src="assets/images/logo.png" alt="" class="hero-bg-watermark" onerror="this.style.display='none'">

        <div class="hero-content">
            <!-- Hero Brand Logo Badge -->
            <div class="hero-brand-box">
                <div class="hero-brand-logo-wrap">
                    <img src="assets/images/logo.png" alt="GM Cargo Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <i class="fas fa-globe-asia hero-brand-fallback"></i>
                </div>
                <div class="hero-brand-text">
                    <span class="brand-tag">Official Global Logistics</span>
                    <span class="brand-sub">China – Bangladesh Trade Partner</span>
                </div>
            </div>

            <h1>GM Cargo & Logistics</h1>
            <h2>Delivering Trust across borders!</h2>
            <h3>Beyond Cargo, Connecting Opportunities!</h3>
            <p>
                From cargo shipping and product sourcing to business tours and
                student admission in China — GM Cargo & Logistics makes your journey easier.
            </p>
            <p style="color: #5dade2; font-weight: bold;">
                China ↔ Bangladesh | Shipping • Sourcing • Education • Business Tours
            </p>
        </div>

        <!-- Map Visual -->
        <div class="map-visual">
            <div class="map-box">
                <!-- Floating Info Badges -->
                <div class="map-badge badge-status">
                    <i class="fas fa-exchange-alt"></i> Direct Trade Corridor (Air & Sea)
                </div>

                <div class="map-badge badge-cn">
                    🇨🇳 <strong>CHINA</strong> <br>
                    <span style="color: #ff5c69; font-size: 11px;">● Export & Sourcing Hub</span>
                </div>

                <div class="map-badge badge-bd">
                    🇧🇩 <strong>BANGLADESH</strong> <br>
                    <span style="color: #2ecc71; font-size: 11px;">● Import & Delivery Hub</span>
                </div>

                <!-- Custom Vector Trade Map -->
                <svg class="trade-map-svg" viewBox="0 0 800 500">
                    <defs>
                        <!-- Gradient from China (Red) to Bangladesh (Green) -->
                        <linearGradient id="exportGrad" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#e63946" />
                            <stop offset="50%" stop-color="#f1c40f" />
                            <stop offset="100%" stop-color="#2ecc71" />
                        </linearGradient>

                        <!-- Arrowhead Marker -->
                        <marker id="arrow" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="#2ecc71" />
                        </marker>
                    </defs>

                    <!-- Radar / Grid Lines -->
                    <line x1="0" y1="125" x2="800" y2="125" class="map-grid" />
                    <line x1="0" y1="250" x2="800" y2="250" class="map-grid" />
                    <line x1="0" y1="375" x2="800" y2="375" class="map-grid" />
                    <line x1="200" y1="0" x2="200" y2="500" class="map-grid" />
                    <line x1="400" y1="0" x2="400" y2="500" class="map-grid" />
                    <line x1="600" y1="0" x2="600" y2="500" class="map-grid" />

                    <!-- Surrounding Region Outline (India / SE Asia Context) -->
                    <path class="land-region" d="M 140,210 L 260,210 L 310,270 L 250,410 L 180,360 Z" />
                    <path class="land-region" d="M 355,275 L 440,280 L 470,380 L 410,430 L 365,350 Z" />

                    <!-- CHINA Highlighted Map Shape -->
                    <path class="land-china" d="M 380,110 L 530,75 L 670,115 L 690,210 L 600,275 L 470,270 L 390,220 Z" />

                    <!-- BANGLADESH Highlighted Map Shape -->
                    <path class="land-bd" d="M 315,260 L 350,260 L 355,305 L 320,305 Z" />

                    <!-- Sea Route Curve (Lower Blue Dotted Path) -->
                    <path id="seaPath" class="route-import-sea" d="M 560,235 Q 480,380 338,295" />

                    <!-- Air Export Route Glow & Main Path (China to Bangladesh) -->
                    <path class="route-glow" d="M 550,190 Q 430,130 338,275" />
                    <path id="airPath" class="route-export" d="M 550,190 Q 430,130 338,275" marker-end="url(#arrow)" />

                    <!-- China Hub Point (Guangzhou / Shenzhen / Yiwu) -->
                    <circle cx="550" cy="190" r="8" fill="none" stroke="#e63946" stroke-width="2" class="pulse-circle" />
                    <circle cx="550" cy="190" r="6" fill="#e63946" stroke="#fff" stroke-width="2" />

                    <!-- Bangladesh Hub Point (Dhaka / Chattogram) -->
                    <circle cx="338" cy="275" r="8" fill="none" stroke="#2ecc71" stroke-width="2" class="pulse-circle" />
                    <circle cx="338" cy="275" r="6" fill="#2ecc71" stroke="#fff" stroke-width="2" />

                    <!-- Animated Cargo Plane Flying along the Exact SVG Path -->
                    <g fill="#ffffff" style="filter: drop-shadow(0 0 8px #f1c40f);">
                        <path d="M -8,-6 L 10,0 L -8,6 L -4,0 Z">
                            <animateMotion dur="3.5s" repeatCount="indefinite" rotate="auto">
                                <mpath href="#airPath" />
                            </animateMotion>
                        </path>
                    </g>

                    <!-- Animated Cargo Ship Moving along the Sea Path -->
                    <circle r="4" fill="#5dade2">
                        <animateMotion dur="6s" repeatCount="indefinite">
                            <mpath href="#seaPath" />
                        </animateMotion>
                    </circle>
                </svg>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services section-wrapper">
        <h2 class="section-title">Our Premium Services</h2>
        <div class="service-container">
            <div class="service-card">
                <h3><i class="fas fa-shipping-fast" style="color:#3498db; margin-right: 10px;"></i> Express Cargo</h3>
                <p>Fast and reliable cargo delivery for urgent shipments.</p>
                <div class="delivery-time"><i class="fas fa-clock"></i> Delivery Time: 1 Day</div>
            </div>
            <div class="service-card">
                <h3><i class="fas fa-plane" style="color:#f1c40f; margin-right: 10px;"></i> Air Cargo</h3>
                <p>Reliable air shipping from China to Bangladesh with tracking.</p>
                <div class="delivery-time"><i class="fas fa-clock"></i> Delivery Time: 6-7 Days</div>
            </div>
            <div class="service-card">
                <h3><i class="fas fa-ship" style="color:#2ecc71; margin-right: 10px;"></i> Sea Cargo</h3>
                <p>Affordable shipping for large and heavy shipments.</p>
                <div class="delivery-time"><i class="fas fa-clock"></i> Delivery Time: 30-45 Days</div>
            </div>
            <div class="service-card">
                <h3><i class="fas fa-search-dollar" style="color:#e63946; margin-right: 10px;"></i> Product Sourcing</h3>
                <p>Product searching, verification and buying support in China.</p>
            </div>
            <div class="service-card">
                <h3><i class="fas fa-user-graduate" style="color:#9b59b6; margin-right: 10px;"></i> Student Admission</h3>
                <p>Guidance and support for students seeking admission to Chinese universities.</p>
            </div>
            <div class="service-card">
                <h3><i class="fas fa-plane-departure" style="color:#e67e22; margin-right: 10px;"></i> Business Tour Packages</h3>
                <p>Business tours, China market visits and Canton Fair travel support.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about section-wrapper">
        <h2 class="section-title">Why Choose GM Cargo?</h2>
        <div class="about-text-box">
            <p>
                We provide reliable cargo shipping, product sourcing, 
                buying support and door-to-door delivery from China to Bangladesh.
                <br><br>
                Our mission is to make international shipping and business expansion 
                easier, faster, and more accessible for everyone.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact section-wrapper">
        <h2>Ready to Ship?</h2>
        <p>Contact us today for the best shipping rates and business support.</p>
        <a href="https://wa.me/8801720481734" target="_blank" class="btn-whatsapp">
            <i class="fab fa-whatsapp"></i> Contact on WhatsApp
        </a>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 GM Cargo & Logistics. All Rights Reserved.</p>
        <p>Delivering Trust across borders!</p>
    </footer>

    <!-- JS for Mobile Menu -->
    <script>
        function toggleMenu() {
            document.getElementById('mainNav').classList.toggle('active');
        }
    </script>

</body>
</html>