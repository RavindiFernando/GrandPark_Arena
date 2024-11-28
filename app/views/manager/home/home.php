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
            <h3>Welcome to the Grand Park Arena Manager's Portal!</h3>
        </header>
        <div class="dashboard-grid">
            <div class="box box-coaches">
                <h4>Top Coaches</h4>
                <ul>
                    <li>
                        <div class="coach-info">
                            <img src="/GPA-FrontEnd/public/images/coaches/coach1.jpg" alt="Coach 1" class="coach-image">
                            <div class="coach-details">
                                <p class="coach-name">Vajira Sampath</p>
                                <p class="sessions-booked">Sessions Booked: 80</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="coach-info">
                            <img src="/GPA-FrontEnd/public/images/coaches/coach2.jpg" alt="Coach 2" class="coach-image">
                            <div class="coach-details">
                                <p class="coach-name">John Doe</p>
                                <p class="sessions-booked">Sessions Booked: 75</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="coach-info">
                            <img src="/GPA-FrontEnd/public/images/coaches/coach3.jpeg" alt="Coach 3" class="coach-image">
                            <div class="coach-details">
                                <p class="coach-name">Alice Johnson</p>
                                <p class="sessions-booked">Sessions Booked: 70</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Players Box -->
            <!-- Players Box -->
            <div class="box box-players">
                <h4>Players</h4>
                <p>Total Players: 150</p>
                <p>Academy Players: 100</p>
                <p>General Players: 50</p>
            </div>


            <!-- Upcoming Events Box -->
            <!-- Upcoming Events Box -->
            <div class="box box-events">
                <h4>Upcoming Events</h4>
                <div class="event-list">
                    <div class="event">
                        <p><strong>Event 1</strong></p>
                        <p>Date: December 2024</p>
                        <p>Days Left: <span class="days-left" data-date="2024-12-15"></span></p>
                    </div>
                    <div class="event">
                        <p><strong>Event 2</strong></p>
                        <p>Date: January 2025</p>
                        <p>Days Left: <span class="days-left" data-date="2025-01-20"></span></p>
                    </div>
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
                    <div class="tournament">
                        <p><strong>Winter Splash</strong></p>
                        <p>Date:10 December 2024</p>
                        <p>Days Left: <span class="days-left" data-date="2024-12-10"></span></p>
                    </div>
                    <div class="tournament">
                        <p><strong>King of Thrones</strong></p>
                        <p>Date: 15 January 2025</p>
                        <p>Days Left: <span class="days-left" data-date="2025-01-15"></span></p>
                    </div>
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
            type: 'bar', // Change to bar chart
            data: {
                labels: ['Under 10', 'Under 13', 'Under 15', 'Under18'], // Categories of players
                datasets: [{
                    label: 'Number of Players',
                    data: [50, 40, 35, 75], // Example data: replace with actual numbers
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)', // Junior - soft red
                        'rgba(75, 192, 192, 0.7)', // Senior - mint green
                        'rgba(255, 159, 64, 0.7)', // General - orange
                        'rgba(153, 102, 255, 0.7)' // Academy - lavender
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)', // Junior - red border
                        'rgba(75, 192, 192, 1)', // Senior - green border
                        'rgba(255, 159, 64, 1)', // General - orange border
                        'rgba(153, 102, 255, 1)' // Academy - purple border
                    ],

                    borderWidth: 1,
                    barThickness: 50, // Specify the bar thickness (in pixels)
                    maxBarThickness: 50 // Ensure bars don’t exceed this width
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw} players`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Age Category'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Players'
                        }
                    }
                }
            }
        });


        var ctx2 = document.getElementById('lastMonthChart').getContext('2d');
        var lastMonthChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['July', 'August', 'September', 'October', 'November'], // Past months
                datasets: [{
                        label: 'Academy Players',
                        data: [15, 20, 12, 18, 25], // Example data for Academy Players
                        backgroundColor: 'rgba(54, 162, 235, 0.7)', // Blue color for Academy Players
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'General Players',
                        data: [10, 15, 8, 12, 20], // Example data for General Players
                        backgroundColor: 'rgba(255, 99, 132, 0.7)', // Red color for General Players
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top' // Position of the legend
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw} players`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Months'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Players'
                        }
                    }
                }
            }
        });


        var ctx3 = document.getElementById('statsChart').getContext('2d');
        var statsChart = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: ['2020', '2021', '2022', '2023'],
                datasets: [{
                    label: 'No.of.players each year',
                    data: [25, 45, 35, 60],
                    borderColor: '#9B0000',
                    fill: false
                }]
            }
        });

        // Pie chart for total players distribution
        
    </script>
  
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>