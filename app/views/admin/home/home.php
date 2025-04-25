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
            border-bottom: 2px solid rgb(147, 1, 1);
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

        .dashboard-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #f0f0f0;
        }

        .dashboard-header p {
            margin-top: 5px;
            font-size: 14px;
            color: #b0b0b0;
        }

        .dashboard-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        .box h3, .box h4 {
            font-size: 16px;
            font-weight: 600;
            color: #f0f0f0;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }

        /* Chart styling */
        canvas {
            max-width: 100%;
            height: 220px !important;
        }

        .chart-box {
            grid-column: span 1;
        }

        /* Overview cards */
        .overview-box {
            display: flex;
            flex-direction: column;
        }

        .overview-box .count {
            font-size: 32px;
            font-weight: 700;
            color:rgb(233, 233, 233);
            margin: 5px 0;
        }

        .overview-box p {
            margin: 5px 0;
            font-size: 14px;
            color:rgb(244, 244, 244);
        }

        .overview-box p span {
            font-weight: 600;
            color:rgb(255, 255, 255);
        }

        /* Event styling */
        .event-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .event {
            background: #252525;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #ff1744;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            margin-bottom: 15px;
        }

        .event p {
            margin: 5px 0;
            font-size: 14px;
            color: #d0d0d0;
        }

        .event p strong {
            color: #f0f0f0;
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .days-left {
            display: inline-block;
            font-weight: 600;
            color: #ff1744;
        }

        /* Tournament styling */
        .events-box ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .events-box li {
            background: #252525;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #ff1744;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            margin-bottom: 15px;
        }

        .events-box li strong {
            color: #f0f0f0;
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .events-box li p {
            margin: 5px 0;
            font-size: 14px;
            color: #d0d0d0;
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

        /* Scrollbar styling */
        /*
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
        }*/

        /* Responsive design */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .chart-box {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-box {
                grid-column: span 1;
            }
        }

        /* Scrollbar styling */
        /*
::-webkit-scrollbar {
    width: 8px;
    height: 20px;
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
}*/

    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="dashboard-container">
        <br/>
        <header class="dashboard-header">
            <div>
                <h1>Grand Park Arena Admin Dashboard</h1>
                <p>Welcome back! Here's an overview of the latest stats and activities.</p>
            </div>
        </header>

        <div class="dashboard-grid">
            <!-- Overview Cards -->
            <div class="box overview-box">
                <h3>Total Players</h3>
                <?php if (!empty($data['players'])): ?>
                    
                    <p class="count"><?php echo htmlspecialchars($data['players']['total']); ?></p>
                    <br>
                    <br>
                    <p>Academy Players: <span><?php echo htmlspecialchars($data['players']['academy']); ?></span></p>
                    <br>
                    <p>General Players: <span><?php echo htmlspecialchars($data['players']['general']); ?></span></p>
                <?php else: ?>
                    <p class="count">0</p>
                    <p>Academy Players: <span>0</span></p>
                    <br>
                    <p>General Players: <span>0</span></p>
                <?php endif; ?>
            </div>

            <div class="box overview-box">
    <h3>Active Coaches</h3>
    <?php if (!empty($data['coaches'])): ?>
        <p class="count"><?php echo htmlspecialchars($data['coaches'][0]->total_count); ?></p>
        <p>Top Coach: <span><?php echo htmlspecialchars($data['coaches'][0]->name); ?></span></p>
        <p>Other Coaches: </p>
        <ul style="list-style-type: none; padding-left: 0;">
            <?php for($i = 1; $i < count($data['coaches']); $i++): ?>
                <li><span style="color: grey;"><?php echo htmlspecialchars($data['coaches'][$i]->name); ?></span></li>
                
            <?php endfor; ?>
        </ul>
    <?php else: ?>
        <p class="count">0</p>
        <p>No coaches found</p>
    <?php endif; ?>
</div>

<!--
            <div class="box overview-box">
                <h4>Upcoming Events</h4>
                <div class="event-list">
                    <?php if (!empty($data['events'])): ?>
                        <?php foreach ($data['events'] as $event): ?>
                            <div class="event">
                                <p><strong><?php echo htmlspecialchars($event->event_type); ?></strong></p>
                                <p>Date: <?php echo htmlspecialchars($event->date); ?></p>
                                <p>Days Left: <span class="days-left" data-date="<?php echo htmlspecialchars($event->date); ?>"></span></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No upcoming events found</p>
                    <?php endif; ?>
                </div>
            </div>-->
            
            <div class="box overview-box">
                <h3>New Registrations</h3>
                <?php if (!empty($data['registrations'])): ?>
                    <p class="count"><?php echo htmlspecialchars($data['registrations']['current']['total']); ?></p>
                    <p>Academy Players: <span><?php echo htmlspecialchars($data['registrations']['current']['academy']); ?></span></p>
                    <p>General Players: <span><?php echo htmlspecialchars($data['registrations']['current']['general']); ?></span></p>
                    <p>Last Month: <span><?php echo htmlspecialchars($data['registrations']['last']['total']); ?></span></p>
                <?php else: ?>
                    <p class="count">0</p>
                    <p>Academy Players: <span>0</span></p>
                    <p>General Players: <span>0</span></p>
                    <p>Last Month: <span>0</span></p>
                <?php endif; ?>
            </div>

            <div class="box chart-box">
                <h3>Player Distribution</h3>
                <canvas id="playerChart"></canvas>
            </div>

            <div class="box chart-box">
                <h3>Monthly Player Growth</h3>
                <canvas id="growthChart"></canvas>
            </div>
<!--
            <div class="box events-box">
                <h3>Upcoming Tournaments</h3>
                <?php if (!empty($data['tournaments'])): ?>
                    <ul>
                        <?php foreach ($data['tournaments'] as $tournament): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($tournament->tournamentName); ?></strong>
                                <p>Date: <?php echo htmlspecialchars($tournament->startDate); ?></p>
                                <p>Days Left: <span class="days-left" data-date="<?php echo htmlspecialchars($tournament->startDate); ?>"></span></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No upcoming tournaments found</p>
                <?php endif; ?>
            </div>-->
        </div>
    </div>

    <script>
        // Set Chart.js defaults for dark theme
        Chart.defaults.color = '#b0b0b0';
        Chart.defaults.borderColor = '#333';
        
        // Player Distribution Chart
        const playerCtx = document.getElementById('playerChart').getContext('2d');
        const playerChart = new Chart(playerCtx, {
            type: 'pie',
            data: {
                labels: ['Academy Players', 'General Players'],
                datasets: [{
                    label: 'Player Distribution',
                    data: [
                        <?php echo isset($data['players']) ? $data['players']['academy'] : 0; ?>, 
                        <?php echo isset($data['players']) ? $data['players']['general'] : 0; ?>
                    ],
                    backgroundColor: ['#ff1744', '#2979ff']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        // Growth Chart
const growthCtx = document.getElementById('growthChart').getContext('2d');
const growthChart = new Chart(growthCtx, {
    type: 'line',
    data: {
        labels: [
            <?php 
            if (!empty($data['playerGrowth'])) {
                $labels = array_map(function($item) { 
                    return "'" . $item->month_name . "'"; 
                }, $data['playerGrowth']);
                echo implode(', ', $labels);
            } else {
                // If no data, provide placeholder labels for 5 months
                $currentMonth = date('n');
                $monthNames = [];
                for ($i = 4; $i >= 0; $i--) {
                    $month = ($currentMonth - $i) <= 0 ? ($currentMonth - $i + 12) : ($currentMonth - $i);
                    $monthNames[] = "'" . date('F', mktime(0, 0, 0, $month, 1)) . "'";
                }
                echo implode(', ', $monthNames);
            }
            ?>
        ],
        datasets: [{
            label: 'New Players',
            data: [
                <?php 
                if (!empty($data['playerGrowth'])) {
                    $counts = array_map(function($item) { 
                        return $item->new_players; 
                    }, $data['playerGrowth']);
                    echo implode(', ', $counts);
                } else {
                    // If no data, provide placeholder values
                    echo "0, 0, 0, 0, 0";
                }
                ?>
            ],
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
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)'
                },
                title: {
                    display: true,
                    text: 'Number of New Players',
                    color: '#b0b0b0'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        },
        plugins: {
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(30, 30, 30, 0.9)',
                titleColor: '#ff1744',
                bodyColor: '#ffffff',
                borderColor: '#333',
                borderWidth: 1
            },
            legend: {
                labels: {
                    color: '#b0b0b0'
                }
            }
        }
    }
});

        // Calculate days left for events
        function calculateDaysLeft(dateString) {
            const eventDate = new Date(dateString);
            const today = new Date();
            const timeDiff = eventDate - today;
            const daysLeft = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
            return daysLeft;
        }

        // Update days left and add appropriate styling
        document.querySelectorAll('.days-left').forEach(element => {
            const tournamentDate = element.getAttribute('data-date');
            const daysLeft = calculateDaysLeft(tournamentDate);
            
            if (daysLeft <= 0) {
                element.textContent = 'Started';
                element.className = 'days-left badge badge-green';
            } else {
                element.textContent = `${daysLeft} days`;
                
                // Add badge styling based on urgency
                if (daysLeft <= 7) {
                    element.className = 'days-left badge badge-red';
                } else if (daysLeft <= 30) {
                    element.className = 'days-left badge badge-orange';
                } else {
                    element.className = 'days-left badge badge-blue';
                }
            }
        });
    </script>
</body>

</html>