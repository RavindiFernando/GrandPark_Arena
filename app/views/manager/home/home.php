<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/home/home.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Add Chart.js -->
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'admin');
</script>
    <div class="dashboard">
        <header>
            <h3>Welcome to the Grand Park Arena Manager's Portal!</h3>
        </header>
        <div class="dashboard-grid">
            <div class="box box-coaches">
                <h4>Top Coaches</h4>
                <ul>
                    <li>Coach 1: 80%</li>
                    <li>Coach 2: 75%</li>
                    <li>Coach 3: 70%</li>
                </ul>
            </div>
            
            <!-- Players Box -->
            <div class="box box-players">
                <h4>Players</h4>
                <p>Total Players: 150</p>
            </div>

            <!-- Upcoming Events Box -->
            <div class="box box-events">
                <h4>Upcoming Events</h4>
                <ul>
                    <li>Event 1: December 2024</li>
                    <li>Event 2: January 2025</li>
                </ul>
            </div>

            <!-- Tournaments Box -->
            <div class="box box-tournaments">
                <h4>Tournaments</h4>
                <p>Upcoming Tournaments</p>
            </div>

            <!-- Stats Box -->
            <div class="box box-stats">
                <h4>Stats</h4>
                <canvas id="statsChart"></canvas>
            </div>

            <!-- Reports Box -->
            <div class="box box-reports">
                <h4>Reports</h4>
                <p>Monthly Reports</p>
                <button class="btn">Generate Report</button>
            </div>

            <!-- Dashboard Overview Box -->
            <div class="box box-dashboard">
                <h4>Dashboard Overview</h4>
                <p>Total Overview Stats</p>
                <!-- Example chart -->
                <canvas id="overviewChart"></canvas>
            </div>
            
            <!-- Last Month Box -->
            <div class="box box-last-month">
                <h4>Last Month</h4>
                <p>Summary of Last Month's Performance</p>
                <canvas id="lastMonthChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Example for chart data initialization using Chart.js
        var ctx = document.getElementById('overviewChart').getContext('2d');
        var overviewChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May'],
                datasets: [{
                    label: 'Performance Overview',
                    data: [10, 20, 30, 40, 50],
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        var ctx2 = document.getElementById('lastMonthChart').getContext('2d');
        var lastMonthChart = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Wins', 'Losses', 'Draws'],
                datasets: [{
                    data: [12, 5, 2],
                    backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56']
                }]
            }
        });

        var ctx3 = document.getElementById('statsChart').getContext('2d');
        var statsChart = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Player Performance',
                    data: [25, 45, 35, 60],
                    borderColor: '#FF5733',
                    fill: false
                }]
            }
        });
    </script>
</body>
</html>
