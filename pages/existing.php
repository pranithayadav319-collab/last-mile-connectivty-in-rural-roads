<?php
require_once '../config.php';
$page_title = 'Existing Road Networks';
include '../header.php';
include '../navbar.php';
?>

<main class="page-content">
    <div class="container">
        <h1>Existing Rural Road Infrastructure</h1>
        
        <div class="filter-section">
            <label>Filter by State:</label>
            <select id="stateFilter">
                <option value="all">All States</option>
                <option value="up">Uttar Pradesh</option>
                <option value="mp">Madhya Pradesh</option>
                <option value="br">Bihar</option>
                <option value="rj">Rajasthan</option>
            </select>
        </div>
        
        <div class="roads-table-container">
            <table class="roads-table">
                <thead>
                    <tr>
                        <th>Road Name</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Length (km)</th>
                        <th>Status</th>
                        <th>Completion Date</th>
                    </tr>
                </thead>
                <tbody id="roadsList">
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
        
        <div class="map-container">
            <h2>Project Map</h2>
            <div id="map"></div>
            <p class="map-note">Interactive map showing completed and ongoing projects</p>
        </div>
    </div>
</main>

<script>
// Sample road data
const roadsData = [
    { name: "Sundergarh Link Road", state: "up", district: "Lucknow", length: 45, status: "Completed", date: "2024-01-15" },
    { name: "Balrampur Connector", state: "up", district: "Balrampur", length: 32, status: "Ongoing", date: "2024-06-30" },
    { name: "Jabalpur Rural Road", state: "mp", district: "Jabalpur", length: 28, status: "Completed", date: "2023-12-10" },
    { name: "Gaya Access Road", state: "br", district: "Gaya", length: 52, status: "Planned", date: "2025-03-01" },
    { name: "Jaipur Village Link", state: "rj", district: "Jaipur", length: 38, status: "Ongoing", date: "2024-08-20" }
];

function displayRoads(filter = "all") {
    const tbody = document.getElementById("roadsList");
    tbody.innerHTML = "";
    
    const filtered = filter === "all" ? roadsData : roadsData.filter(road => road.state === filter);
    
    filtered.forEach(road => {
        const statusClass = road.status.toLowerCase();
        tbody.innerHTML += `
            <tr>
                <td>${road.name}</td>
                <td>${road.state.toUpperCase()}</td>
                <td>${road.district}</td>
                <td>${road.length} km</td>
                <td><span class="status-badge ${statusClass}">${road.status}</span></td>
                <td>${road.date}</td>
            </tr>
        `;
    });
}

document.getElementById("stateFilter").addEventListener("change", (e) => {
    displayRoads(e.target.value);
});

displayRoads();
</script>

<?php include '../footer.php'; ?>