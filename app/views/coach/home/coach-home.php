<!-- <?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Home</title>
    <link rel="stylesheet" href="../../../../public/css/coach/home/coach-home.css">
    <link rel="stylesheet" href="../../../../public/css/components/banner.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <script>
        localStorage.setItem('userRole', 'coach'); 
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

    <main>
        <div class="options-container">
            <div class="option-card">
                <i class="fas fa-calendar-alt icon"></i>
                <div class="button-container">
                    <div class="button-data" data-text="Session Schedule" data-variant="primary" data-link="session-schedule.html"></div>
                </div>
            </div>
            <div class="option-card">
                <i class="fas fa-clock icon"></i>
                <div class="button-container">
                    <div class="button-data" data-text="Check Availability" data-variant="primary" data-link="availability.html"></div>
                </div>
            </div>
            <div class="option-card">                
                <i class="fas fa-list icon"></i>
                <div class="button-container">
                    <div class="button-data" data-text="Manage Requests" data-variant="primary" data-link="requests.html"></div>
                </div>
            </div>
        </div>
    </main>

    <script type="module" src="../../../../public/js/components/buttons.js"></script>
    <script src="../../../../public/js/components/homecard.js"></script>
</body>

</html>
 -->