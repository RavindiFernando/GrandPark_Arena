<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coach sessions</title>
    <link rel="stylesheet" href="../../../../public/css/coach/sessions/updateAvailbility.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/components/calendar.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include '../../components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'coach');
    </script>

    <div class="main-container">
        <div class="availability-container">
            <h2>Edit Availability</h2>
            <p>Select the dates and time slots when you're available for private coaching sessions.</p>

            <div class="date-selection">
                <label for="start-date">Select Start Date:</label>
                <input type="date" id="start-date" name="start-date" value="2024-08-01">

                <label for="selected-date">Select End Date:</label>
                <input type="date" id="selected-date" name="selected-date" value="2024-09-01">
            </div>

            <div class="days-selection">
                <p>Select Days:</p>
                <div class="days">
                    <label><input type="checkbox" value="Mon"> Mon</label>
                    <label><input type="checkbox" value="Tue"> Tue</label>
                    <label><input type="checkbox" value="Wed"> Wed</label>
                    <label><input type="checkbox" value="Thu"> Thu</label>
                    <label><input type="checkbox" value="Fri"> Fri</label>
                    <label><input type="checkbox" value="Sat"> Sat</label>
                    <label><input type="checkbox" value="Sun"> Sun</label>
                    <label><input type="checkbox" id="select-all"> Select All</label>
                </div>
            </div>

            <div class="time-selection">
                <p>Select Time Slots:</p>
                <div class="time-slots">
                    <label><input type="checkbox" value="7:00 - 8:00"> 7:00 - 8:00</label>
                    <label><input type="checkbox" value="8:00 - 9:00"> 8:00 - 9:00</label>
                    <label><input type="checkbox" value="9:00 - 10:00"> 9:00 - 10:00</label>
                    <label><input type="checkbox" value="10:00 - 11:00"> 10:00 - 11:00</label>
                    <label><input type="checkbox" value="11:00 - 12:30"> 11:00 - 12:30</label>
                    <label><input type="checkbox" value="12:30 - 1:30"> 12:30 - 1:30</label>
                    <label><input type="checkbox" value="1:30 - 2:30"> 1:30 - 2:30</label>
                    <label><input type="checkbox" value="2:30 - 3:30"> 2:30 - 3:30</label>
                    <label><input type="checkbox" value="3:30 - 4:30"> 3:30 - 4:30</label>
                    <label><input type="checkbox" value="4:30 - 5:30"> 4:30 - 5:30</label>
                    <label><input type="checkbox" value="5:30 - 6:30"> 5:30 - 6:30</label>
                    <label><input type="checkbox" value="6:30 - 7:30"> 6:30 - 7:30</label>
                    <label><input type="checkbox" value="7:30 - 8:30"> 7:30 - 8:30</label>
                    <label><input type="checkbox" value="8:30 - 9:30"> 8:30 - 9:30</label>
                    <label><input type="checkbox" value="9:30 - 10:30"> 9:30 - 10:30</label>
                </div>
            </div>
        </div>
        
        <!-- Calendar Component -->
        <div class="calendar-container">
            <?php include '../../components/calendar.php'; ?>
        </div>
    </div>

    <div class="button-container">
        <button class="clear-all">Clear All</button>
        <button class="save-availability">Save Availability</button>
    </div>

    <script src="../../../../public/js/components/buttons.js"></script>
</body>

</html>