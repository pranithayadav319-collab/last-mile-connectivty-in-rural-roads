<?php
require_once '../config.php';
$page_title = 'About Us';
include '../header.php';
include '../navbar.php';
?>

<main class="page-content">
    <div class="container">
        <h1>About the Rural Road Project</h1>
        
        <div class="about-section">
            <h2>Our Mission</h2>
            <p>To connect every rural village with all-weather roads, ensuring safe, reliable, and sustainable transportation for all communities.</p>
        </div>
        
        <div class="about-section">
            <h2>Our Vision</h2>
            <p>A India where no village remains disconnected, where rural roads become pathways to prosperity, education, healthcare, and opportunities.</p>
        </div>
        
        <div class="about-section">
            <h2>Our History</h2>
            <p>Launched in 2024, the Rural Road Project has already impacted over 500 villages across 10 states, constructing more than 2000 km of roads.</p>
        </div>
        
        <div class="team-section">
            <h2>Leadership Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="../assets/images/team1.jpg" alt="Team Member">
                    <h3>Dr. Rajesh Kumar</h3>
                    <p>Project Director</p>
                </div>
                <div class="team-member">
                    <img src="../assets/images/team2.jpg" alt="Team Member">
                    <h3>Priya Sharma</h3>
                    <p>Infrastructure Head</p>
                </div>
                <div class="team-member">
                    <img src="../assets/images/team3.jpg" alt="Team Member">
                    <h3>Amit Patel</h3>
                    <p>Community Relations</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>