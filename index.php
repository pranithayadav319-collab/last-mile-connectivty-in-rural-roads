<?php
require_once 'config.php';
$page_title = 'Home';
include 'header.php';
include 'navbar.php';
?>

<main>
    <section class="hero">
        <div class="hero-content">
            <h1>Building Better Roads for Rural India</h1>
            <p>Connecting villages, empowering communities, and transforming lives through sustainable infrastructure</p>
            <div class="hero-buttons">
                <a href="pages/about.php" class="btn btn-primary">Learn More</a>
                <a href="pages/contact.php" class="btn btn-secondary">Get Involved</a>
            </div>
        </div>
    </section>
    
    <section class="stats-preview">
        <div class="container">
            <h2>Our Impact So Far</h2>
            <div class="stats-grid" id="stats-preview">
                <!-- Stats loaded dynamically via JavaScript -->
            </div>
        </div>
    </section>
    
    <section class="features">
        <div class="container">
            <h2>Why Rural Roads Matter</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <img src="assets/icons/education-icon.png" alt="Education">
                    <h3>Better Education Access</h3>
                    <p>Children can reach schools safely and on time.</p>
                </div>
                <div class="feature-card">
                    <img src="assets/icons/healthcare-icon.png" alt="Healthcare">
                    <h3>Improved Healthcare</h3>
                    <p>Quick access to medical facilities in emergencies.</p>
                </div>
                <div class="feature-card">
                    <img src="assets/icons/economy-icon.png" alt="Economy">
                    <h3>Economic Growth</h3>
                    <p>Farmers can transport produce to markets easily.</p>
                </div>
                <div class="feature-card">
                    <img src="assets/icons/connectivity-icon.png" alt="Connectivity">
                    <h3>Digital Connectivity</h3>
                    <p>Enables internet and mobile network access.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="cta">
        <div class="container">
            <h2>Join Us in This Mission</h2>
            <p>Together we can transform rural infrastructure and change millions of lives</p>
            <a href="pages/contact.php" class="btn btn-primary">Support the Cause</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>