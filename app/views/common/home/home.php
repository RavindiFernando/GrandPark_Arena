<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/common/home/home.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css?v=<?php echo time(); ?>">

</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'guest');
    </script>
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
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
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
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
            </div>
        </div>
    </div>

    <!-- <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/sema.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>GPA Academy</h2>
            <p>"Keep your plans on track and never miss an important moment."</p>
            <p>Check your session schedule now to stay ahead and organized!</p>
            <a href="<?php echo URLROOT; ?>/pages/academyschedule">   
            <div class="button-container">
                <div class="button-data" data-text="View Schedule" data-variant="secondary"></div>
            </div>
            </a>
        </div>
    </div> -->
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/sema.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Unlock your potential with top-notch coaching and exceptional sessions at </p>
            <h2>GPA Cricket Academy</h2>
            <p>Start your journey to excellence today!</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Join Now
                </a>
            </div>
        </div>
    </div>

    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/batball.jpg" alt="Net Booking">
        </div>
        <div class="text-container">
            <h2>Got that shopping mood kicking in? </h2>
            <p>Explore our store now and uncover a world of exciting products waiting just for you.</p>
            <p>Be our academy member to access all our products</p>
            <a href="<?php echo URLROOT; ?>/pages/academystore">   
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View Store
                </a>
            </div>
            </a>
        </div>
    </div>
    
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/tournament/usa.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Register Teams for upcoming tournaments</h2>
            <p>Register as a team and be a part of our upcoming exciting cricketing tournaments!</p>
            <div class="button-container">
                <a href="/GPA-FrontEnd/pages/upcomingTournament" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View More
                </a>
            </div>

        </div>
    </div>
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/tournament/banuka.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Past tournaments & Matches</h2>
            <p>Explore clicks of some past tournaments held at Grand Park Arena.</p>
            <div class="button-container">
                <a href="/GPA-FrontEnd/pages/pastTournamentsAndMatchesGuest" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View More
                </a>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/grand-park-arena.png" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Create Unforgettable Moments! </p>
            <h2>Book our spacious outdoor venue </h2>
            <p>for thrilling softball matches, vibrant parties, or special celebrations.</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #6c757d; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
            </div>
        </div>
    </div>
    

    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
