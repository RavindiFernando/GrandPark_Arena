<button?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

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
    <!-- <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script> -->

    <!-- <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/images/netBooking1.jpeg", type: "image" },
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/images/cricketNet.jpg", type: "image" },
            { text: "Cricket Net Booking", src: "/GPA-FrontEnd/public/videos/video1.mp4", type: "video" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script> -->
    <header class="header-background">
        <img src="/GPA-FrontEnd/public/images/netBooking.jpeg" alt="Background Image">
        <div class="header-text">
            <h2>NET BOOKING</h2>
            <!-- <p>The Club Cricket Academy have an unrivalled team of dynamic, experienced coaches with a huge amount of relevant and current coaching experience in the game.</p> -->
        </div>
    </header>

        <div class="venue-select-group">
                <label for="venue-select">Net:</label>
                <select id="venue-select">
                <option value="" disabled selected style="font-size: 15px;">- Select -</option>
<!--                     <option value="Net A - Machine"style="font-size: 15px;">Net A (With Bowling Machine)</option>
 -->                    <option value="Net A"style="font-size: 15px;">Net A</option>
                    <option value="Net B" style="font-size: 15px;">Net B</option>
                    <option value="Net C"style="font-size: 15px;">Net C</option>
                    <option value="Net D"style="font-size: 15px;">Net D</option>
                </select>
    </div>

        <!-- Container for calendar and booking details -->
        <div class="booking-container">
            <!-- Include the calendar component -->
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

        <!-- Booking Details -->
        <div class="booking-details-section">
            <h2>Booking Details</h2>
            <ul id="booking-details-list"></ul>
            <div class="total-price">
                <span>Total Price:</span>
                <span id="total-price-value">Rs. 0.00</span>
            </div>
            <button id="request-button" >Continue</button>
        </div>
    </div>
    
    <!-- <div id="payment-modal">
        <div id="payment-content">
            <div class="payment-row">
                <span class="payment-label">Total Amount:</span>
                <span class="payment-value" id="total-amount">Rs. 0.00</span>
            </div>
            <div class="payment-row">
                <span class="payment-label">Amount Due Now:</span>
                <span class="payment-value" id="due-now-amount">Rs. 0.00</span>
            </div>
            <div class="payment-row">
                <span class="payment-label">Amount You Wish to Pay Now:</span>
                <span class="payment-value" id="due-now-amount">Rs. </span>
                <input type="number" id="amount-pay-input" value="0.00" class="payment-value" />
            </div>
            <div class="error-message" id="amount-error">
                A minimum payment of 40% is required to confirm your booking*
            </div>
            
            
                <div class="button-container">
                    <button id="pay-now-button">Pay Now</button>
                </div>

        </div>
    </div> -->
    <div id="requestModal" style="display: none;" >
        <div id="request-content">
            <p>Are you sure you want to book the following session(s)?</p>
            <div id="request-booking-details" class="booking-details"></div> <!-- Add this container -->
                <div class="buttons">
                    <button id="confirmYes" class="confirm-button yes-button">Yes</button>
                    <button id="confirmNo" class="confirm-button no-button">No</button>
                </div>
        </div>
    </div> 
    <script>
        const userId = <?php echo isset($_SESSION['user_id']) ? json_encode($_SESSION['user_id']) : 'null'; ?>;
    
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM fully loaded, initializing net booking...');
            initializeNetBooking();
        });

        // Add the upcoming sessions (booked slots) data
        const bookedSessions = <?php echo json_encode(array_map(function($item) {
            // Ensure consistent property names
            return [
                'privateSessionId' => $item->privateSessionId ?? $item['privateSessionId'] ?? null,
                'date' => $item->date ?? $item['date'] ?? null,
                'startTime' => $item->start_time ?? $item['start_time'] ?? null,
                'venue' => $item->venue ?? null,
            ];
        }, $data['upcomingPrivateSessions'] ?? [])); ?>;

        console.log('Booked sessions data:', bookedSessions);
    </script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
    <!-- <script src="/GPA-FrontEnd/public/js/components/homecard.js?v=<?php echo time(); ?>"></script> -->
    <script src="/GPA-FrontEnd/public/js/general-player/sessions/netBooking.js?v=<?php echo time(); ?>"></script> <!-- Net Booking specific logic -->
    

</body>
</html>