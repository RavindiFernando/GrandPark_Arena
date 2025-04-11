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
                <br>
            </div>
        <?php endforeach; ?>
    </div>
</div>

            <!-- Sessions Box -->
            <div class="box box-sessions">
                <h4>Session Summary- <?php echo date('F Y'); ?></h4>
                <canvas id="sessionsChart"></canvas>
            </div>

            <!-- Progress Box -->
            <div class="box box-progress">
    <h4>Session Progress - <?php echo date('F Y'); ?></h4>
    <p>Total Sessions Completed: 
        <?php 
            if (isset($data['sessionStats']) && isset($data['sessionStats']['total_completed'])) {
                echo htmlspecialchars($data['sessionStats']['total_completed']);
            } else {
                echo '0';
            }
        ?>
    </p>
    <canvas id="progressChart"></canvas>
</div>


            <!-- Net Booking Summary Box -->
            <div class="box box-net-booking">
                <h4>Net Booking Summary - <?php echo date('F Y'); ?></h4>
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
    // Session Summary Chart - Weekly data
    var ctx1 = document.getElementById('sessionsChart').getContext('2d');
    
    <?php if (isset($data['sessionStats']['weekly_data']) && !empty($data['sessionStats']['weekly_data'])): ?>
        var weekLabels = [];
        var coachingData = [];
        var netBookingData = [];
        
        <?php foreach ($data['sessionStats']['weekly_data'] as $week): ?>
            weekLabels.push('Week <?php echo $week->week_number; ?>');
            coachingData.push(<?php echo $week->coaching_sessions; ?>);
            netBookingData.push(<?php echo $week->net_bookings; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        var weekLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        var coachingData = [0, 0, 0, 0];
        var netBookingData = [0, 0, 0, 0];
    <?php endif; ?>
    
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: weekLabels,
            datasets: [{
                label: 'Private Coaching Sessions',
                data: coachingData,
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

    // Progress Overview Chart - Monthly progress
    var ctx2 = document.getElementById('progressChart').getContext('2d');
    
    <?php if (isset($data['sessionStats']['monthly_progress']) && !empty($data['sessionStats']['monthly_progress'])): ?>
        var monthLabels = [];
        var progressData = [];
        
        <?php foreach ($data['sessionStats']['monthly_progress'] as $progress): ?>
            monthLabels.push('<?php echo date("M", mktime(0, 0, 0, $progress->month, 1, $progress->year)); ?>');
            progressData.push(<?php echo $progress->session_count; ?>);
        <?php endforeach; ?>
    <?php else: ?>
        var monthLabels = ['Jan', 'Feb', 'Mar', 'Apr'];
        var progressData = [0, 0, 0, 0];
    <?php endif; ?>
    
    new Chart(ctx2, {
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

    // Net Booking Summary Chart
    var ctx3 = document.getElementById('netBookingChart').getContext('2d');
    new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: weekLabels,
            datasets: [{
                label: 'Net Bookings',
                data: netBookingData,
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

    // Academy Sessions Pie Chart - This would need additional data from backend
// Academy Sessions Pie Chart
var ctx4 = document.getElementById('academySessionsChart').getContext('2d');

<?php if (isset($data['academySessionTypes']) && !empty($data['academySessionTypes'])): ?>
    var sessionLabels = [];
    var sessionData = [];
    var backgroundColors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];
    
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
    var backgroundColors = ['#FF6384', '#36A2EB', '#FFCE56'];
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
                position: 'top'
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
