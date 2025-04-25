<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js -->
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
                "session-stats upcoming-sessions session-summary"
                "progress-chart booking-comparison booking-comparison";
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
        }
        .top-players-list {
    list-style-type: none;
    padding: 0;
    margin: 0;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    max-height: 250px;
    overflow-y: auto; /* Add this line to enable vertical scrolling */
    padding-right: 5px; /* Add some padding for the scrollbar */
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
            border-color: #ff1744;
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
        .box-session-stats {
            grid-area: session-stats;
        }

        .box-upcoming-sessions {
            grid-area: upcoming-sessions;
        }

        .box-session-summary {
            grid-area: session-summary;
        }

        .box-progress-chart {
            grid-area: progress-chart;
        }

        .box-booking-comparison {
            grid-area: booking-comparison;
            grid-column: span 1;
        }

        /* Chart styling */
        canvas {
            max-width: 100%;
            height: 180px !important;
        }

        /* Session stats styling */
        .box-session-stats p {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
            padding: 10px;
            background: #252525;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .box-session-stats p:hover {
            background: #2c2c2c;
            transform: translateX(5px);
        }

        .box-session-stats span {
            font-weight: 600;
            color: #ff1744;
            font-size: 18px;
        }

        /* Upcoming sessions styling */
        .box-upcoming-sessions ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            max-height: 220px;
            
        }

        .box-upcoming-sessions li {
            padding: 12px;
            margin-bottom: 12px;
            background: #252525;
            border-radius: 8px;
            border-left: 3px solid #ff1744;
            transition: all 0.2s ease;
        }

        .box-upcoming-sessions li:hover {
            background: #2c2c2c;
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        /* Top Players styling */
.top-players-list {
    list-style-type: none;
    padding: 0;
    margin: 0;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    max-height: 250px;
}

.player-info {
    display: flex;
    align-items: center;
    padding: 15px;
    border-radius: 10px;
    background-color: #252525;
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #333;
}

.player-info:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    border-color: #ff1744;
}

.player-image {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
    border: 3px solid #333;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}

.player-details {
    flex: 1;
}

.player-name {
    font-size: 16px;
    font-weight: 600;
    color: #f0f0f0;
    margin-bottom: 5px;
}

.session-count {
    font-size: 14px;
    color: #ff1744;
    font-weight: 500;
}

.view-all-link {
    display: inline-block;
    margin-top: 15px;
    color: #ff1744;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
}

.view-all-link:hover {
    color: #ff4569;
    transform: translateX(5px);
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
                    "session-stats upcoming-sessions"
                    "session-summary progress-chart"
                    "booking-comparison booking-comparison";
                grid-template-columns: 1fr 1fr;
            }

            .box-booking-comparison {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-areas:
                    "session-stats"
                    "upcoming-sessions"
                    "session-summary"
                    "progress-chart"
                    "booking-comparison";
                grid-template-columns: 1fr;
            }
            
            .box-booking-comparison {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

<div class="dashboard">
    <br/>
    <header>
        <h3>Welcome to the Coach's Portal!</h3>
    </header>

    <div class="dashboard-grid">
        <!-- Session Statistics Box -->
        <div class="box box-session-stats">
            <h4>Session Statistics</h4>
            <p>Completed Sessions This Month: <span id="monthlySessions"><?php echo $data['sessionStats']->monthly_sessions; ?></span></p>
            <p>Total Completed Sessions: <span id="totalSessions"><?php echo $data['sessionStats']->total_sessions; ?></span></p>
        </div>

        <!-- Upcoming Sessions Box -->
        <div class="box box-upcoming-sessions">
            <h4>Upcoming Sessions</h4>
            <ul id="upcomingSessions">
                <?php if (!empty($data['upcomingSessions'])): ?>
                    <?php foreach($data['upcomingSessions'] as $session): ?>
                        <li>
                            <?php echo date('F j, Y', strtotime($session->date)) . ' - ' . 
                                  date('g:i A', strtotime($session->startTime)) . ' - ' . 
                                  $session->type . ' with ' . 
                                  $session->firstName . ' ' . $session->lastName; ?>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No upcoming sessions</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Session Types Comparison Box -->
        <div class="box box-session-summary">
            <h4>Monthly Session Comparison</h4>
            <canvas id="sessionChart"></canvas>
        </div> 

        <!-- Net Booking Progress Box -->
        <div class="box box-progress-chart">
            <h4>Session Progress</h4>
            <canvas id="progressChart"></canvas>
        </div>

        <!-- Booking Comparison Box -->
        <!-- Replace the existing Booking Comparison Box with this Top Players Box -->
<div class="box box-booking-comparison">
    <h4>Top Players</h4>
    <ul class="top-players-list">
        <?php if (!empty($data['topClients'])): ?>
            <?php 
            // Limit to first 5 players
            $topFivePlayers = array_slice($data['topClients'], 0, 5);
            foreach($topFivePlayers as $player): 
            ?>
                <li>
                    <div class="player-info">
        
                        <div class="player-details">
                            <p class="player-name"><?php echo htmlspecialchars($player->firstName . ' ' . $player->lastName); ?></p>
                            <p class="session-count"><?php echo htmlspecialchars($player->session_count); ?> sessions</p>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No player data available</li>
        <?php endif; ?>
    </ul>
    <a href="/Gpa-frontend/coachSessions" class="view-all-link">View All Sessions →</a>
</div>

    </div>
</div>

<script>
    // Set Chart.js defaults for dark theme
    Chart.defaults.color = '#b0b0b0';
    Chart.defaults.borderColor = '#333';

    var sessionData = <?php 
        $labels = [];
        $counts = [];
        foreach($data['monthlyTypes'] as $type) {
            $labels[] = $type->type;
            $counts[] = $type->session_count;
        }
        echo json_encode([
            'labels' => $labels,
            'counts' => $counts
        ]);
    ?>;

// Replace the existing sessionChart code with this:
// Replace the existing sessionChart code with this:
var ctx1 = document.getElementById('sessionChart').getContext('2d');
var sessionChart = new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: [
            <?php 
            if (!empty($data['sessionsByMonth'])) {
                $labels = array_map(function($month) { 
                    return "'" . $month->month_name . "'"; 
                }, $data['sessionsByMonth']);
                echo implode(', ', $labels);
            } else {
                echo "'No Data'";
            }
            ?>
        ],
        datasets: [{
            label: 'Sessions per Month',
            data: [
                <?php 
                if (!empty($data['sessionsByMonth'])) {
                    $counts = array_map(function($month) { 
                        return $month->session_count; 
                    }, $data['sessionsByMonth']);
                    echo implode(', ', $counts);
                } else {
                    echo "0";
                }
                ?>
            ],
            backgroundColor: [
                'rgba(255, 23, 68, 0.7)', 
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)'
            ],
            borderColor: [
                'rgba(255, 23, 68, 1)', 
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: {
        indexAxis: 'x', // Changed to 'x' to make the chart vertical with months on x-axis
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)'
                },
                title: {
                    display: true,
                    text: 'Number of Sessions',
                    color: '#b0b0b0'
                }
            },
            x: {
                grid: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Month',
                    color: '#b0b0b0'
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' sessions';
                    }
                }
            }
        }
    }
});



var ctx2 = document.getElementById('progressChart').getContext('2d');
var progressChart = new Chart(ctx2, {
    type: 'line',
    data: {
        labels: [
            <?php
            if (!empty($data['sessionProgress'])) {
                $labels = array_map(function($month) { 
                    return "'" . $month->month_name . "'"; 
                }, $data['sessionProgress']);
                echo implode(', ', $labels);
            } else {
                echo "'No Data'";
            }
            ?>
        ],
        datasets: [{
            label: 'Sessions Progress',
            data: [
                <?php 
                if (!empty($data['sessionProgress'])) {
                    $counts = array_map(function($month) { 
                        return $month->session_count; 
                    }, $data['sessionProgress']);
                    echo implode(', ', $counts);
                } else {
                    echo "0";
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
                ticks: {
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)'
                },
                title: {
                    display: true,
                    text: 'Number of Sessions',
                    color: '#b0b0b0'
                }
            },
            x: {
                grid: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Month',
                    color: '#b0b0b0'
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' sessions';
                    }
                }
            }
        }
    }
});


    var ctx3 = document.getElementById('clientComparisonChart').getContext('2d');
    var clientChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: [
                <?php 
                if (!empty($data['topClients'])) {
                    $labels = array_map(function($client) { 
                        return "'" . $client->firstName . " " . $client->lastName . "'"; 
                    }, $data['topClients']);
                    echo implode(', ', $labels);
                } else {
                    echo "'No Clients'";
                }
                ?>
            ],
            datasets: [{
                data: [
                    <?php 
                    if (!empty($data['topClients'])) {
                        $counts = array_map(function($client) { 
                            return $client->session_count; 
                        }, $data['topClients']);
                        echo implode(', ', $counts);
                    } else {
                        echo "1";
                    }
                    ?>
                ],
                backgroundColor: ['rgba(255, 23, 68, 0.7)', 'rgba(54, 162, 235, 0.7)', 'rgba(255, 206, 86, 0.7)'],
                borderColor: ['rgba(255, 23, 68, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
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
                            return label + ': ' + value + ' sessions (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>