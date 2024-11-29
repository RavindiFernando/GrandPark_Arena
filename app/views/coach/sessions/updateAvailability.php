<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Sessions</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/coach/sessions/updateAvailability.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/Gpa-frontend/users/logout/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/Gpa-frontend/users/logout/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/Gpa-frontend/users/logout/public/css/components/calendar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/Gpa-frontend/users/logout/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'general-player');
    </script>

    <div class="main-container">
        <div class="availability-container">
            <h2>Edit Availability</h2>
            <p>Select the dates and time slots when you're available for private coaching sessions.</p>

            <form id="availability-form" action="<?php echo URLROOT; ?>/coaches/updateAvailability" method="POST">
                <div class="date-selection">
                    <label for="start-date">Select Start Date:</label>
                    <input type="date" id="start-date" name="start_date" value="<?php echo date('Y-m-d', strtotime('first day of this month')); ?>">

                    <label for="end-date">Select End Date:</label>
                    <input type="date" id="end-date" name="end_date" value="<?php echo date('Y-m-d', strtotime('last day of this month')); ?>">
                </div>

                <div class="days-selection">
                    <p>Select Days:</p>
                    <div class="days">
                        <label><input type="checkbox" name="days[]" value="Mon"> Mon</label>
                        <label><input type="checkbox" name="days[]" value="Tue"> Tue</label>
                        <label><input type="checkbox" name="days[]" value="Wed"> Wed</label>
                        <label><input type="checkbox" name="days[]" value="Thu"> Thu</label>
                        <label><input type="checkbox" name="days[]" value="Fri"> Fri</label>
                        <label><input type="checkbox" name="days[]" value="Sat"> Sat</label>
                        <label><input type="checkbox" name="days[]" value="Sun"> Sun</label>
                        <label><input type="checkbox" id="select-all" name="select_all"> Select All</label>
                    </div>
                </div>

                <div class="time-selection">
                    <p>Select Time Slots:</p>
                    <div class="time-slots">
                        <label><input type="checkbox" name="time_slots[]" value="7:00 - 8:00"> 7:00 - 8:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="8:00 - 9:00"> 8:00 - 9:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="9:00 - 10:00"> 9:00 - 10:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="10:00 - 11:00"> 10:00 - 11:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="11:00 - 12:00"> 11:00 - 12:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="12:00 - 13:00"> 12:00 - 13:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="13:00 - 14:00"> 13:00 - 14:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="14:00 - 15:00"> 14:00 - 15:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="15:00 - 16:00"> 15:00 - 16:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="16:00 - 17:00"> 16:00 - 17:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="17:00 - 18:00"> 17:00 - 18:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="18:00 - 19:00"> 18:00 - 19:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="19:00 - 20:00"> 19:00 - 20:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="20:00 - 21:00"> 20:00 - 21:00</label>
                        <label><input type="checkbox" name="time_slots[]" value="21:00 - 22:00"> 21:00 - 22:00</label>
                    </div>
                </div>

                <div class="button-container">
                    <button type="button" class="clear-all">Clear All</button>
                    <button type="submit" class="save-availability">Save Availability</button>
                </div>
            </form>
        </div>

        <!-- Calendar Component -->
        <?php include APPROOT . '/views/components/calendar.php'; ?>
    </div>

    <script src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/calendar.js?v=<?php echo time(); ?>"></script>

    <script>
        // Add event listener for "Select All" checkbox
        document.getElementById('select-all').addEventListener('change', function() {
            var dayCheckboxes = document.querySelectorAll('.days input[type="checkbox"]');
            dayCheckboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('select-all').checked;
            });
        });
    </script>

</body>

</html>