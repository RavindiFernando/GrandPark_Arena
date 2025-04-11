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
                <h4>Sessions & Net Bookings Summary - <?php echo date('F Y'); ?></h4>
                <canvas id="combinedChart"></canvas>
            </div>

            <!-- Progress Box -->
            <div class="box box-progress">
    <h4>Session Progress - <?php echo date('F Y'); ?></h4>
    <p>Total Sessions Completed: <?php echo $data['sessionStats']['total_completed']; ?></p>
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
    <div class="tournament-list">
        <?php foreach ($data['tournaments'] as $tournament): ?>
            <div class="tournament">
                <p><strong><?php echo htmlspecialchars($tournament->tournamentName); ?></strong></p>
                <p>Date: <?php echo date("d F Y", strtotime($tournament->startDate)); ?></p>
                <p>Days Left: <span class="days-left" data-date="<?php echo $tournament->startDate; ?>"></span></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

            <!-- Top Coaches Box -->
<!-- Top Coaches Box -->
<div class="box box-coaches">
    <h4>Top Coaches</h4>
    <br/>
    <ul>
        <?php if(isset($data['coaches']) && !empty($data['coaches'])): ?>
            <?php foreach($data['coaches'] as $coach): ?>
                <li class="coach-info">
                    <img src="/GPA-FrontEnd/<?php echo htmlspecialchars($coach->image); ?>" alt="<?php echo htmlspecialchars($coach->name); ?>" class="coach-image">
                    <div class="coach-details">
                        <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        <span class="sessions-booked">Charge per Hour: $<?php echo htmlspecialchars($coach->chargePerHour); ?></span>
                    </div>
                </li>
                <br/><br/>
            <?php endforeach; ?>
        <?php else: ?>

        <?php endif; ?>
    </ul>
</div>

        </div>
    </div>

    <script>
    // Combined Chart for Session Summary and Net Booking Summary
    var ctxCombined = document.getElementById('combinedChart').getContext('2d');
    
    // Process weekly data
    var weekLabels = [];
    var coachingData = [];
    var netBookingData = [];
    
    <?php if (!empty($data['sessionStats']['weekly_data'])): ?>
        <?php foreach($data['sessionStats']['weekly_data'] as $week): ?>
            weekLabels.push('Week <?php echo $week->week_number; ?>');
            coachingData.push(<?php echo $week->coaching_sessions; ?>);
            netBookingData.push(<?php echo $week->net_bookings; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        weekLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        coachingData = [0, 0, 0, 0];
        netBookingData = [0, 0, 0, 0];
    <?php endif; ?>
    
    new Chart(ctxCombined, {
        type: 'bar',
        data: {
            labels: weekLabels,
            datasets: [
                {
                    label: 'Private Coaching Sessions',
                    data: coachingData,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Net Bookings',
                    data: netBookingData,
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
    
    // Process monthly progress data
    var monthLabels = [];
    var progressData = [];
    
    <?php if (!empty($data['sessionStats']['monthly_progress'])): ?>
        <?php foreach(array_reverse($data['sessionStats']['monthly_progress']) as $progress): ?>
            monthLabels.push('<?php echo date("M", mktime(0, 0, 0, $progress->month, 1, $progress->year)); ?>');
            progressData.push(<?php echo $progress->session_count; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        monthLabels = ['Jan', 'Feb', 'Mar', 'Apr'];
        progressData = [0, 0, 0, 0];
    <?php endif; ?>
    
    new Chart(ctxProgress, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Sessions Progress',
                data: progressData,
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

    // Function to calculate days left
    function calculateDaysLeft(dateString) {
        const tournamentDate = new Date(dateString);
        const today = new Date();
        const timeDifference = tournamentDate - today;
        const daysLeft = Math.ceil(timeDifference / (1000 * 3600 * 24)); // Convert milliseconds to days
        return daysLeft;
    }

    // Update the days left for each tournament
    document.querySelectorAll('.days-left').forEach(element => {
        const tournamentDate = element.getAttribute('data-date');
        const daysLeft = calculateDaysLeft(tournamentDate);
        element.textContent = daysLeft > 0 ? daysLeft : 'Event Started';
    });
</script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
