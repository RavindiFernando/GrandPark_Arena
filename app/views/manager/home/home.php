<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/home/home.css?v=<?php echo time(); ?>">
     <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Add Chart.js -->
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
    <div class="dashboard">
        <header>
            <h3 class="welcome-text">Welcome to the Grand Park Arena Manager's Portal!</h3>
        </header>
        <div class="dashboard-grid">
        <div class="box box-coaches">
    <h4>Top Coaches</h4>
    <ul>
        <?php foreach ($data['coaches'] as $coach): ?>
            <li>
                <div class="coach-info">
                <img src="/GPA-FrontEnd/<?php echo htmlspecialchars($coach->image); ?>" alt="<?php echo htmlspecialchars($coach->name); ?>" class="coach-image">


                    <div class="coach-details">
                        <p class="coach-name"><?php echo htmlspecialchars($coach->name); ?></p>
                        
                        <p class="charge-rate">Charge per Hour: $<?php echo htmlspecialchars($coach->chargePerHour); ?></p>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>


            <!-- Players Box -->
            <!-- Players Box -->
            <div class="box box-players">
    <h4>Players</h4>
    <p>Total Players: <?php echo $data['players']['total']; ?></p>
    <p>Academy Players: <?php echo $data['players']['academy']; ?></p>
    <p>General Players: <?php echo $data['players']['general']; ?></p>
</div>



            <!-- Upcoming Events Box -->
            <!-- Upcoming Events Box -->
            <div class="box box-events">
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
</div>

            <script>
                // Function to calculate days left
                function calculateDaysLeft(dateString) {
                    const eventDate = new Date(dateString);
                    const today = new Date();
                    const timeDifference = eventDate - today;
                    const daysLeft = Math.ceil(timeDifference / (1000 * 3600 * 24)); // Convert milliseconds to days
                    return daysLeft;
                }

                // Update the days left for each event
                document.querySelectorAll('.days-left').forEach(element => {
                    const eventDate = element.getAttribute('data-date');
                    const daysLeft = calculateDaysLeft(eventDate);
                    element.textContent = daysLeft > 0 ? daysLeft : 'Event Started';
                });
            </script>


            <!-- Tournaments Box -->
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
            <script>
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


            <!-- Stats Box -->
            <div class="box box-stats">
                <h4>Stats</h4>
                <canvas id="statsChart"></canvas>
            </div>

            <!-- Reports Box -->
            <div class="box box-reports">
                <h4>Reports</h4>
                <p>Monthly Reports</p>
                <button class="btn">Generate Report</button>
            </div>

            <!-- Dashboard Overview Box -->
            <div class="box box-dashboard">

                <h4>No.of.players in each category</h4>
                <!-- Example chart -->
                <canvas id="overviewChart"></canvas>
            </div>

            <!-- Last Month Box -->
            <div class="box box-last-month">
                <h4>Summary of newly joined players in past months</h4>
                <canvas id="lastMonthChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Example for chart data initialization using Chart.js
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
                'rgba(255, 99, 132, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(255, 159, 64, 0.7)',
                'rgba(153, 102, 255, 0.7)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 1,
            barThickness: 50,
            maxBarThickness: 50
        }]
    },
    options: {
        // Keep existing options
    }
});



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
            borderWidth: 1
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
            backgroundColor: 'rgba(255, 99, 132, 0.7)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }]
    },
    options: {
        // Keep existing options
    }
});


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
            label: 'No.of.players each year',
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
            borderColor: '#9B0000',
            fill: false
        }]
    }
});

        // Pie chart for total players distribution
        
    </script>

    
  
</body>

</html>