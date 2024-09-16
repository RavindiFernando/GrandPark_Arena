<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cricket Training Facilities at GPA</title>
    <link rel="stylesheet" href="../../../../public/css/general-player/sessions/netBooking.css">
    <link rel="stylesheet" href="../../../../public/css/components//banner.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
</head>

<body>
    <script>
        localStorage.setItem('userRole', 'player'); 
    </script>
    
    <div id="navbar-container"></div>
    <script src="../../../../public/js/components/navbar.js"></script>

    <div id="banner-section"></div>
    <script src="../../../../public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Private Coaching", src: "../../../../public/images/privateCoaching.jpg", type: "image" },
            { text: "Private Coaching", src: "../../../../public/images/privateCoaching1.jpg", type: "image" },
            { text: "Private Coaching", src: "../../../../public/images/privateCoaching2.jpg", type: "image" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    

        $bookingType = 'netBooking';
        include 'calendar.php';


   

    

    <script type="module" src="../../../../public/js/components/buttons.js"></script>
    <script src="../../../../public/js/components/homecard.js"></script>
</body>

</html>