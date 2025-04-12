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
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/admin/home/home.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->

    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Grand Park Arena Admin Dashboard</h1>
            <p>Welcome back! Here's an overview of the latest stats and activities.</p>
        </header>

        <div class="dashboard-grid">
            <!-- Overview Cards -->
            <div class="box overview-box">
    <h3>Total Players</h3>
    <?php if (!empty($data['players'])): ?>
        <p class="count"><?php echo htmlspecialchars($data['players']['total']); ?></p>
        <p>Academy Players: <span><?php echo htmlspecialchars($data['players']['academy']); ?></span></p>
        <p>General Players: <span><?php echo htmlspecialchars($data['players']['general']); ?></span></p>
    <?php else: ?>
        <p class="count">0</p>
        <p>Academy Players: <span>0</span></p>
        <p>General Players: <span>0</span></p>
    <?php endif; ?>
</div>

<div class="box overview-box">
    <h3>Active Coaches</h3>
    <?php if (!empty($data['coaches'])): ?>
        <p class="count"><?php echo htmlspecialchars($data['coaches'][0]->total_count); ?></p>
        <p>Top Coach: <span><?php echo htmlspecialchars($data['coaches'][0]->name); ?></span></p>
    <?php else: ?>
        <p class="count">0</p>
        <p>No coaches found</p>
    <?php endif; ?>
</div>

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
            </div>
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



            <!-- Detailed Sections 
            <div class="box detailed-box">
                <h3>Top Coaches</h3>
                <div class="list coaches-list">
                    <div class="coach-item">
                        <img src="/GPA-FrontEnd/public/images/coaches/coach1.jpg" alt="Coach 1">
                        <div>
                            <p class="coach-name">Vajira Sampath</p>
                            <p>Sessions: <span>80</span></p>
                        </div>
                    </div>
                    <div class="coach-item">
                        <img src="/GPA-FrontEnd/public/images/coaches/coach2.jpg" alt="Coach 2">
                        <div>
                            <p class="coach-name">John Doe</p>
                            <p>Sessions: <span>75</span></p>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="box chart-box">
                <h3>Player Distribution</h3>
                <canvas id="playerChart"></canvas>
            </div>

            <div class="box chart-box">
                <h3>Monthly Player Growth</h3>
                <canvas id="growthChart"></canvas>
            </div>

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
</div>


            <!--
            <div class="box reports-box">
                <h3>Generate Reports</h3>
                <p>Monthly or Yearly Summary</p>
                <button class="btn">Generate Report</button>
            </div> -->
        </div>
    </div>

    <script>
        // Example charts using Chart.js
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
                backgroundColor: ['#3498db', '#e74c3c']
            }]
        }
    });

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
                echo "'No Data'";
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
                    echo "0";
                }
                ?>
            ],
            borderColor: '#9B0000',
            fill: false
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Number of New Players'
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
            return Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
        }

        document.querySelectorAll('.days-left').forEach(el => {
            const daysLeft = calculateDaysLeft(el.dataset.date);
            el.textContent = daysLeft > 0 ? `${daysLeft} days` : 'Event Started';
        });
    </script>
</body>

</html>
