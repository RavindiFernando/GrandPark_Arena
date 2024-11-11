
<?php require_once '../../../../app/config/config.php'; ?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page2/style.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/calendar.css">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page2/booking.css">
    <link rel="stylesheet" href="../../../../public/css/components/banner.css">
    <title>Booking Event Form</title>
</head>
<body>


    <script>
        localStorage.setItem('userRole', 'general-player'); // Set the user role as GuestUser
    </script>
    <div id="navbar-container"></div>
    

    <div id="banner-section"></div>

<script src="../../../../../public/js/components/banner.js"></script><!-- Link to external JavaScript -->
<script>
    // Example usage
    const homeBannerItems = [
        { text: "Welcome to Our Platform", src: "../../../../../public/images/image3.jpg", type: "image" },
        { text: "Discover Our Services", src: "../../../../../public/images/image2.jpg", type: "image" },
        { text: "Experience the Best", src: "../../../../../public/videos/video1.mp4", type: "video" }
    ];

    const bannerElement = createBanner(homeBannerItems, false);
    document.getElementById('banner-section').appendChild(bannerElement);
</script>
    
    <div class="venue-select-container">
        <div id="venue-select">
        Indoor Ground
</div>
    </div>

    <div class="booking-container">
        <!-- Include the calendar component -->

            <?php include '../../components/calendar.php'; ?>

        <!-- Booking Details -->
        <div class="booking-details-section">
            <h3>Booking Details</h3>
            <ul id="booking-details-list"></ul>
            <div class="total-price">
 
            </div>

        </div>
    </div>





    <div class="booking-form-container">
        <div class="booking-form">
            <h2>Booking Event</h2>
            
            <form id="booking-form" action="<?= URLROOT ?>/app/controllers/EventController/bookEvent" method="POST">
           
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Name" name="name">
                </div>
                <div class="form-group">
                    <label for="event-type">Type of event</label>
                    <input type="text" id="event-type" placeholder="Type of event" name="event_type">
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date"  name="date">
                </div>
                <br>
                <div class="form-group time-group">
                    <label for="time-from">Time *</label>
                    <div class="time-selects">
                        <select id="time-from"  name="time_from" required>
                            <option value="" disabled selected>From</option> 
                            <option value="08:00">8 a.m.</option>
                            <option value="09:00">9 a.m.</option>
                            <option value="10:00">10 a.m.</option>
                            <option value="11:00">11 a.m.</option>
                            <option value="12:00">12 a.m.</option>
                            <option value="01:00">1 p.m.</option>
                            <option value="02:00">2 p.m.</option>
                            <option value="03:00">3 p.m.</option>
                            <option value="04:00">4 p.m.</option>
                            <option value="05:00">5 p.m.</option>
                            <option value="06:00">6 a.m.</option>
                            <option value="07:00">7 p.m.</option>
                            <option value="08:00">8 p.m.</option>
                        </select>
                        <select id="time-to" name="time_to" required>
                            <option value="" disabled selected>To</option> 
                            <option value="08:00">8 a.m.</option>
                            <option value="09:00">9 a.m.</option>
                            <option value="10:00">10 a.m.</option>
                            <option value="11:00">11 a.m.</option>
                            <option value="12:00">12 a.m.</option>
                            <option value="01:00">1 p.m.</option>
                            <option value="02:00">2 p.m.</option>
                            <option value="03:00">3 p.m.</option>
                            <option value="04:00">4 p.m.</option>
                            <option value="05:00">5 p.m.</option>
                            <option value="06:00">6 a.m.</option>
                            <option value="07:00">7 p.m.</option>
                            <option value="08:00">8 p.m.</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="contact">Contact no</label>
                    <input type="tel" id="contact" placeholder="Contact No" name="contact">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Email"  name="email">
                </div>
                <!--<button type="submit" id="submit-button" class="submit-button">Request booking</button>-->
                <div class="button-container">
                    
                    <div class="button-data" data-text="Send Request" data-variant="secondary"></div>
                    <script  src="../../../../public/js/components/buttons.js"></script>
                    <!-- Add more buttons as needed -->
                </div>
            </form>
        </div>
    </div>
    <script src="../../../../public/js/general-player/events/page2/page2.js"></script>
    <script src="../../../../public/js/components/navbar.js"></script>
    <script src="../../../../public/js/components/calendar.js"></script>
    <script src="../../../../public/js/general-player/events/page2/booking.js"></script>
    <script src="../../../../public/js/components/homecard.js"></script>

</body>
</html>
