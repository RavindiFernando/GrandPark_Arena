<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Net Booking</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/netBooking.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script>

    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/images/netBooking1.jpeg", type: "image" },
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/images/cricketNet.jpg", type: "image" },
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/videos/video1.mp4", type: "video" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    
    <div class="venue-select-container">
        <select id="venue-select">
            <option value="Net A - Machine">Net A (With Bowling Machine)</option>
            <option value="Net A">Net A</option>
            <option value="Net B">Net B</option>
            <option value="Net C">Net C</option>
            <option value="Net D">Net D</option>
        </select>
    </div>
    
    <!-- Container for calendar and booking details -->
    <div class="booking-container">
        <!-- Include the calendar component -->
        <?php include APPROOT . '/views/components/calendar.php'; ?>

        <!-- Booking Details -->
        <div class="booking-details-section">
            <h3>Booking Details</h3>
            <ul id="booking-details-list"></ul>
            <div class="total-price">
                <span>Total Price:</span>
                <span id="total-price-value">Rs. 0.00</span>
            </div>
            <div class="button-container">
                <button id="continue-button" class="button-data" data-text="Continue" data-variant="primary">Continue</button>
            </div>
            <!-- Payment Section (Initially Hidden) -->
            <div id="payment-section" class="payment-section" style="display: none;">
                <div class="payment-details">
                    <div class="total">
                        <span>Total:</span>
                        <span id="total-amount">Rs. 0.00</span>
                    </div>
                    <div class="amount-due-now">
                        <span>Amount Due Now (40%):</span>
                        <span id="due-now-amount">Rs. 0.00</span>
                    </div>
                    <div class="amount-pay">
                        <label for="amount-pay-input">Amount You Wish to Pay:</label>
                        <input type="number" id="amount-pay-input" class="amount-input" value="0.00" disabled>
                    </div>
                    <div class="note">
                        <span class="note-text">A minimum payment of 40% is required to confirm your booking*</span>
                    </div>
                    <div class="button-container">
                        <div id="continue-button" class="button-data" data-text="Continue" data-variant="primary" data-handler="continue"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/calendar.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script src="/GPA-FrontEnd/public/js/general-player/sessions/netBooking.js"></script> <!-- Net Booking specific logic -->
    <script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>
</body>

</html>