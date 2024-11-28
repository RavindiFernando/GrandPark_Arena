<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Player Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/home.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'academy-player');
    </script> -->

    <div class="dashboard">
        <header>
            <h3>Welcome to the Academy Player Portal!</h3>
        </header>
        <br/>
        <div class="dashboard-grid">
            <!-- Events Box -->
            <div class="box box-events">
                <h4>Events</h4>
                <p>Events Booked: 3</p>
                <p>Upcoming Events: 2</p>
            </div>

            <!-- Tournaments Box -->
            <div class="box box-tournaments">
                <h4>Upcoming Tournaments</h4>
                <p>Winter Splash: 10 Dec 2024</p>
                <p>King of Thrones: 15 Jan 2025</p>
            </div>

            <!-- Sessions Box -->
            <div class="box box-sessions">
                <h4>Session Summary</h4>
                <canvas id="sessionsChart"></canvas>
            </div>

            <!-- Progress Box -->
            <div class="box box-progress">
                <h4>Session Progress</h4>
                <p>Total Sessions Completed: 20</p>
                <canvas id="progressChart"></canvas>
            </div>

            <!-- Net Booking Summary Box -->
            <div class="box box-net-booking">
                <h4>Net Booking Summary</h4>
                <canvas id="netBookingChart"></canvas>
            </div>

            <!-- Academy Sessions Box -->
            <div class="box box-academy-sessions">
                <h4>Academy Sessions</h4>
                <canvas id="academySessionsChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Session Summary Chart
        var ctx1 = document.getElementById('sessionsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Private Coaching Sessions',
                    data: [3, 5, 4, 6],
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Progress Overview Chart
        var ctx2 = document.getElementById('progressChart').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                datasets: [{
                    label: 'Sessions Progress',
                    data: [5, 7, 10, 20],
                    borderColor: '#9B0000',
                    fill: false
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Net Booking Summary Chart
        var ctx3 = document.getElementById('netBookingChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Net Bookings',
                    data: [2, 3, 4, 5],
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Academy Sessions Pie Chart
        var ctx4 = document.getElementById('academySessionsChart').getContext('2d');
        new Chart(ctx4, {
            type: 'pie',
            data: {
                labels: ['Technical', 'Tactical', 'Fitness'],
                datasets: [{
                    data: [40, 35, 25], // Example data
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    </script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
