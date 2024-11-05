<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ContactUs page</title>
    <link rel="stylesheet" href="../../../../public/css/components/banner.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="./public/css/components/buttons.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'guest'); 
    </script>

    <div id="banner-section"></div>
        <script src="../../../../public/js/components/banner.js"></script><!-- Link to external JavaScript -->
    <script>
        // Example usage
        const homeBannerItems = [
            { text: "Contact Us", src: "../../../../public/images/directions.jpg", type: "image" },
            { text: "Contact Us", src: "../../../../public/images/directions.jpg", type: "image" }
        ];

        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>

    </div>
    <script src="../../../../public/js/components/homecard.js"></script>
    <script type="module" src="../../../../public/js/components/buttons.js"></script>
</body>

</html>
