<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Tournaments and Matches</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/tournamentMainPage.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css">
</head>

<body>
    <!-- Navbar Section -->
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>

    <!-- Set userRole in localStorage -->
    <script>
        localStorage.setItem('userRole', 'general-player');
    </script>

    <!-- Banner Section -->
    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        // Example usage for the banner
        const homeBannerItems = [
            { text: "Past Tournaments & Matches", src: "/GPA-FrontEnd/public/images/image2.jpg", type: "image" },
            { text: "Past Tournaments & Matches", src: "/GPA-FrontEnd/public/images/image3.jpg", type: "image" }
        ];

        if (typeof createBanner === 'function') {
            const bannerElement = createBanner(homeBannerItems, false);
            document.getElementById('banner-section').appendChild(bannerElement);
        } else {
            console.error("createBanner function is not defined.");
        }
    </script>

    <!-- Promo Sections -->
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img class="promo-image" src="/GPA-FrontEnd/public/images/tournament/p-t-a-m-1.jpg" alt="Malaysian women’s national team practice session">
        </div>
        <div class="text-container">
            <p>Thrilled to have the Malaysian women’s national team at Grand Park Arena earlier this week for an inspiring practice session!</p>
            <div class="button-container">
                <button class="button-data" data-text="View More" data-variant="secondary"></button>
            </div>
        </div>
    </div>

    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img class="promo-image" src="/GPA-FrontEnd/public/images/tournament/p-t-a-m-2.jpg" alt="Match between Grand Park Arena and Abingdon High School, UK">
        </div>
        <div class="text-container">
            <p>An exhilarating display of talent and sportsmanship unfolded yesterday at the Surrey Cricket Grounds, where the Grand Park Arena Cricket Academy, Piliyandala, took on Abingdon High School, UK. A match that was more than just a game; it was a testament to the endless opportunities Grand Park Arena provides to its players, nurturing their skills and aspirations on a global stage. Proud moments, remarkable performances, and unforgettable experiences – this is what cricket dreams are made of. 🏏</p>
            <div class="button-container">
                <button class="button-data" data-text="View More" data-variant="secondary"></button>
            </div>
        </div>
    </div>

    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img class="promo-image" src="/GPA-FrontEnd/public/images/tournament/p-t-a-m-3.jpg" alt="KG-W Cricket Academy winning Grand Park Arena Super 8’s 2024">
        </div>
        <div class="text-container">
            <p>🏏Thrills, cheers, and sheer cricketing prowess at Grand Park Arena! Congratulations to KG-W Cricket Academy for clinching the champion’s trophy at the Grand Park Arena Super 8’s 2024 tournament in Piliyandala! 🏆 A special shout-out to Shehandu Dinhas for sweeping the awards as Best Fielder, All-rounder, Player of the Final, and Player of the Series. Cheers to all the young talents who showed their skills and brought the community together in this spectacular event. Here’s to the future of cricket! 🌟</p>
            <div class="button-container">
                <button class="button-data" data-text="View More" data-variant="secondary"></button>
            </div>
        </div>
    </div>

    <!-- JavaScript Links -->
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
</body>

</html>
