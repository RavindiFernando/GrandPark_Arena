<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Calendar</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="calendar-container">

        <div class="calendar-header">
            <button id="prev-month">&lt;</button>
            <h2 id="current-month">July 2024</h2>
            <button id="next-month">&gt;</button>
        </div>
        <div class="calendar-body">
            <div class="calendar-weekdays">
                <div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div><div>Su</div>
            </div>
            <div class="calendar-grid" id="calendar-grid"></div>
        </div>
        <div class="time-slots" id="time-slots"></div>
    </div>

    <script src="/GPA-FrontEnd/public/js/components/calendar.js?v=<?php echo time(); ?>"></script>

    <script>
        // Ensure the JavaScript is executed after the DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeNetBooking(); // Initialize net booking logic
        });
    </script>
</body>
</html>