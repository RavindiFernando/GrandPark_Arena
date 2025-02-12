<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Player Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/home/home.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #000;
        }

        header {
            text-align: center;
            background-color: #333;
            color: white;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        .dashboard {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-areas:
                "events tournaments"
                "sessions-net progress"
                "coaches coaches";
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        /* Individual Box Styles */
        .box {
            background: #d3d3d3;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            min-height: 90px;
        }

        .box h4 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        canvas {
            max-width: 100%;
            height: 150px;
        }

        /* Coaches Box */
        .box-coaches ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        .coach-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .coach-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }

        .coach-details {
            display: flex;
            flex-direction: column;
        }

        .coach-name {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .sessions-booked {
            font-size: 14px;
            color: #666;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-areas:
                    "events"
                    "tournaments"
                    "sessions-net"
                    "progress"
                    "coaches";
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="dashboard">
        <header>
            <h3>Welcome to the Player Portal!</h3>
        </header>
        <br/>
        <div class="dashboard-grid">
            <!-- Combined Chart Box -->
            <div class="box box-sessions-net">
                <h4>Sessions & Net Bookings Summary</h4>
                <canvas id="combinedChart"></canvas>
            </div>

            <!-- Progress Box -->
            <div class="box box-progress">
                <h4>Session Progress</h4>
                <p>Total Sessions Completed: 20</p>
                <canvas id="progressChart"></canvas>
            </div>
            <!-- Events Box -->
            <div class="box box-events">
    <h4>Events</h4>
    <?php if (isset($data['events2'])): ?>
        <p>Events Booked: <?php echo $data['events2']['total']; ?></p>
        <p>Upcoming Events: <?php echo $data['events2']['upcoming']; ?></p>
    <?php else: ?>
        <p>Events Booked: 0</p>
        <p>Upcoming Events: 0</p>
    <?php endif; ?>
</div>



            <!-- Tournaments Box -->
            <div class="box box-tournaments">
                <h4>Upcoming Tournaments</h4>
                <p>Winter Splash: 10 Dec 2024</p>
                <p>King of Thrones: 15 Jan 2025</p>
            </div>

            <!-- Top Coaches Box -->
            <div class="box box-coaches">
                <h4>Top Coaches</h4>
                <br/>
                <ul>
                    <li class="coach-info">
                        <img src="/GPA-FrontEnd/public/images/coach1.jpeg" alt="Coach 1" class="coach-image">
                        <div class="coach-details">
                            <span class="coach-name">Vajira Sampath</span>
                            <span class="sessions-booked">Sessions: 25</span>
                        </div>
                    </li>
                    <br/><br/>
                    <li class="coach-info">
                        <img src="/GPA-FrontEnd/public/images/coach3.webp" alt="Coach 2" class="coach-image">
                        <div class="coach-details">
                            <span class="coach-name">John Doe</span>
                            <span class="sessions-booked">Sessions: 18</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Combined Chart for Session Summary and Net Booking Summary
        var ctxCombined = document.getElementById('combinedChart').getContext('2d');
        new Chart(ctxCombined, {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [
                    {
                        label: 'Private Coaching Sessions',
                        data: [3, 5, 4, 6],
                        backgroundColor: 'rgba(75, 192, 192, 0.7)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Net Bookings',
                        data: [2, 3, 4, 5],
                        backgroundColor: 'rgba(255, 159, 64, 0.7)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Chart for Progress Overview
        var ctxProgress = document.getElementById('progressChart').getContext('2d');
        new Chart(ctxProgress, {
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
    </script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
