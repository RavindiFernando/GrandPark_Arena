<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tournamentMainPage page</title>
    <link rel="stylesheet" href="../../../../public/css/guest/tournaments/tournamentMainPage.css">
    <link rel="stylesheet" href="../../../../public/css/components/banner.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../public/css/components/homecard.css">
    <link rel="stylesheet" href="./public/css/components/buttons.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
<!--     <script>
        localStorage.setItem('userRole', 'guest'); 
    </script> -->

    <div id="banner-section"></div>
        <script src="../../../../public/js/components/banner.js"></script><!-- Link to external JavaScript -->
    <script>
        // Example usage
        const homeBannerItems = [
            { text: "Tournament - Grand Park Arena", src: "../../../../public/images/tournament/MSC_Cricket_003.jpg", type: "image" },
            { text: "Tournament - Grand Park Arena", src: "../../../../public/images/tournament/poonaclubltd-slider-img-3.jpg", type: "image" }
        ];

        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-black" src="../../../../public/images/tournament/usa.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Register Teams for upcoming tournaments</h2>
            <p>Register as a team and be a part of our upcoming exciting cricketing tournaments!</p>
            <div class="button-container">
                <div class="button-data" data-text="Register as a team" data-variant="secondary"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="../../../../public/images/tournament/banuka.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Past tournaments & Matches</h2>
            <p>Explore clicks of some past tournaments held at Grand Park Arena.</p>
            <div class="button-container">
                <div class="button-data" data-text="View More" data-variant="secondary"></div>
            </div>
        </div>
    </div>
    </div>
    <script src="../../../../public/js/components/homecard.js"></script>
    <script type="module" src="../../../../public/js/components/buttons.js"></script>
</body>

</html>
