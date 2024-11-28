<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page4/style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page4/style.css">
</head>
<body>
<?php include '../../components/navbar.php' ?>
<!-- <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script> -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Retrieve the session details from localStorage
            const sessionDetails = JSON.parse(localStorage.getItem('sessionDetails'));

            if (sessionDetails) {
                // Display the session details in the desired locations
                document.getElementById('event-date').textContent = sessionDetails.date;
                document.getElementById('event-time').textContent = sessionDetails.time;
                document.getElementById('event-type').textContent = sessionDetails.type;
                document.getElementById('event-venue').textContent = sessionDetails.venue;
 
                document.getElementById('event-payment').textContent = sessionDetails.payment;
            } else {
                console.log('No session details found in localStorage');
            }
        });
    </script>

    

    <header class="hero-section">
        <img src="../../../../../public/images/netBooking.jpg" alt="Grand Park Arena Event">
    </header>

    <div class="container">
        <div class="booking-header">
            <h2>Booking Details</h2>
            <span class="booking-id">PC000033</span>
        </div>

        <div class="booking-item">
            <div class="details">
                <div class="date">
                    <span class="icon"><img src="../../../../public/images/calendar.png" alt="Calendar"></span>
                    <div class="detail-item">
                        <span id="event-date"></span>
                    </div>
                </div>
                <div class="time">
                    <span class="icon"><img src="../../../../public/images/clock.png" alt="Clock"></span>
                    <span id="event-time"></span>
                </div>
                <div class="location">
                    <span class="icon"><img src="../../../../public/images/location.png" alt="Location"></span>
                    <span id="event-venue"></span>
                </div>
                <div class="coach">
                    <span class="icon"><img src="../../../../public/images/eventing3.png" alt="Event Type"></span>
                    <span id="event-type"></span>
                </div>

                </div>
                <div class="payment">
                    <span class="icon"></span>
                    <span id="event-payment"></span>
                </div>
                <div class="remove">
                    <a href="#">payment</a>
                </div>
            </div>


        </div>
    </div>

    
    <script src="../../../../public/js/general-player/events/page4/page4.js"></script>

</body>
</html>
