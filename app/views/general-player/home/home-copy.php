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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="dashboard">
        <header>
            <div class="welcome-container">
                <h3><i class="fas fa-tachometer-alt"></i> Welcome to the Player Portal!</h3>
            </div>
        </header>
        
        <div class="dashboard-grid">
            <!-- Sessions & Net Bookings -->
            <div class="box box-sessions-net">
                <div class="box-header">
                    <h4><i class="fas fa-calendar-check"></i> Sessions & Net Bookings</h4>
                    <span class="date-indicator"><?php echo date('F Y'); ?></span>
                </div>
                <div class="chart-container">
                    <canvas id="combinedChart"></canvas>
                </div>
            </div>

            <!-- Progress Box -->
            <div class="box box-progress">
                <div class="box-header">
                    <h4><i class="fas fa-chart-line"></i> Session Progress</h4>
                    <span class="date-indicator"><?php echo date('F Y'); ?></span>
                </div>
                <div class="stat-highlight">
                    <span class="stat-number"><?php echo $data['sessionStats']['total_completed']; ?></span>
                    <span class="stat-label">Total Sessions Completed</span>
                </div>
                <div class="chart-container">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>
            
            <!-- Events Box -->
            <div class="box box-events">
                <div class="box-header">
                    <h4><i class="fas fa-calendar-day"></i> Events</h4>
                </div>
                <div class="events-stats">
                    <?php if (isset($data['events2'])): ?>
                        <div class="event-stat">
                            <span class="stat-number"><?php echo $data['events2']['total']; ?></span>
                            <span class="stat-label">Events Booked</span>
                        </div>
                        <div class="event-stat">
                            <span class="stat-number"><?php echo $data['events2']['upcoming']; ?></span>
                            <span class="stat-label">Upcoming Events</span>
                        </div>
                    <?php else: ?>
                        <div class="event-stat">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Events Booked</span>
                        </div>
                        <div class="event-stat">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Upcoming Events</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tournaments Box -->
            <div class="box box-tournaments">
                <div class="box-header">
                    <h4><i class="fas fa-trophy"></i> Upcoming Tournaments</h4>
                </div>
                <div class="tournament-list">
                    <?php foreach ($data['tournaments'] as $tournament): ?>
                        <div class="tournament">
                            <div class="tournament-name"><?php echo htmlspecialchars($tournament->tournamentName); ?></div>
                            <div class="tournament-details">
                                <div class="tournament-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo date("d F Y", strtotime($tournament->startDate)); ?>
                                </div>
                                <div class="tournament-countdown">
                                    <i class="fas fa-hourglass-half"></i>
                                    <span class="days-left" data-date="<?php echo $tournament->startDate; ?>"></span> days left
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Top Coaches Box -->
            <div class="box box-coaches">
                <div class="box-header">
                    <h4><i class="fas fa-users"></i> Top Coaches</h4>
                </div>
                <div class="coaches-list">
                    <?php if(isset($data['coaches']) && !empty($data['coaches'])): ?>
                        <?php foreach($data['coaches'] as $coach): ?>
                            <div class="coach-card">
                                <div class="coach-info">
                                    <img src="<?php echo htmlspecialchars($coach->image); ?>" alt="<?php echo htmlspecialchars($coach->name); ?>" class="coach-image">
                                    <div class="coach-details">
                                        <div class="coach-name"><?php echo htmlspecialchars($coach->name); ?></div>
                                        <div class="coach-rate">
                                            <i class="fas fa-dollar-sign"></i>
                                            <?php echo htmlspecialchars($coach->chargePerHour); ?>/hour
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-coaches">No coaches available at this time.</div>
                    <?php endif; ?>
                </div>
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
                    backgroundColor: 'rgba(53, 162, 235, 0.7)',
                    borderColor: 'rgba(53, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Net Bookings',
                    data: netBookingData,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#e0e0e0',
                        font: {
                            family: "'Poppins', sans-serif",
                            size: 12
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        color: '#b0b0b0',
                        font: {
                            family: "'Poppins', sans-serif"
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: '#b0b0b0',
                        font: {
                            family: "'Poppins', sans-serif"
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                }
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
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#e0e0e0',
                        font: {
                            family: "'Poppins', sans-serif",
                            size: 12
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        color: '#b0b0b0',
                        font: {
                            family: "'Poppins', sans-serif"
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: '#b0b0b0',
                        font: {
                            family: "'Poppins', sans-serif"
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                }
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