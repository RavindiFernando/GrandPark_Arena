<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/admin/home/home.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->

    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Grand Park Arena Admin Dashboard</h1>
            <p>Welcome back! Here's an overview of the latest stats and activities.</p>
        </header>

        <div class="dashboard-grid">
            <!-- Overview Cards -->
            <div class="box overview-box">
                <h3>Total Players</h3>
                <p class="count">150</p>
                <p>Academy Players: <span>100</span></p>
                <p>General Players: <span>50</span></p>
            </div>
            <div class="box overview-box">
                <h3>Active Coaches</h3>
                <p class="count">15</p>
                <p>Sessions this month: <span>180</span></p>
            </div>
            <div class="box overview-box">
                <h3>Upcoming Events</h3>
                <p class="count">2</p>
                <p>Next: <span>Winter Splash (10 Dec 2024)</span></p>
            </div>
            <div class="box overview-box">
                <h3>New Registrations</h3>
                <p class="count">25</p>
                <p>Last Month: <span>20</span></p>
            </div>

            <!-- Detailed Sections 
            <div class="box detailed-box">
                <h3>Top Coaches</h3>
                <div class="list coaches-list">
                    <div class="coach-item">
                        <img src="/GPA-FrontEnd/public/images/coaches/coach1.jpg" alt="Coach 1">
                        <div>
                            <p class="coach-name">Vajira Sampath</p>
                            <p>Sessions: <span>80</span></p>
                        </div>
                    </div>
                    <div class="coach-item">
                        <img src="/GPA-FrontEnd/public/images/coaches/coach2.jpg" alt="Coach 2">
                        <div>
                            <p class="coach-name">John Doe</p>
                            <p>Sessions: <span>75</span></p>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="box chart-box">
                <h3>Player Distribution</h3>
                <canvas id="playerChart"></canvas>
            </div>

            <div class="box chart-box">
                <h3>Monthly Player Growth</h3>
                <canvas id="growthChart"></canvas>
            </div>

            <div class="box events-box">
                <h3>Upcoming Tournaments</h3>
                <ul>
                    <li>
                        <strong>Winter Splash</strong>
                        <p>Date: 10 December 2024</p>
                        <p>Days Left: <span class="days-left" data-date="2024-12-10"></span></p>
                    </li>
                    <li>
                        <strong>King of Thrones</strong>
                        <p>Date: 15 January 2025</p>
                        <p>Days Left: <span class="days-left" data-date="2025-01-15"></span></p>
                    </li>
                </ul>
            </div>

            <!--
            <div class="box reports-box">
                <h3>Generate Reports</h3>
                <p>Monthly or Yearly Summary</p>
                <button class="btn">Generate Report</button>
            </div> -->
        </div>
    </div>

    <script>
        // Example charts using Chart.js
        const playerCtx = document.getElementById('playerChart').getContext('2d');
        const playerChart = new Chart(playerCtx, {
            type: 'pie',
            data: {
                labels: ['Academy Players', 'General Players'],
                datasets: [{
                    label: 'Player Distribution',
                    data: [100, 50],
                    backgroundColor: ['#3498db', '#e74c3c']
                }]
            }
        });

        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const growthChart = new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: ['July', 'August', 'September', 'October', 'November'],
                datasets: [{
                    label: 'New Players',
                    data: [15, 20, 12, 18, 25],
                    borderColor: '#9B0000',
                    fill: false
                }]
            }
        });

        // Calculate days left for events
        function calculateDaysLeft(dateString) {
            const eventDate = new Date(dateString);
            const today = new Date();
            const timeDiff = eventDate - today;
            return Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
        }

        document.querySelectorAll('.days-left').forEach(el => {
            const daysLeft = calculateDaysLeft(el.dataset.date);
            el.textContent = daysLeft > 0 ? `${daysLeft} days` : 'Event Started';
        });
    </script>
</body>

</html>
