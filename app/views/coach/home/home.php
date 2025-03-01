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
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/coach/home/home.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js -->
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'coach');
    </script> -->
    <div class="dashboard">
        <header>
            <h3>Welcome to the Coach's Portal!</h3>
        </header>
        <br/>
        <div class="dashboard-grid">
            <!-- Session Statistics Box -->
            <div class="box box-session-stats">
    <h4>Session Statistics</h4>
    <p>Sessions This Month: <span id="monthlySessions"><?php echo $data['sessionStats']->monthly_sessions; ?></span></p>
    <p>Total Sessions: <span id="totalSessions"><?php echo $data['sessionStats']->total_sessions; ?></span></p>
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
            <div class="box box-booking-comparison">
                <h4>Top Clients</h4>
                <canvas id="clientComparisonChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Example Chart.js scripts for each box
        /*
        var ctx1 = document.getElementById('sessionChart').getContext('2d');
        var sessionChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Private', 'Academy'],
                datasets: [{
                    label: 'Sessions per Month',
                    data: [8, 7],
                    backgroundColor: ['rgba(54, 162, 235, 0.7)', 'rgba(255, 99, 132, 0.7)'],
                }]
            },
        });*/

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

var ctx1 = document.getElementById('sessionChart').getContext('2d');
var sessionChart = new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ['Private', 'Academy'],
        datasets: [{
            label: 'Sessions per Month',
            data: [sessionData.counts[0], 7], // Private data from backend, Academy hardcoded
            backgroundColor: ['rgba(54, 162, 235, 0.7)', 'rgba(255, 99, 132, 0.7)'],
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});


        var ctx2 = document.getElementById('progressChart').getContext('2d');
        var progressChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Sessions Progress',
                    data: [3, 4, 5, 3],
                    borderColor: 'rgba(153, 102, 255, 1)',
                    fill: false
                }]
            },
        });

        var ctx3 = document.getElementById('clientComparisonChart').getContext('2d');
        var clientChart = new Chart(ctx3, {
            type: 'doughnut',
            data: {
                labels: ['Client A', 'Client B', 'Client C'],
                datasets: [{
                    data: [50, 30, 20],
                    backgroundColor: ['rgba(75, 192, 192, 0.7)', 'rgba(255, 206, 86, 0.7)', 'rgba(255, 99, 132, 0.7)'],
                }]
            },
        });
    </script>
</body>
</html>
