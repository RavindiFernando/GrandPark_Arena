<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Tournaments and Matches</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/pastTournamentsAndMatches.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css">
    <style>
        :root {
            --black: #0a0a0a;
            --dark-grey: #1e1e1e;
            --grey: #2d2d2d;
            --red: #e30613;
        }
        
        body {
            background-color: var(--black);
            color: #fff;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }
        
        .past-tournaments-header {
            text-align: center;
            padding: 15px 0;
            background-color: var(--dark-grey);
            position: relative;
            border-bottom: 3px solid var(--red);
            margin-bottom: 30px;
        }
        
        .past-tournaments-header h1 {
            font-size: 2.0rem;
            /* text-transform: uppercase; */
            letter-spacing: 1px;
            margin: 0;
            color: #fff;
        }
        
        .promo-container {
            display: flex;
            margin: 30px auto;
            max-width: 1200px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }
        
        .promo-container:hover {
            transform: translateY(-5px);
        }
        
        .promo-container-black {
            background-color: var(--black);
            border: 1px solid var(--grey);
        }
        
        .promo-container-grey {
            background-color: var(--dark-grey);
        }
        
        .image-container {
            flex: 1;
            min-height: 280px;
            overflow: hidden;
        }
        
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .promo-container:hover .image-container img {
            transform: scale(1.05);
        }
        
        .text-container {
            flex: 1;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .text-container p {
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .text-container h3 {
            color: var(--red);
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }
        
        .button-container {
            margin-top: 10px;
        }
        
        .view-more-btn {
            background-color: var(--red);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: background-color 0.3s;
        }
        
        .view-more-btn:hover {
            background-color: #c50510;
        }
        
        @media screen and (max-width: 768px) {
            .promo-container {
                flex-direction: column;
            }
            
            .image-container {
                min-height: 200px;
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>

    <br/><br/><br/><br/>
    <!-- Past Tournaments Header (instead of banner) -->
    <div class="past-tournaments-header">
        <h1>Past Tournaments</h1>
    </div>
    
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img src="/GPA-FrontEnd/public/images/tournament/p t a m 1.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h3>Malaysian Women's Team Visit</h3>
            <p>Thrilled to have the Malaysian women's national team at Grand Park Arena earlier this week for an inspiring practice session!</p>
            <!-- <div class="button-container">
                <button class="view-more-btn">View More</button>
            </div> -->
        </div>
    </div>
    
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img src="/GPA-FrontEnd/public/images/tournament/p t a m 2.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h3>GPA vs Abingdon High School</h3>
            <p>An exhilarating display of talent and sportsmanship unfolded yesterday at the Surrey Cricket Grounds, where the Grand Park Arena Cricket Academy, Piliyandala, took on Abingdon High School, UK. A match that was more than just a game; it was a testament to the endless opportunities Grand Park Arena provides to its players, nurturing their skills and aspirations on a global stage. Proud moments, remarkable performances, and unforgettable experiences – this is what cricket dreams are made of. 🏏</p>
            <!-- <div class="button-container">
                <button class="view-more-btn">View More</button>
            </div> -->
        </div>
    </div>
    
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img src="/GPA-FrontEnd/public/images/tournament/p t a m 3.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h3>Super 8's 2024 Tournament</h3>
            <p>🏏Thrills, cheers, and sheer cricketing prowess at Grand Park Arena! Congratulations to KG-W Cricket Academy for clinching the champion's trophy at the Grand Park Arena Super 8's 2024 tournament in Piliyandala! 🏆 A special shout-out to Shehandu Dinhas for sweeping the awards as Best Fielder, All-rounder, Player of the Final, and Player of the Series. Cheers to all the young talents who showed their skills and brought the community together in this spectacular event. Here's to the future of cricket! 🌟</p>
            <!-- <div class="button-container">
                <button class="view-more-btn">View More</button>
            </div> -->
        </div>
    </div>
    
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
</body>

</html>