<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Academy-Player']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Schedule</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/academyschedule.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!--     <script>
        localStorage.setItem('userRole', 'academy-player');
    </script> -->
</div>

<body>
    <div class="schedule-container">
        <h2>Academy Schedule</h2>
        <div class="category-btn-container">
        <a href="<?php echo URLROOT; ?>/pages/agecategory" class="category-btn">
            <i class="fas fa-users"></i>
            View Age Categories
        </a>
    </div>
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Monday</th>
                    <th>Tuesday</th>
                    <th>Wednesday</th>
                    <th>Thursday</th>
                    <th>Friday</th>
                    <th>Saturday</th>
                    <th>Sunday</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $timeslots = ["8.00 to 10.00", "10.00 to 12.00", "13.00 to 15.00", "15.00 to 17.00", "17.00 to 19.00"];
               /*  $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]; */
                foreach ($timeslots as $timeslot) {
                    echo "<tr>";
                    echo "<td>$timeslot</td>";
                   /*  foreach ($days as $day) { */
                    for ($day = 1; $day <= 7; $day++) {
                        $ageCategory = '';
                        if (isset($data['schedule'])) {
                            foreach ($data['schedule'] as $schedule) {
                                if ($schedule->day == $day && $schedule->time_slot == $timeslot) {
                                    // Split the string by commas to get individual categories
                                    $categories = explode(',', $schedule->age_category);
                                    $formattedCategories = '';
                                    
                                    // Process each category separately
                                    foreach ($categories as $category) {
                                        $trimmedCategory = trim($category);
                                        if (!empty($trimmedCategory)) {
                                            $formattedCategories .= '<div class="category-item">' . $trimmedCategory . '</div>';
                                        }
                                    }
                                    
                                    $ageCategory .= $formattedCategories;
                                }
                            }
                        }
                        echo "<td>" . $ageCategory . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>


        </table>
    </div>
    <!-- Add this script before closing body tag -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.schedule-table tbody tr');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        // Add staggered delay for each row
                        entry.target.style.animationDelay = `${index * 150}ms`;
                        entry.target.classList.add('animate');
                    }
                });
            }, {
                threshold: 0.1
            });

            tableRows.forEach(row => observer.observe(row));
        });
    </script>

</body>

</html>