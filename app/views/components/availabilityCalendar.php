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
        <div class="calendar-top">
            <!-- <i class="fa fa-calendar-check" aria-hidden="true"></i> -->
             <p class="current-date">27 Tuesday</p><span> , </span><p class="current-monthyear">January 2024</p> 
        </div>
        <div class="calendar-header">
        <button id="prev-month" aria-label="Previous Month">&lt;</button>
            <p id="current-month" aria-live="polite">July 2024</p>
            <button id="next-month" aria-label="Next Month">&gt;</button>
        </div>
        <div class="calendar-body">
            <div class="calendar-weekdays" role="rowgroup">
                <div role="columnheader">Sun</div>
                <div role="columnheader">Mon</div>
                <div role="columnheader">Tue</div>
                <div role="columnheader">Wed</div>
                <div role="columnheader">Thu</div>
                <div role="columnheader">Fri</div>
                <div role="columnheader">Sat</div>
                
            </div>
            <div class="calendar-grid" id="calendar-grid" role="grid"></div>
        </div>
        <div class="time-slots" id="time-slots" role="group"></div>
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