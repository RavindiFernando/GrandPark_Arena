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
        labels: [
            <?php 
            if (!empty($data['monthlyTypes'])) {
                $labels = array_map(function($type) { 
                    return "'" . $type->type . "'"; 
                }, $data['monthlyTypes']);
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
                if (!empty($data['monthlyTypes'])) {
                    $counts = array_map(function($type) { 
                        return $type->session_count; 
                    }, $data['monthlyTypes']);
                    echo implode(', ', $counts);
                } else {
                    echo "0";
                }
                ?>
            ],
            backgroundColor: [
                'rgba(54, 162, 235, 0.7)', 
                'rgba(255, 99, 132, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)', 
                'rgba(255, 99, 132, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)'
            ],
            borderWidth: 1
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
        labels: [
            <?php
            // Create an array of week labels
            $weekLabels = [];
            $weekData = [];
            
            // Initialize with zeros for all weeks
            for ($i = 1; $i <= 5; $i++) {
                $weekLabels[] = "'Week $i'";
                $weekData[$i] = 0;
            }
            
            // Fill in actual data
            if (!empty($data['sessionProgress'])) {
                foreach ($data['sessionProgress'] as $week) {
                    if ($week->week_number >= 1 && $week->week_number <= 5) {
                        $weekData[$week->week_number] = $week->session_count;
                    }
                }
            }
            
            echo implode(', ', $weekLabels);
            ?>
        ],
        datasets: [{
            label: 'Sessions Progress',
            data: [
                <?php echo implode(', ', $weekData); ?>
            ],
            borderColor: 'rgba(153, 102, 255, 1)',
            fill: false
        }]
    },
    options: {
        responsive: true,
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
            backgroundColor: ['rgba(75, 192, 192, 0.7)', 'rgba(255, 206, 86, 0.7)', 'rgba(255, 99, 132, 0.7)'],
            borderColor: ['rgba(75, 192, 192, 1)', 'rgba(255, 206, 86, 1)', 'rgba(255, 99, 132, 1)'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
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
