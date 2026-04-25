<?php
require_once '../config.php';
$page_title = 'Our Solutions';
include '../header.php';
include '../navbar.php';
?>

<main class="page-content">
    <div class="container">
        <h1>Our Comprehensive Solutions</h1>
        
        <div class="solutions-list">
            <div class="solution-item">
                <div class="solution-icon">🛣️</div>
                <div class="solution-content">
                    <h2>All-Weather Road Construction</h2>
                    <p>Building durable roads using modern technology that withstand extreme weather conditions.</p>
                    <ul>
                        <li>Concrete and asphalt roads</li>
                        <li>Proper drainage systems</li>
                        <li>Regular maintenance schedule</li>
                    </ul>
                </div>
            </div>
            
            <div class="solution-item">
                <div class="solution-icon">🏗️</div>
                <div class="solution-content">
                    <h2>Community Participation</h2>
                    <p>Involving local communities in planning, construction, and maintenance.</p>
                    <ul>
                        <li>Village-level committees</li>
                        <li>Local employment generation</li>
                        <li>Transparent fund utilization</li>
                    </ul>
                </div>
            </div>
            
            <div class="solution-item">
                <div class="solution-icon">🌿</div>
                <div class="solution-content">
                    <h2>Eco-Friendly Practices</h2>
                    <p>Sustainable road construction that preserves the environment.</p>
                    <ul>
                        <li>Tree plantation along roads</li>
                        <li>Soil erosion control</li>
                        <li>Use of recycled materials</li>
                    </ul>
                </div>
            </div>
            
            <div class="solution-item">
                <div class="solution-icon">📱</div>
                <div class="solution-content">
                    <h2>Technology Integration</h2>
                    <p>Using modern tech for better planning and monitoring.</p>
                    <ul>
                        <li>GIS mapping of villages</li>
                        <li>Drone surveillance of progress</li>
                        <li>Mobile app for complaints</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="success-metrics">
            <h2>Success Metrics</h2>
            <div class="metrics-grid">
                <div class="metric">
                    <div class="metric-number">500+</div>
                    <div class="metric-label">Villages Connected</div>
                </div>
                <div class="metric">
                    <div class="metric-number">2000+ km</div>
                    <div class="metric-label">Roads Constructed</div>
                </div>
                <div class="metric">
                    <div class="metric-number">95%</div>
                    <div class="metric-label">Villager Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>