// Mobile Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add active class to current navigation link
    const currentLocation = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-menu a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentLocation.split('/').pop()) {
            link.classList.add('active');
        }
    });
});

// Load stats preview on homepage
if (document.getElementById('stats-preview')) {
    fetch('assets/data/stats.json')
        .then(response => response.json())
        .then(data => {
            const statsGrid = document.getElementById('stats-preview');
            if (statsGrid) {
                statsGrid.innerHTML = `
                    <div class="stat-card">
                        <h3>Villages Connected</h3>
                        <div class="stat-number">${data.villages_connected}</div>
                    </div>
                    <div class="stat-card">
                        <h3>Roads Built (km)</h3>
                        <div class="stat-number">${data.roads_built_km}</div>
                    </div>
                    <div class="stat-card">
                        <h3>States Covered</h3>
                        <div class="stat-number">${data.states_covered}</div>
                    </div>
                    <div class="stat-card">
                        <h3>Beneficiaries</h3>
                        <div class="stat-number">${data.beneficiaries}</div>
                    </div>
                `;
            }
        })
        .catch(error => console.error('Error loading stats:', error));
}

// Back to top button
const backToTop = document.createElement('button');
backToTop.innerHTML = '↑';
backToTop.id = 'backToTop';
backToTop.style.cssText = `
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: none;
    padding: 10px 15px;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    z-index: 1000;
`;

document.body.appendChild(backToTop);

window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        backToTop.style.display = 'block';
    } else {
        backToTop.style.display = 'none';
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});