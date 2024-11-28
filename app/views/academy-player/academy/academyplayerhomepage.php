<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Player Home</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/academyplayercard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> * {
    margin: 0;
    padding: 0;
   
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    
}


#banner-section {
    margin-top: 3px;
    margin-bottom: 3px;

}

.promo-container {
    margin-bottom: 3px;
}
</style>
</head>


<body>  
<?php include APPROOT. '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'academy-player'); 
    </script> -->
    
    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Welcome to GPA Academy!!", src: "/GPA-FrontEnd/public/images/academy/image2.png", type: "image" },
             { text: "Structured Practice Sessions!! ", src: "/GPA-FrontEnd/public/images/privateCoaching1.jpg", type: "image" },
            { text: "Certified top coaches!!", src: "/GPA-FrontEnd/public/images/privateCoaching2.jpg", type: "image" } 
        ];

        const bannerElement = createBanner(sessionBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>
   <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/sema.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h1>"Keep your plans on track and never miss an important moment."</h1>
            <h3>Check your session schedule now to stay ahead and organized!</h3>
            <a href="<?php echo URLROOT; ?>/pages/academyschedule">   
            <div class="button-container">
                <div class="button-data" data-text="View Schedule" data-variant="secondary"></div>
            </div>
            </a>
        </div>
    </div>
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/academy/batball.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h1>"Got that shopping mood kicking in? <br>Explore our store now and uncover a world of exciting products waiting just for you."</h1>
            <h3>Your next favorite find is just a click away!!!</h3>
            <a href="<?php echo URLROOT; ?>/pages/academystore">   
            <div class="button-container">
                <div class="button-data" data-text="View Store" data-variant="secondary"></div>
            </div>
            </a>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/payfeebest.avif" alt="Promo Image">
        </div>
        <div class="text-container">
            <h1>"Ready to settle your monthly fees?Make it quick, easy, and hassle-free. "</h1>
            <h3>Pay now and stay worry-free!</h3>
            <a href="<?php echo URLROOT; ?>/pages/payfee"> 
            <div class="button-container">
                <div class="button-data" data-text="Pay Here" data-variant="secondary"></div>
            </div>
            </a>
        </div>
    </div>
    
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
</body>

</html>
