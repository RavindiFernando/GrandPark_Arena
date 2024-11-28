<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions- Main</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/sessionsMain.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css">

</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'general-player');
    </script> -->
    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Discover the finest cricket training facilities at GPA!", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" },
            { text: "Whether you're looking for personalized coaching or top-notch practice nets, we've got you covered.", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" },
            { text: "Experience world-class training", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    
    <section class="quote">
        <div class="quote-image-wrapper">
            <img src="/GPA-FrontEnd/public/images/quote.webp" alt="Cricketer">
        </div>
        <div class="quote-text">
            <p>"PRACTICE DOESN'T MAKE PERFECT</p>
            <p>PERFECT PRACTICE MAKES PERFECT"</p>
            <span>- Vince Lombardi</span>
        </div>
    </section>

    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/privateCoaching.jpg" alt="Private Coaching">
        </div>
        <div class="text-container">
            <h2>Private Coaching</h2>
            <p>Looking to improve your bowling, fix your back-lift, or get general advice?</p>
            <p>Hire our top professional coaches for private coaching sessions.</p>
            <div class="button-container">
                <div class="button-data" data-text="Book Now" data-variant="alt"></div>
            </div>
        </div>
    </div>

    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/netBooking.jpg" alt="Net Booking">
        </div>
        <div class="text-container">
            <h2>Net Booking</h2>
            <p>Need a place to practice? Our full-length cricket lanes provide everything you need to sharpen your game.</p>
            <p>Book an hour today and you'll be on your way to improve!</p>
            <div class="button-container">
                <div class="button-data" data-text="Book Now" data-variant="alt"></div>
            </div>
        </div>
    </div>

    <section class="outdoor-space">
        <p>Looking for an outdoor space to play a friendly game of cricket or practice your skills?</p>
        <p>We've got the perfect pitch for it!</p>
        <div class="button-container">
            <div class="button-data" data-text="Book Now" data-variant="primary"></div>
        </div>
    </section>

    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
