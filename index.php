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
</head>

<body>

    <!-- Header Section -->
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


    <!-- Hero Section -->
<!-- Home Hero Section -->
<section class="home-hero">

    <div class="hero-content">
        

        <span class="hero-badge">
            🌍 CHINA ↔ BANGLADESH
        </span>

        <h1>
            Beyond Cargo,<br>
            <span>Connecting Opportunities!</span>
        </h1>

        <h2>Delivering Trust across borders!</h2>

        <p>
            From international cargo shipping and product sourcing
            to student admission and business tour packages in China,
            we bring your opportunities closer.
        </p>

        <div class="hero-services">
            <span>🚢 Cargo & Logistics</span>
            <span>📦 Product Sourcing</span>
            <span>🎓 Student Admission</span>
            <span>✈️ Business Tours</span>
        </div>

        <div class="hero-buttons">

            <a href="tracking.php" class="hero-btn primary-btn">
                Track Your Cargo →
            </a>

            <a href="services.php" class="hero-btn secondary-btn">
                Explore Services
            </a>

        </div>

    </div>

</section>

<!-- Services Section -->
<section class="services">

    <h2>Our Services</h2>

    <div class="service-container">

        <div class="service-card">
            <h3>Express Cargo</h3>
            <p>Fast and reliable cargo delivery.</p>
            <p>Delivery Time: 1 Day</p>
        </div>

        <div class="service-card">
            <h3>Air Cargo</h3>
            <p>Reliable air shipping from China to Bangladesh.</p>
            <p>Delivery Time: 6-7 Days</p>
        </div>

        <div class="service-card">
            <h3>Sea Cargo</h3>
            <p>Affordable shipping for large shipments.</p>
            <p>Delivery Time: 30-45 Days</p>
        </div>

        <div class="service-card">
            <h3>Product Sourcing</h3>
            <p>Product searching, verification and buying support in China.</p>
        </div>

        <div class="service-card">
            <h3>Student Admission in China</h3>
            <p>Guidance and support for students seeking admission to Chinese universities.</p>
        </div>

        <div class="service-card">
            <h3>Business Tour Packages</h3>
            <p>Business tours, China market visits and Canton Fair travel support.</p>
        </div>

    </div>

</section>


    <!-- About Section -->
    <section class="about">

        <h2>Why Choose GM Cargo?</h2>

        <p>
            We provide reliable cargo shipping, product sourcing,
            buying support and door-to-door delivery from China
            to Bangladesh.
        </p>

    </section>


    <!-- Contact Section -->
    <section class="contact">

        <h2>Contact Us</h2>

        <p>WhatsApp: +8801720481734</p>

        <a href="https://wa.me/8801720481734">
            Contact on WhatsApp
        </a>

    </section>


    <!-- Footer -->
    <footer>

        <p>
            &copy; 2026 GM Cargo & Logistics.
            All Rights Reserved.
        </p>

        <p>Delivering Trust across borders!</p>

    </footer>

</body>

</html>