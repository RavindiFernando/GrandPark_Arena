<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Academy-Player', 'General-Player']) // Accept both player types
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
        /* Dark Theme Dashboard */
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
            border-bottom: 2px solid #9B0000;
            border-radius: 0 0 12px 12px;
            z-index: 10;
            transition: all 0.3s ease-in-out;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        header:hover {
            box-shadow: 0 6px 30px rgba(155, 0, 0, 0.3);
            transform: translateY(-2px);
        }

        header h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #f0f0f0;
        }

        .dashboard {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* Events list styling */
        .events-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 15px;
            max-height: 200px;
            overflow-y: auto;
        }

        .event-item {
            display: flex;
            background: #252525;
            border-radius: 10px;
            padding: 12px;
            border-left: 4px solid #9B0000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .event-item:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .event-date {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #333;
            border-radius: 8px;
            padding: 8px;
            margin-right: 12px;
            min-width: 50px;
            text-align: center;
        }

        .event-date .day {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .event-date .month {
            font-size: 12px;
            color: #ccc;
            text-transform: uppercase;
        }

        .event-details {
            flex: 1;
        }

        .event-details h5 {
            margin: 0 0 5px 0;
            font-size: 15px;
            color: #f0f0f0;
        }

        .event-time,
        .event-venue {
            font-size: 13px;
            color: #d0d0d0;
            margin: 3px 0;
        }

        .event-time i,
        .event-venue i {
            margin-right: 5px;
            color: #9B0000;
        }

        .event-status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            margin-top: 5px;
            font-weight: 500;
        }

        .event-status-badge.confirmed {
            background-color: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
        }

        .event-status-badge.pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: #FFC107;
        }

        .event-status-badge.declined {
            background-color: rgba(244, 67, 54, 0.2);
            color: #F44336;
        }

        .no-events {
            text-align: center;
            padding: 20px 0;
            color: #999;
        }

        .book-event-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            background-color: #9B0000;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            transition: background-color 0.2s;
        }

        .book-event-btn:hover {
            background-color: #c70000;
        }

        /* Add scrollbar styling for events list */
        .events-list::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .events-list::-webkit-scrollbar-track {
            background: #252525;
            border-radius: 4px;
        }

        .events-list::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 4px;
        }

        .events-list::-webkit-scrollbar-thumb:hover {
            background: #9B0000;
        }


        .dashboard-grid {
            display: grid;
            grid-template-areas:
                "events sessions tournaments"
                "progress net-booking academy-sessions"
                "coaches coaches coaches";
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
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            border-color: #9B0000;
        }

        .box h4 {
            font-size: 18px;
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

        .box-tournaments {
            grid-area: tournaments;
        }

        .box-sessions {
            grid-area: sessions;
        }

        .box-progress {
            grid-area: progress;
        }

        .box-net-booking {
            grid-area: net-booking;
        }

        .box-academy-sessions {
            grid-area: academy-sessions;
        }

        .box-coaches {
            grid-area: coaches;
            grid-column: span 3;
        }

        /* Chart styling */
        canvas {
            max-width: 100%;
            height: 190px !important;
        }

        /* Number highlights */
        .metric-value {
            font-size: 32px;
            font-weight: 700;
            color: #fff;
            margin: 5px 0;
        }

        .metric-label {
            font-size: 14px;
            color: #fff;
            margin-bottom: 5px;
        }

        .metric-container {
            margin-bottom: 20px;
        }

        /* Tournament styling */
        .tournament-list {
            max-height: 250px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .tournament {
            background: #252525;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #9B0000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 12px;
            transition: transform 0.2s;
        }

        .tournament:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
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
            background-color: rgba(155, 0, 0, 0.2);
            color: #fff;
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-color: #9B0000;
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
            color: rgb(230, 190, 190);
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sessions-booked:before {
            content: "Rs";
            margin-right: 2px;
        }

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
                    "events sessions"
                    "progress net-booking"
                    "tournaments academy-sessions"
                    "coaches coaches";
                grid-template-columns: 1fr 1fr;
            }

            .box-coaches {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-areas:
                    "events"
                    "sessions"
                    "progress"
                    "net-booking"
                    "tournaments"
                    "academy-sessions"
                    "coaches";
                grid-template-columns: 1fr;
            }

            .box-coaches {
                grid-column: span 1;
            }
        }

        .session-item {
            background: #252525;
            border-radius: 10px;

            border-left: 4px solid #9B0000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 12px;
            transition: transform 0.2s;
        }

        .session-item:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .session-item .metric-label {
            margin: 5px 0;
            font-size: 14px;
            color: #d0d0d0;
            margin-left: 8px;
        }
    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="dashboard">
        <br />
        <header>
            <h3>
                <?php if (in_array($_SESSION['user_role'], ['Academy-Player'])): ?>
                    Academy Player Dashboard
                <?php else: ?>
                    Player Dashboard
                <?php endif; ?>
            </h3>
        </header>

        <div class="dashboard-grid">

            <div class="box box-events">
                <h4>Outdoor Space Reservation</h4>
                <div class="events-list">
                    <?php if (isset($data['upcomingEvents']) && !empty($data['upcomingEvents'])): ?>
                        <?php foreach ($data['upcomingEvents'] as $event): ?>
                            <div class="event-item">
                                <div class="event-date">
                                    <span class="day"><?php echo date('d', strtotime($event->date)); ?></span>
                                    <span class="month"><?php echo date('M', strtotime($event->date)); ?></span>
                                </div>
                                <div class="event-details">
                                    <h5><?php echo htmlspecialchars($event->event_type); ?></h5>
                                    <p class="event-time">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('h:i A', strtotime($event->time_from)); ?> -
                                        <?php echo date('h:i A', strtotime($event->time_to)); ?>
                                    </p>
                                    <div class="event-status-badge <?php echo strtolower($event->status); ?>">
                                        <?php echo ucfirst($event->status); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    
                    <?php endif; ?>
                </div>
                <div class="metric-container">
                    <div class="metric-label">Completed Reservation</div>
                    <div class="metric-value"><?php echo isset($data['events2']) ? $data['events2']['total'] : 0; ?></div>
                    <span class="badge badge-red">This Month</span>
                </div>
            </div>




            <!-- Sessions Box -->
            <!-- Sessions Box -->
            <div class="box box-sessions">
                <h4>Upcoming sessions - <?php echo date('F Y'); ?></h4>
                <?php if (!empty($data['upcomingSessions'])): ?>
                    <?php foreach ($data['upcomingSessions'] as $session): ?>
                        <div class="session-item">
                            <div class="metric-label">Date: <?php echo date('d M Y', strtotime($session->date)); ?></div>
                            <div class="metric-label">Time: <?php echo date('h:i A', strtotime($session->startTime));  ?></div>
                            <div class="metric-label">Coach: <?php echo htmlspecialchars($session->coachName); ?></div>
                            <div class="metric-label">Type: <?php echo htmlspecialchars($session->type); ?></div>
                            <div class="metric-label">Venue: <?php echo htmlspecialchars($session->venue); ?></div>
                            <hr style="border-color: #333; margin: 10px 0;">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="metric-label">No upcoming sessions scheduled.</div>
                <?php endif; ?>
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


            <!-- Progress Box -->
            <div class="box box-progress">
                <h4>Session Progress - <?php echo date('F Y'); ?></h4>
                <div class="metric-container">
                    <div class="metric-label">Total Sessions Completed</div>
                    <div class="metric-value">
                        <?php
                        if (isset($data['sessionStats']) && isset($data['sessionStats']['total_completed'])) {
                            echo htmlspecialchars($data['sessionStats']['total_completed']);
                        } else {
                            echo '0';
                        }
                        ?>
                    </div>
                </div>
                <canvas id="progressChart"></canvas>
            </div>

            <!-- Net Booking Summary Box -->
            <div class="box box-net-booking">
                <h4>Net Booking & Private Coaching Summary - <?php echo date('F Y'); ?></h4>
                <canvas id="netBookingChart"></canvas>
            </div>

            <!-- Academy Sessions Box -->
            <div class="box box-academy-sessions">
                <h4>Sessions</h4>
                <canvas id="academySessionsChart"></canvas>
            </div>

            <!-- Top Coaches Box -->
            <div class="box box-coaches">
                <h4>Top Coaches</h4>
                <ul>
                    <?php if (isset($data['coaches']) && !empty($data['coaches'])): ?>
                        <?php foreach ($data['coaches'] as $coach): ?>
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
        // Set Chart.js defaults for dark theme
        Chart.defaults.color = '#b0b0b0';
        Chart.defaults.borderColor = '#333';

        const neonColors = {
            sessionsChart: {
                background: 'rgba(223, 55, 55, 0.68)',
                border: 'rgb(255, 25, 0)',
                gradient: {
                    start: 'rgba(0, 255, 255, 0.2)',
                    end: 'rgba(0, 150, 255, 0.7)'
                }
            },
            progressChart: {
                line: 'rgb(214, 199, 199)',
                background: 'rgba(223, 55, 55, 0.68)',
                gradient: {
                    start: 'rgba(10, 7, 10, 0.8)',
                    end: 'rgba(200, 0, 255, 0.4)'
                }
            },
            netBookingChart: {
                background: 'rgba(195, 0, 255, 0.75)',
                border: 'rgba(255, 0, 0, 0.75)',
                gradient: {
                    start: 'rgba(255, 50, 0, 0.8)',
                    end: 'rgba(255, 0, 50, 0.7)'
                }
            },
            academySessionsChart: [
                '#00FFFF', // Neon cyan
                '#FF00FF', // Neon magenta
                '#FF0000', // Neon red
                '#FFFF00', // Neon yellow
                '#FF9900', // Neon orange
                '#FF0099' // Neon pink
            ],
            // Add the red-white gradient definition
            redWhiteGradient: {
                stops: [{
                        position: 0,
                        color: 'rgba(255, 0, 0, 0.9)'
                    }, // Vibrant red at top
                    {
                        position: 0.5,
                        color: 'rgba(255, 120, 120, 0.8)'
                    }, // Pinkish red in middle
                    {
                        position: 1,
                        color: 'rgba(255, 230, 230, 0.7)'
                    } // Light pink/white at bottom
                ]
            }
        };



        // Function to calculate days left
        function calculateDaysLeft(dateString) {
            const tournamentDate = new Date(dateString);
            const today = new Date();
            const timeDifference = tournamentDate - today;
            const daysLeft = Math.ceil(timeDifference / (1000 * 3600 * 24));
            return daysLeft;
        }

        // Update the days left for each tournament with badge styling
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




        // Progress Overview Chart - Monthly progress
        var ctx2 = document.getElementById('progressChart').getContext('2d');

        <?php if (isset($data['sessionStats']['monthly_progress']) && !empty($data['sessionStats']['monthly_progress'])): ?>
            var progressMonthLabels = [];
            var progressData = [];

            <?php foreach ($data['sessionStats']['monthly_progress'] as $progress): ?>
                progressMonthLabels.push('<?php echo date("M Y", mktime(0, 0, 0, $progress->month, 1, $progress->year)); ?>');
                progressData.push(<?php echo $progress->session_count; ?>);
            <?php endforeach; ?>
        <?php else: ?>
            var progressMonthLabels = ['No Data'];
            var progressData = [0];
        <?php endif; ?>

        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: progressMonthLabels,
                datasets: [{
                    label: 'Sessions Progress',
                    data: progressData,
                    borderColor: neonColors.progressChart.line,
                    backgroundColor: neonColors.progressChart.background,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: neonColors.progressChart.line,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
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
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Current Month',
                        color: '#b0b0b0',
                        font: {
                            size: 12
                        }
                    }
                }
            }
        });
        // Net Booking Summary Chart
        // Combined Chart for Session Summary and Net Booking Summary
        var ctxCombined = document.getElementById('netBookingChart').getContext('2d');

        // Process monthly data
        var monthLabels = [];
        var coachingData = [];
        var netBookingData = [];

        <?php if (!empty($data['sessionStats']['monthly_data'])): ?>
            <?php foreach ($data['sessionStats']['monthly_data'] as $month): ?>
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
                datasets: [{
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
        // Academy Sessions Pie Chart
        var ctx4 = document.getElementById('academySessionsChart').getContext('2d');

        <?php if (isset($data['academySessionTypes']) && !empty($data['academySessionTypes'])): ?>
            var sessionLabels = [];
            var sessionData = [];
            var backgroundColors = neonColors.academySessionsChart;

            <?php
            $i = 0;
            foreach ($data['academySessionTypes'] as $type):
            ?>
                sessionLabels.push('<?php echo htmlspecialchars($type->sessionType); ?>');
                sessionData.push(<?php echo $type->session_count; ?>);
            <?php
                $i++;
            endforeach;
            ?>
        <?php else: ?>
            var sessionLabels = ['Technical', 'Tactical', 'Fitness'];
            var sessionData = [0, 0, 0];
            var backgroundColors = neonColors.academySessionsChart.slice(0, 3);
        <?php endif; ?>


        new Chart(ctx4, {
            type: 'pie',
            data: {
                labels: sessionLabels,
                datasets: [{
                    data: sessionData,
                    backgroundColor: backgroundColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>

</html>