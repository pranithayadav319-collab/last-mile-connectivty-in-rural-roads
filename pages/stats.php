<?php
require_once '../config.php';
$page_title = 'Statistics';
include '../header.php';
include '../navbar.php';
?>

<main class="page-content">
    <div class="container">
        <h1>Project Statistics</h1>
        
        <div class="stats-dashboard" id="stats-dashboard">
            <!-- Stats loaded from JSON -->
        </div>
        
        <div class="stats-charts">
            <h2>Year-wise Progress</h2>
            <canvas id="progressChart"></canvas>
        </div>
        
        <div class="state-wise-stats">
            <h2>State-wise Coverage</h2>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>State</th>
                        <th>Villages Connected</th>
                        <th>Roads Built (km)</th>
                        <th>Completion %</th>
                    </tr>
                </thead>
                <tbody id="stateStats">
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Load statistics from JSON file
fetch('../assets/data/stats.json')
    .then(response => response.json())
    .then(data => {
        // Display stats in dashboard
        const dashboard = document.getElementById('stats-dashboard');
        dashboard.innerHTML = `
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
        
        // Populate state-wise table
        const stateTable = document.getElementById('stateStats');
        data.state_wise.forEach(state => {
            stateTable.innerHTML += `
                <tr>
                    <td>${state.name}</td>
                    <td>${state.villages}</td>
                    <td>${state.roads_km}</td>
                    <td>
                        <div class="progress-bar">
                            <div class="progress" style="width: ${state.completion}%"></div>
                            <span>${state.completion}%</span>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        // Create chart
        const ctx = document.getElementById('progressChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.yearly_progress.years,
                datasets: [{
                    label: 'Roads Built (km)',
                    data: data.yearly_progress.km_built,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            }
        });
    });
</script>

<?php include '../footer.php'; ?>