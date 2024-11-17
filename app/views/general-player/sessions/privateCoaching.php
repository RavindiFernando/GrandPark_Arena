<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Coacing</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/privateCoaching.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            { text: "Private Coaching", src: "/GPA-FrontEnd/public/images/privateCoaching.jpg", type: "image" },
            { text: "Private Coaching", src: "/GPA-FrontEnd/public/images/privateCoaching1.jpg", type: "image" },
            { text: "Private Coaching", src: "/GPA-FrontEnd/public/images/privateCoaching2.jpg", type: "image" }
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
   
    <div class="coach-select-container">
        <select id="coach-select">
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
                <div class="button-data" data-text="Continue" data-variant="primary"></div>
            </div>
            <!-- Payment Section (Initially Hidden) -->
            <div id="payment-section" class="payment-section" style="display: none;">
                <div class="payment-details">
                    <div class="total">
                        <span>Total:</span>
                        <span id="total-amount">Rs. 6000.00</span>
                    </div>
                    <div class="amount-due-now">
                        <span>Amount Due Now (40%):</span>
                        <span id="due-now-amount">Rs. 2400.00</span>
                    </div>
                    <div class="amount-pay">
                        <label for="amount-pay-input">Amount You Wish to Pay:</label>
                        <input type="number" id="amount-pay-input" class="amount-input" value="2400.00" disabled>
                    </div>
                    <div class="note">
                        <span class="note-text">A minimum payment of 40% is required to confirm your booking*</span>
                    </div>
                    <div class="button-container">
                        <div class="button-data" data-text="Continue" data-variant="primary"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/calendar.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script src="/GPA-FrontEnd/public/js/general-player/sessions/privateCoaching.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>
</body>

</html>