<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/common/home/home.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" >
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css">
</head>

<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'guest-user');
</script>     
    <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script>

    <div id="banner-section"></div>
        <script src="/GPA-FrontEnd/public/js/components/banner.js"></script><!-- Link to external JavaScript -->
    <script>
        // Example usage
        const homeBannerItems = [
            { text: "Welcome to Our Platform", src: "/GPA-FrontEnd/public/images/image3.jpg", type: "image" },
            { text: "Discover Our Services", src: "./GPA-FrontEnd/public/images/image2.jpg", type: "image" },
            { text: "Experience the Best", src: "/GPA-FrontEnd/public/videos/video1.mp4", type: "video" }
        ];

        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-black" src="your_image_path_here.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Get private coaching with our experts or book your own session at</p>
            <h2>Our Premier Cricket Nets at GPA</h2>
            <p>Elevate your skills today!</p>
            <div class="button-container">
                <div class="button-data" data-text="Book Now" data-variant="alt"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="your_image_path_here.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Unlock your potential with top-notch coaching and exceptional sessions at </p>
            <h2>GPA Cricket Academy</h2>
            <p>Start your journey to excellence today!</p>
            <div class="button-container">
                <div class="button-data" data-text="Join Now" data-variant="alt"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-black" src="your_image_path_here.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Unleash your Team! Make your mark on the game in our</p>
            <h2>Upcoming Tournaments</h2>
            <p>Register your team now!</p>
            <div class="button-container">
                <div class="button-data" data-text="Register Now" data-variant="alt"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="your_image_path_here.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Create Unforgettable Moments! </p>
            <h2>Book our spacious outdoor venue </h2>
            <p>for thrilling softball matches, vibrant parties, or special celebrations.</p>
            <div class="button-container">
                <div class="button-data" data-text="Book Now" data-variant="alt"></div>
            </div>
        </div>
    </div>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
</body>

</html>
