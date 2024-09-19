<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../public/css/manager/academy/academyschedule.css">
    <title>Academy Schedule</title>
</head>
<body>

    <h1>Academy Schedule</h1>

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
        $timeslots = ["8.00 to 10.00", "10.00 to 12.00", "13.00 to 15.00", "15.00 to 17.00", "17.00 to 19.00"];
        foreach ($timeslots as $timeslot) {
            echo "<tr><td>$timeslot</td>";
            for ($i = 1; $i <= 7; $i++) {
                echo "<td contenteditable='true' data-day='$i' data-time='$timeslot'></td>";
            }
            echo "</tr>";
        }
        ?>
    </table>

    <button id="saveSchedule">Save Schedule</button>

    <script src="../../../../public/js/manager/academy/academyschedule.js"></script>

</body>
</html>
