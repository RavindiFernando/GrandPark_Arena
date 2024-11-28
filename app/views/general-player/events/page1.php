<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page1/style1.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" >
    
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page1/style2.css" >
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css">
</head>
<body>
    
<?php include APPROOT. '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script> -->

    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <section class="slider">
        <div class="slides">
    <script>
        // Example usage
        const homeBannerItems = [
            { text: "Events – Grand Park Arena<br><br> Thrilled to have the Malaysian women's national team at Grand Park Arena in the past year.Thrills, cheers, and sheer cricketing prowess at Grand Park Arena!  ", src: "/GPA-FrontEnd/public/images/image3.jpg", type: "image" },
            { text: "Discover Our Services", src: "/GPA-FrontEnd/public/images/image2.jpg", type: "image" },
            { text: "Experience the Best", src: "/GPA-FrontEnd/public/videos/video1.mp4", type: "video" }
        ];

        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
    </div>
    </section>

<!--

    <header class="hero-section">
        <img src="../../../../../public/images/event-hero.png" alt="Grand Park Arena Event">
        <div class="hero-text">
            <h1>Events – Grand Park Arena</h1>
            <p>Thrilled to have the Malaysian women's national team at Grand Park Arena in the past year. 
               Thrills, cheers, and sheer cricketing prowess at Grand Park Arena! 
               Congratulations to KG-W Cricket Academy for clinching the champion's trophy 
               at the Grand Park Arena Super 8's 2024 tournament in Pilliyandala!</p>
        </div>
    </header>

-->

    <section class="booking-arena">
        <div class="content">
            <h2>Booking Arena</h2>
            <p>At our academy, we offer a variety of event types to cater to different needs and interests. 
               Whether you're organizing a group training session, planning a team-building workshop, 
               or looking to schedule a special event, we have flexible options to accommodate your requirements. 
               Celebrate milestones, hold presentations, or organize custom events in a professional setting. 
               Our facilities are equipped to provide a supportive and productive environment for all types of events. 
               Explore our options and book the perfect event type to meet your goals!
               If you are registered to our Web Site you can participate in our organizing events.</p>
               

            <div class="button-container"><!--  id="button-container1" -->
                <div class="button-data" data-text="Request booking" data-variant="secondary" data-link="/GPA-FrontEnd/EventController/gonext1"> </div>
               
            </div>    
        </div>
        
        <div class="image">
            <img src="/GPA-FrontEnd/public/images/grand-park-arena.png" alt="Booking Arena">
        </div>
    </section>
   <!--<div id="banner-section"></div>
    <script src="../../../../../public/js/components/banner.js"></script>
    <section class="slider">
        <div class="slides">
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
    </div>
    </section>
    --> 

    <!--
    <section class="slider">
        <div class="slides">
            <div class="slide"><img src="../../../../images/image1.jpg" alt="Image 1"></div>
            <div class="slide"><img src="../../../../images/image2.jpg" alt="Image 2"></div>
            <div class="slide"><img src="../../../../images/image3.jpg" alt="Image 3"></div>
            <div class="slide"><img src="../../../../images/image4.jpg" alt="Image 4"></div>
            <div class="slide"><img src="../../../../images/image1.jpg" alt="Image 1"></div> 
            <div class="slide"><img src="../../../../images/image2.jpg" alt="Image 2"></div>
            <div class="slide"><img src="../../../../images/image3.jpg" alt="Image 3"></div>
            <div class="slide"><img src="../../../../images/image4.jpg" alt="Image 4"></div>
        </div>
    </section>
-->
<script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>" defer></script>
    
    <script src="/GPA-FrontEnd/public/js/general-player/events/page1/page1.js"></script>
    <!--general player -->
</body>
</html>
