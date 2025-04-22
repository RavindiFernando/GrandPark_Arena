<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Dark Theme Dashboard - Black, Dark Grey, and Red */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #121212;
            color: #e0e0e0;
        }

        header {
            background: linear-gradient(135deg, #1e1e1e, #2c2c2c);
            padding: 20px 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            margin-bottom: 25px;
            border-bottom: 2px solid #ff1e56;
            border-radius: 0 0 12px 12px;
            z-index: 10;
            transition: all 0.3s ease-in-out;

            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center;     /* Center vertically */
            text-align: center;      /* Center text inside if it's multiline */
        }

        header:hover {
            box-shadow: 0 6px 30px rgba(255, 30, 86, 0.3);
            transform: translateY(-2px);
        }



        header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #f0f0f0;
        }

        .dashboard {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-areas:
                "rating reviews sentiment"
                "sessions-net progress events"
                "stats stats tournaments";
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
        }

        /* Box styling */
        .box {
            background: #1e1e1e;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            padding: 24px;
            position: relative;
            overflow: hidden;
            border: 1px solid #2a2a2a;
        }

        .box h4 {
            font-size: 16px;
            font-weight: 600;
            color: #f0f0f0;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }

        /* Dashboard cards */
        .box-events {
            grid-area: events;
        }

        .box-stats {
            grid-area: stats;
            grid-column: span 2;
        }

        .box-tournaments {
            grid-area: tournaments;
        }

        .box-sessions-net {
            grid-area: sessions-net;
        }

        .box-progress {
            grid-area: progress;
        }

        .box-coaches {
            grid-area: coaches;
            grid-column: span 2;
        }

        /* Chart styling */
        canvas {
            max-width: 100%;
            height: 180px !important;
        }

        /* Number highlights */
        .metric-value {
            font-size: 32px;
            font-weight: 700;
            color: #ff1744; /* Red accent */
            margin: 5px 0;
        }

        .metric-label {
            font-size: 14px;
            color: #b0b0b0;
            margin-bottom: 5px;
        }

        .metric-container {
            margin-bottom: 20px;
        }

        /* Tournament styling */
        .tournament-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .tournament {
            background: #252525;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #ff1744; /* Red accent */
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .tournament p {
            margin: 5px 0;
            font-size: 14px;
            color: #d0d0d0;
        }

        .tournament p strong {
            color: #f0f0f0;
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .days-left {
            display: inline-block;
            font-weight: 600;
        }

        /* Badge styling */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-blue {
            background-color: rgba(41, 121, 255, 0.2);
            color: #2979ff;
        }

        .badge-green {
            background-color: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
        }

        .badge-orange {
            background-color: rgba(255, 109, 0, 0.2);
            color: #ff6d00;
        }

        .badge-red {
            background-color: rgba(255, 23, 68, 0.2);
            color: #ff1744;
        }

        /* Coaches styling */
        .box-coaches ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .coach-info {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            background-color: #252525;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #333;
        }

        .coach-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            border-color: #ff1744; /* Red accent on hover */
        }

        .coach-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 3px solid #333;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .coach-details {
            flex: 1;
        }

        .coach-name {
            font-size: 16px;
            font-weight: 600;
            color: #f0f0f0;
            margin-bottom: 5px;
        }

        .sessions-booked {
            font-size: 14px;
            color: #ff1744; /* Red accent */
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sessions-booked:before {
            content: "Rs";
            margin-right: 2px;
        }

        /* Stats Summary */
        .summary-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
            flex: 1;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: #ff1744; /* Red accent */
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 13px;
            color: #b0b0b0;
        }

        /* Progress indicator */
        .progress-circle {
            width: 120px;
            height: 120px;
            position: relative;
            margin: 15px auto;
            text-align: center;
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .progress-circle-bg {
            fill: none;
            stroke: #333;
            stroke-width: 10;
        }

        .progress-circle-value {
            fill: none;
            stroke: #ff1744; /* Red accent */
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 0.5s;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 28px;
            font-weight: 700;
            color: #f0f0f0;
        }

        .progress-subtitle {
            font-size: 13px;
            color: #b0b0b0;
            margin-top: 5px;
            text-align: center;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #252525;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive design */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-areas:
                    "rating reviews"
                    "sentiment sessions-net"
                    "progress events"
                    "stats stats"
                    "tournaments tournaments" 
                    "coaches coaches";
                grid-template-columns: 1fr 1fr;
            }

            .box-coaches, .box-stats {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-areas:
                    "rating"
                    "reviews"
                    "sentiment"
                    "sessions-net"
                    "progress"
                    "events"
                    "stats"
                    "tournaments"
                    "coaches";
                grid-template-columns: 1fr;
            }
            
            .box-coaches, .box-stats {
                grid-column: span 1;
            }
            
            .summary-stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .stat-item {
                padding: 10px;
                background: #252525;
                border-radius: 10px;
            }
        }
    </style>
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

<div class="dashboard">
    <br/>
    <header>
        <h3>Player Dashboard</h3>
    </header>

    <div class="dashboard-grid">
        <!-- Sessions & Net Bookings Summary -->
        <div class="box box-sessions-net">
            <h4>Private Sessions & Net Bookings</h4>
            <canvas id="combinedChart"></canvas>
        </div>

        <!-- Session Progress -->
        <div class="box box-progress">
            <h4>Session Progress</h4>
            <div class="metric-container">
                <div class="metric-label">Total Sessions Completed</div>
                <div class="metric-value"><?php echo $data['sessionStats']['total_completed']; ?></div>
            </div>
            <canvas id="progressChart"></canvas>
        </div>

        <!-- Events Box -->
        <div class="box box-events">
            <h4>Events</h4>
            <div class="metric-container">
                <div class="metric-label">Upcoming Events</div>
                <div class="metric-value"><?php echo isset($data['events2']) ? $data['events2']['upcoming'] : 0; ?></div>
                
            </div>
            <div class="metric-container">
                <div class="metric-label">Completed Events </div>
                <div class="metric-value"><?php echo isset($data['events2']) ? $data['events2']['total'] : 0; ?></div>
                <span class="badge badge-red">This Month</span>
            </div>
        </div>

        <!-- New Stats Box (Similar to Events) -->
        <div class="box box-stats">
            <h4>Performance Stats</h4>
            <div class="metric-container">
                <div class="metric-label">Current Ranking</div>
                <div class="metric-value"><?php echo isset($data['playerStats']) ? $data['playerStats']['ranking'] : 0; ?></div>
            </div>
            <div class="metric-container">
                <div class="metric-label">Win Rate </div>
                <div class="metric-value"><?php echo isset($data['playerStats']) ? $data['playerStats']['win_rate'] : 0; ?>%</div>
                <span class="badge badge-green">Last 30 Days</span>
            </div>
            <div class="metric-container">
                <div class="metric-label">Average Score </div>
                <div class="metric-value"><?php echo isset($data['playerStats']) ? $data['playerStats']['avg_score'] : 0; ?></div>
                <span class="badge badge-blue">Season</span>
            </div>
        </div>

        <!-- Tournaments Box -->
        <div class="box box-tournaments">
            <h4>Upcoming Tournaments</h4>
            <div class="tournament-list">
                <?php if (!empty($data['tournaments'])): ?>
                    <?php foreach ($data['tournaments'] as $tournament): ?>
                        <div class="tournament">
                            <p><strong><?php echo htmlspecialchars($tournament->tournamentName); ?></strong></p>
                            <p>Date: <?php echo date("d F Y", strtotime($tournament->startDate)); ?></p>
                            <p>Days Left: <span class="days-left" data-date="<?php echo $tournament->startDate; ?>"></span></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No upcoming tournaments.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Top Coaches Box -->
        <div class="box box-coaches">
            <h4>Top Coaches</h4>
            <ul>
                <?php if(isset($data['coaches']) && !empty($data['coaches'])): ?>
                    <?php foreach($data['coaches'] as $coach): ?>
                        <li class="coach-info">
                            <img src="<?php echo htmlspecialchars($coach->image); ?>" alt="<?php echo htmlspecialchars($coach->name); ?>" class="coach-image">
                            <div class="coach-details">
                                <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                                <span class="sessions-booked"><?php echo htmlspecialchars($coach->chargePerHour); ?> per hour</span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No coaches available</p>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script>
    // Calculate days left
    function calculateDaysLeft(dateString) {
        const tournamentDate = new Date(dateString);
        const today = new Date();
        const timeDifference = tournamentDate - today;
        const daysLeft = Math.ceil(timeDifference / (1000 * 3600 * 24));
        return daysLeft;
    }

    // Update days left and add appropriate styling
    document.querySelectorAll('.days-left').forEach(element => {
        const tournamentDate = element.getAttribute('data-date');
        const daysLeft = calculateDaysLeft(tournamentDate);
        element.textContent = daysLeft > 0 ? daysLeft : 'Started';
        
        // Add badge styling based on urgency
        if (daysLeft <= 7) {
            element.className = 'days-left badge badge-red';
        } else if (daysLeft <= 30) {
            element.className = 'days-left badge badge-orange';
        } else {
            element.className = 'days-left badge badge-blue';
        }
    });

    // Set Chart.js defaults for dark theme
    Chart.defaults.color = '#b0b0b0';
    Chart.defaults.borderColor = '#333';

    // Combined Chart for Session Summary and Net Booking Summary
    var ctxCombined = document.getElementById('combinedChart').getContext('2d');

    // Process monthly data
    var monthLabels = [];
    var coachingData = [];
    var netBookingData = [];

    <?php if (!empty($data['sessionStats']['monthly_data'])): ?>
        <?php foreach($data['sessionStats']['monthly_data'] as $month): ?>
            monthLabels.push('<?php echo $month->month_name; ?>');
            coachingData.push(<?php echo $month->coaching_sessions ?? 0; ?>);
            netBookingData.push(<?php echo $month->net_bookings ?? 0; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        monthLabels = ['No Data'];
        coachingData = [0];
        netBookingData = [0];
    <?php endif; ?>

    new Chart(ctxCombined, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [
                {
                    label: 'Coaching Sessions',
                    data: coachingData,
                    backgroundColor: 'rgba(255, 23, 68, 0.7)',
                    borderColor: 'rgba(255, 23, 68, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'Net Bookings',
                    data: netBookingData,
                    backgroundColor: 'rgba(180, 180, 180, 0.5)',
                    borderColor: 'rgba(180, 180, 180, 0.8)',
                    borderWidth: 1,
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: {
                            size: 11
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Last 5 Months',
                    color: '#b0b0b0',
                    font: {
                        size: 12
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Chart for Progress Overview
    var ctxProgress = document.getElementById('progressChart').getContext('2d');

    // Process monthly progress data
    var progressMonthLabels = [];
    var progressData = [];

    <?php if (!empty($data['sessionStats']['monthly_progress'])): ?>
        <?php foreach($data['sessionStats']['monthly_progress'] as $progress): ?>
            progressMonthLabels.push('<?php echo date("M Y", mktime(0, 0, 0, $progress->month, 1, $progress->year)); ?>');
            progressData.push(<?php echo $progress->session_count; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        progressMonthLabels = ['No data'];
        progressData = [0];
    <?php endif; ?>

    new Chart(ctxProgress, {
        type: 'line',
        data: {
            labels: progressMonthLabels,
            datasets: [{
                label: 'Sessions',
                data: progressData,
                borderColor: '#ff1744',
                backgroundColor: 'rgba(255, 23, 68, 0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#ff1744',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Last 5 Months',
                    color: '#b0b0b0',
                    font: {
                        size: 12
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>