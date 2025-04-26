<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Dark Theme Dashboard - Black, Dark Grey, and Red */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(0, 0, 0);
            color: #e0e0e0;
        }

        header {
            background: linear-gradient(135deg,rgb(16, 16, 16),rgb(34, 34, 34));
            padding: 20px 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            margin-bottom: 25px;
            border-bottom: 2px solid rgb(114, 0, 0);
            border-radius: 0 0 12px 12px;
            z-index: 10;
            transition: all 0.3s ease-in-out;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        header:hover {
            box-shadow: 0 6px 30px rgba(255, 30, 86, 0.3);
            transform: translateY(-2px);
        }

        header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color:rgb(219, 219, 219);
        }

        .dashboard {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-areas:
            "reports events tournaments "
                "players coaches coaches"
                "stats dashboard last-month";
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
        }

        /* Box styling */
        .box {
            background:rgb(27, 27, 27);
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
            background: linear-gradient(to right,#ffffff,#626262);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid;
            border-image: linear-gradient(to right, rgb(202, 2, 2), #000) 1;
        }

        /* Dashboard cards */
        .box-events { grid-area: events; }
        .box-tournaments { grid-area: tournaments; }
        .box-stats { grid-area: stats; }
        .box-reports { grid-area: reports; }
        .box-dashboard { grid-area: dashboard; }
        .box-last-month { grid-area: last-month; }
        .box-players { 
            grid-area: players; 
            max-height: 180px; /* Reduced size as requested */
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

        /* Player stats */
        .player-stats {
            display: flex;
            flex-direction: column;
            border-left: 2px solid;
            border-image: linear-gradient(to right, #ca0202, #000) 1;
            gap: 10px;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 12px;
            background: #252525;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .stat-item:hover {
            background: #333;
            transform: translateX(5px);
        }

        .stat-label {
            font-size: 14px;
            color: #b0b0b0;
        }

        .stat-value {
            font-size: 16px;
            font-weight: 600;
            color:rgb(228, 226, 226);
        }

        /* Event and tournament styling */
        .event-list, .tournament-list {
            display: grid;
            gap: 15px;
            max-height: 250px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .event, .tournament {
            background: #252525;
            border-radius: 10px;
            padding: 15px;
            border-left: 3px solid rgb(151, 0, 30);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }

        .event:hover, .tournament:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .event p, .tournament p {
            margin: 5px 0;
            font-size: 14px;
            color: #d0d0d0;
        }

        .event-title, .tournament-title {
            color: #f0f0f0;
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .days-left, .tournament-days-left {
            display: inline-block;
            font-weight: 600;
            color:#fff;
        }

        /* Coaches styling */
        .box-coaches ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            max-height: 250px;
            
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
            border-color: #ff1744;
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
            color:rgb(165, 164, 164);
            margin-bottom: 5px;
        }

        .charge-rate {
            font-size: 14px;
            color:rgb(255, 255, 255);
            font-weight: 500;
        }

        /* Button styling */
        .btn {
            background: linear-gradient(135deg, #eaeaea, #ffffff);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-block;
            margin-top: 10px;
        }

        .btn:hover {
            background: linear-gradient(135deg, #ff4569, #ff1744);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 23, 68, 0.3);
        }

        /* View all links */
        .view-all-link {
            display: inline-block;
            margin-top: 15px;
            color: #e0e0e0;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .view-all-link:hover {
            color: #ffffff;
            transform: translateX(5px);
        }

    
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-areas:
                "events tournaments"
                    "stats reports"
                    "players coaches"
                    "dashboard last-month";
                grid-template-columns: 1fr 1fr;
            }

            .box-coaches {
                grid-column: span 1;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-areas:
                    "events"
                    "tournaments"
                    "stats"
                    "players"
                    "coaches"
                    "reports"
                    "dashboard"
                    "last-month";
                grid-template-columns: 1fr;
            }
            
            .box-coaches {
                grid-column: span 1;
            }
        }

        /* Session list styling */
.session-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 250px;
    overflow-y: auto;
    padding-right: 5px;
}

.session-item {
    display: flex;
    background: #252525;
    border-radius: 10px;
    padding: 12px;
    border-left: 3px solidrgb(174, 0, 35);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: transform 0.2s;
}

.session-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.session-time {
    background: #333;
    color: #fff;
    padding: 8px;
    border-radius: 6px;
    font-weight: 600;
    min-width: 80px;
    text-align: center;
    margin-right: 12px;
    align-self: center;
}

.session-details {
    flex: 1;
}

.session-type {
    font-weight: 600;
    color: #f0f0f0;
    margin-bottom: 5px;
    font-size: 15px;
}

.session-player, .session-coach, .session-venue {
    font-size: 13px;
    color: #d0d0d0;
    margin: 3px 0;
}

.no-sessions {
    color: #999;
    text-align: center;
    padding: 20px 0;
    font-style: italic;
}

.session-list::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.session-list::-webkit-scrollbar-track {
    background: #252525;
    border-radius: 4px;
}

.session-list::-webkit-scrollbar-thumb {
    background: #444;
    border-radius: 4px;
}

.session-list::-webkit-scrollbar-thumb:hover {
    background:rgb(170, 169, 170);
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

    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="dashboard">
        <br/>
        <header>
            <h3>Grand Park Arena Manager's Portal</h3>
        </header>

        <div class="dashboard-grid">
        <div class="box box-reports">
    <h4>Today's Upcoming Sessions</h4>
    
    <?php if (!empty($data['todaySessions'])): ?>
        <div class="session-list">
            <?php foreach ($data['todaySessions'] as $session): ?>
                <div class="session-item">
                    <div class="session-time">
                        <?php echo date('h:i A', strtotime($session->startTime)); ?>
                    </div>
                    <div class="session-details">
                        <p class="session-type"><?php echo htmlspecialchars($session->type); ?></p>
                        <p class="session-player">
                            <strong>Player:</strong> <?php echo htmlspecialchars($session->firstName . ' ' . $session->lastName); ?>
                        </p>
                        <?php if (!empty($session->coachName)): ?>
                            <p class="session-coach">
                                <strong>Coach:</strong> <?php echo htmlspecialchars($session->coachName); ?>
                            </p>
                        <?php endif; ?>
                        <p class="session-venue">
                            <strong>Venue:</strong> <?php echo htmlspecialchars($session->venue); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-sessions">No more sessions scheduled for today</p>
    <?php endif; ?>
    
    <a href="/Gpa-frontend/managerSessions" class="view-all-link">View All Sessions →</a>
</div>
            <div class="box box-events">
                <h4>Outdoor Space Reservation</h4>
                <div class="event-list">
                    <?php if (!empty($data['events'])): ?>
                        <?php foreach ($data['events'] as $event): ?>
                            <div class="event">
                                <p class="event-title"><strong><?php echo htmlspecialchars($event->event_type); ?></strong></p>
                                <p>Date: <?php echo date("d F Y", strtotime($event->date)); ?></p>
                                <p>Days Left: <span class="days-left" data-date="<?php echo htmlspecialchars($event->date); ?>"></span></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No upcoming events found</p>
                    <?php endif; ?>
                </div>
                <a href="/GPA-FrontEnd/ManagerEvent" class="view-all-link">View Reservation →</a>
                
                <!--<a href="/GPA-FrontEnd/ManagerEvent/managingvent" class="view-all-link">Manage Request →</a>-->
            </div>

            <!-- Tournaments Box -->
            <div class="box box-tournaments">
                <h4>Upcoming Tournaments</h4>
                <div class="tournament-list">
                    <?php if (!empty($data['tournaments'])): ?>
                        <?php foreach ($data['tournaments'] as $tournament): ?>
                            <div class="tournament">
                                <p class="tournament-title"><strong><?php echo htmlspecialchars($tournament->tournamentName); ?></strong></p>
                                <p>Date: <?php echo date("d F Y", strtotime($tournament->startDate)); ?></p>
                                <p>Days Left: <span class="tournament-days-left" data-date="<?php echo htmlspecialchars($tournament->startDate); ?>"></span></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No upcoming tournaments found</p>
                    <?php endif; ?>
                </div>
                <a href="/Gpa-frontend/pages/Table_scheduleMatch" class="view-all-link">Manage Tournaments →</a>
            </div>

            <!-- Stats Box -->
            

            <!-- Top Coaches Box -->
            <div class="box box-coaches">
                <h4>Top Coaches</h4>
                <ul>
                    <?php if (!empty($data['coaches'])): ?>
                        <?php foreach ($data['coaches'] as $coach): ?>
                            <li>
                                <div class="coach-info">
                                    <img src="<?php echo htmlspecialchars($coach->image); ?>" 
                                         alt="<?php echo htmlspecialchars($coach->name); ?>" 
                                         class="coach-image"
                                         onerror="this.src='/GPA-FrontEnd/public/images/default-coach.png'">
                                    <div class="coach-details">
                                        <p class="coach-name"><?php echo htmlspecialchars($coach->name); ?></p>
                                        <p class="charge-rate">Rs<?php echo htmlspecialchars($coach->chargePerHour); ?> per hour</p>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No coach data available</li>
                    <?php endif; ?>
                </ul>
                <a href="/Gpa-frontend/coaches" class="view-all-link">View All Coaches →</a>
            </div>

            <div class="box box-stats">
                <h4>Yearly Player Growth</h4>
                <canvas id="statsChart"></canvas>
            </div>

            <div class="box box-players">
                <h4>Players</h4>
                <div class="player-stats">
                    <div class="stat-item">
                        <span class="stat-label">Total Players:</span>
                        <span class="stat-value"><?php echo isset($data['players']['total']) ? $data['players']['total'] : 0; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Academy Players:</span>
                        <span class="stat-value"><?php echo isset($data['players']['academy']) ? $data['players']['academy'] : 0; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">General Players:</span>
                        <span class="stat-value"><?php echo isset($data['players']['general']) ? $data['players']['general'] : 0; ?></span>
                    </div>
                </div>
                <a href="<?php echo URLROOT; ?>pages/Table_scheduleMatch" class="view-all-link">Manage Players →</a>
            </div>
            <!-- Replace the Reports Box with Today's Sessions Box -->



            <!-- Dashboard Overview Box -->
            <div class="box box-dashboard">
                <h4>Academy players by Age Category</h4>
                <canvas id="overviewChart"></canvas>
            </div>

            <!-- Last Month Box -->
            <div class="box box-last-month">
                <h4>New Players By Month</h4>
                <canvas id="lastMonthChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Function to calculate days left for events
        function calculateDaysLeft(dateString) {
            const eventDate = new Date(dateString);
            const today = new Date();
            const timeDifference = eventDate - today;
            const daysLeft = Math.ceil(timeDifference / (1000 * 3600 * 24));
            return daysLeft;
        }

        // Update the days left for each event
        document.querySelectorAll('.days-left').forEach(element => {
            const eventDate = element.getAttribute('data-date');
            const daysLeft = calculateDaysLeft(eventDate);
            
            if (daysLeft <= 0) {
                element.textContent = 'Event Started';
                element.style.color = '#fff';
            } else if (daysLeft <= 7) {
                element.textContent = daysLeft + ' days';
                element.style.color = '#fff';
            } else {
                element.textContent = daysLeft + ' days';
            }
        });

        // Update the days left for each tournament
        document.querySelectorAll('.tournament-days-left').forEach(element => {
            const tournamentDate = element.getAttribute('data-date');
            const daysLeft = calculateDaysLeft(tournamentDate);
            
            if (daysLeft <= 0) {
                element.textContent = 'Tournament Started';
                element.style.color = '#fff';
            } else if (daysLeft <= 7) {
                element.textContent = daysLeft + ' days';
                element.style.color = '#fff';
            } else {
                element.textContent = daysLeft + ' days';
            }
        });

        // Set Chart.js defaults for dark theme
        Chart.defaults.color = '#b0b0b0';
        Chart.defaults.borderColor = '#333';

        // Chart for Players by Age Category
        var ctx = document.getElementById('overviewChart').getContext('2d');
        var overviewChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    <?php 
                    if (!empty($data['playersByAgeCategory'])) {
                        $labels = array_map(function($item) { 
                            return "'" . $item->ageCategory . "'"; 
                        }, $data['playersByAgeCategory']);
                        echo implode(', ', $labels);
                    } else {
                        echo "'Under 10', 'Under 13', 'Under 15', 'Under 18'";
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Number of Players',
                    data: [
                        <?php 
                        if (!empty($data['playersByAgeCategory'])) {
                            $counts = array_map(function($item) { 
                                return $item->player_count; 
                            }, $data['playersByAgeCategory']);
                            echo implode(', ', $counts);
                        } else {
                            echo "0, 0, 0, 0";
                        }
                        ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 23, 68, 0.7)',
                        'rgba(62, 169, 169, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(152, 125, 205, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 23, 68, 1)',
                        'rgb(47, 132, 132)',
                        'rgba(255, 159, 64, 1)',
                        'rgb(160, 125, 228)'
                    ],
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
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

        // Chart for New Players by Month
        var ctx2 = document.getElementById('lastMonthChart').getContext('2d');
        var lastMonthChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: [
                    <?php 
                    if (!empty($data['monthlyNewPlayers'])) {
                        $labels = array_map(function($item) { 
                            return "'" . $item->month_name . "'"; 
                        }, $data['monthlyNewPlayers']);
                        echo implode(', ', $labels);
                    } else {
                        echo "'No Data'";
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Academy Players',
                    data: [
                        <?php 
                        if (!empty($data['monthlyNewPlayers'])) {
                            $counts = array_map(function($item) { 
                                return $item->academy_players; 
                            }, $data['monthlyNewPlayers']);
                            echo implode(', ', $counts);
                        } else {
                            echo "0";
                        }
                        ?>
                    ],
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'General Players',
                    data: [
                        <?php 
                        if (!empty($data['monthlyNewPlayers'])) {
                            $counts = array_map(function($item) { 
                                return $item->general_players; 
                            }, $data['monthlyNewPlayers']);
                            echo implode(', ', $counts);
                        } else {
                            echo "0";
                        }
                        ?>
                    ],
                    backgroundColor: 'rgba(165, 88, 187, 0.86)',
                    borderColor: 'rgb(149, 89, 164)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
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

        // Chart for Yearly Player Growth
        var ctx3 = document.getElementById('statsChart').getContext('2d');
        var statsChart = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: [
                    <?php 
                    if (!empty($data['yearlyPlayerGrowth'])) {
                        $labels = array_map(function($item) { 
                            return "'" . $item->year . "'"; 
                        }, $data['yearlyPlayerGrowth']);
                        echo implode(', ', $labels);
                    } else {
                        echo "'No Data'";
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Players',
                    data: [
                        <?php 
                        if (!empty($data['yearlyPlayerGrowth'])) {
                            $counts = array_map(function($item) { 
                                return $item->player_count; 
                            }, $data['yearlyPlayerGrowth']);
                            echo implode(', ', $counts);
                        } else {
                            echo "0";
                        }
                        ?>
                    ],
                    borderColor: '#922013',
                    backgroundColor: 'rgba(255, 23, 68, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: 'rgb(176, 29, 0)',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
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

    <?php include APPROOT . '/views/components/footer.php'; ?>
</body>

</html>