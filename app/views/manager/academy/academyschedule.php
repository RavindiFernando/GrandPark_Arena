
<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/academyschedule.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Academy Schedule</title>
    <style>
        .category-line {
            display: block;
            margin-bottom: 5px;
        }
        td[contenteditable="true"] {
            white-space: pre-line;
            vertical-align: top;
            min-height: 50px;
        }
        .header-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .header-wrapper h3 {
            margin-left: 500px;
        }
        #viewAgeCategory {
            padding: 10px;
            border: 2px solid #fff;
            border-radius: 5px;
            background-color: #000;
            font-size: 14px;
            color: #fff;
            width: 150px;
            text-align: center;
            margin-left: 260px;
        }

        #viewAgeCategory:hover {
            background-color: #000;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: scale(1.05);
            border: 2px solid rgba(236, 45, 45, 0.78);
        }
    </style>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/components/navbar.php'; ?>

    <div class="header-wrapper">
        <h3>GPA Academy Schedule</h3>
        <a href="<?php echo URLROOT; ?>/pages/agecategory">
        <button id="viewAgeCategory">View Age Category</button>
        </a>
    </div>

    <table id="schedule">
        <tr>
            <th></th>
            <th>Monday</th>
            <th>Tuesday</th>
            <th>Wednesday</th>
            <th>Thursday</th>
            <th>Friday</th>
            <th>Saturday</th>
            <th>Sunday</th>
        </tr>
        <?php
        // Connect to the database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "gpa_db";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Get the saved schedule data
        $scheduleQuery = "SELECT * FROM academy_schedule";
        $result = $conn->query($scheduleQuery);

        // Create an array to store the fetched schedule data
        $savedSchedule = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $savedSchedule[$row['day']][$row['time_slot']] = $row['age_category'];
            }
        }

        $timeslots = ["8.00 to 10.00", "10.00 to 12.00", "13.00 to 15.00", "15.00 to 17.00", "17.00 to 19.00"];
        foreach ($timeslots as $timeslot) {
            echo "<tr><td>$timeslot</td>";
            for ($i = 1; $i <= 7; $i++) {
                // Check if there is a saved value for this day and timeslot
                $ageCategory = isset($savedSchedule[$i][$timeslot]) ? $savedSchedule[$i][$timeslot] : '';
                // Format the display with line breaks if there are multiple categories
                $displayValue = str_replace(',', "\n", $ageCategory);
                echo "<td contenteditable='true' data-day='$i' data-time='$timeslot'>$displayValue</td>";
            }
            echo "</tr>";
        }

        $conn->close();
        ?>
    </table>

    <button id="saveSchedule">Save Schedule</button>
    
    <div id="successMessage" class="success-message">Schedule saved successfully!</div>
    <script src="/GPA-FrontEnd/public/js/manager/academy/academyschedule.js"></script>

</body>
</html>
