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


    <!-- About Hero Section -->
    <section class="hero">

        <h1>About GM Cargo & Logistics</h1>

        <h2>Beyond Cargo, Connecting Opportunities!</h2>

        <p>
            Your trusted partner for shipping, sourcing, education
            and business opportunities between China and Bangladesh.
        </p>

    </section>


    <!-- About Us Section -->
    <section class="about">

        <h2>Who We Are</h2>

        <p>
            GM Cargo & Logistics is a service-oriented company dedicated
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

    </section>


    <!-- What We Do -->
    <section class="services">

        <h2>What We Do</h2>

        <div class="service-container">

            <div class="service-card">
                <h3>Cargo & Logistics</h3>
                <p>
                    Reliable shipping services between China and Bangladesh
                    through Express, Air Cargo and Sea Cargo.
                </p>
            </div>

            <div class="service-card">
                <h3>Product Sourcing</h3>
                <p>
                    Helping customers find, verify and purchase products
                    from Chinese suppliers.
                </p>
            </div>

            <div class="service-card">
                <h3>Buying Support</h3>
                <p>
                    Assistance with product purchasing and payment
                    coordination in China.
                </p>
            </div>

            <div class="service-card">
                <h3>Student Admission</h3>
                <p>
                    Support and guidance for students interested
                    in studying at universities in China.
                </p>
            </div>

            <div class="service-card">
                <h3>Business Tour Packages</h3>
                <p>
                    Business travel support and market exploration
                    opportunities in China.
                </p>
            </div>

            <div class="service-card">
                <h3>Canton Fair Support</h3>
                <p>
                    Travel and business support for visitors
                    attending the Canton Fair in China.
                </p>
            </div>

        </div>

    </section>


    <!-- Mission & Vision -->
    <section class="about">

        <h2>Our Mission</h2>

        <p>
            To make international shipping, business expansion
            and educational opportunities between China and Bangladesh
            easier, more accessible and more reliable.
        </p>

        <h2>Our Vision</h2>

        <p>
            To become a trusted bridge connecting people, businesses
            and opportunities between China and Bangladesh.
        </p>

    </section>


    <!-- Why Choose Us -->
    <section class="services">

        <h2>Why Choose GM Cargo & Logistics?</h2>

        <div class="service-container">

            <div class="service-card">
                <h3>Reliable Service</h3>
                <p>We prioritize trust, care and reliability in every service.</p>
            </div>

            <div class="service-card">
                <h3>Complete Support</h3>
                <p>From product sourcing to shipment delivery, we support you.</p>
            </div>

            <div class="service-card">
                <h3>China-Bangladesh Connection</h3>
                <p>We help connect businesses, students and opportunities across borders.</p>
            </div>

        </div>

    </section>


    <!-- Contact Section -->
    <section class="contact">

        <h2>Let's Connect!</h2>

        <p>
            Looking for cargo shipping, product sourcing,
            student admission or a business tour in China?
            We are ready to help.
        </p>

        <p>
            WhatsApp: +8801720481734
        </p>

        <a href="contact.php">Contact Us</a>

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