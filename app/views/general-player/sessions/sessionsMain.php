<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cricket Training Facilities at GPA</title>
    <link rel="stylesheet" href="../../../../public/css/general-player/sessions/sessionsMain.css">
    <link rel="stylesheet" href="../../../../public/css/components/banner.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../public/css/components/homecard.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
</head>

<body>
    <?php
    // Assuming you'd like to set user role dynamically
    echo "<script>
        localStorage.setItem('userRole', 'player');
    </script>";
    ?>
    
    <div id="navbar-container"></div>
    <script src="../../../../public/js/components/navbar.js"></script>

    <div id="banner-section"></div>
    <script src="../../../../public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Discover the finest cricket training facilities at GPA!", src: "../../../../public/images/sessions1.jpeg", type: "image" },
            { text: "Whether you're looking for personalized coaching or top-notch practice nets, we've got you covered.", src: "../../../../public/images/sessions1.jpeg", type: "image" },
            { text: "Experience world-class training", src: "../../../../public/images/sessions1.jpeg", type: "image" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    
    <section class="quote">
        <div class="quote-image-wrapper">
            <img src="../../../../public/images/quote.webp" alt="Cricketer">
        </div>
        <div class="quote-text">
            <p>"PRACTICE DOESN'T MAKE PERFECT</p>
            <p>PERFECT PRACTICE MAKES PERFECT"</p>
            <span>- Vince Lombardi</span>
        </div>
    </section>

    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-black" src="../../../../public/images/privateCoaching.jpg" alt="Private Coaching">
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
            <img id="promo-image-grey" src="../../../../public/images/netBooking.jpg" alt="Net Booking">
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

    <script type="module" src="../../../../public/js/components/buttons.js"></script>
    <script src="../../../../public/js/components/homecard.js"></script>
</body>

</html>
