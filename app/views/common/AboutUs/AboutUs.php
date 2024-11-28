
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #fff;
        }
        .header-section {
            background: url('/GPA-FrontEnd/public/images/aboutus.jpg') no-repeat center center/cover;
            height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
        }
        .header-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }
        .header-section h1 {
            font-size: 50px;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
            z-index: 1;
            position: relative;
        }
        .content-section {
            padding: 50px 20px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        .content-section h2 {
            color: #fff;
            margin-bottom: 20px;
            font-size: 36px;
            font-weight: 700;
        }
        .content-section p {
            color: #ccc;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        .highlight-box {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        .highlight {
            flex: 1;
            min-width: 250px;
            max-width: 300px;
            background: #111;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .highlight:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(255, 255, 255, 0.2);
        }
        .highlight i {
            font-size: 45px;
            color: #fff; /* Icons are now white */
            margin-bottom: 15px;
        }
        .highlight h3 {
            color: #fff;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .highlight p {
            font-size: 16px;
            color: #ccc;
        }
        .call-to-action {
            margin-top: 40px;
        }
        .call-to-action a {
            display: inline-block;
            padding: 12px 30px;
            font-size: 18px;
            color: #fff;
            background-color: #555;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .call-to-action a:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'guest');
    </script> -->
</div>

<!-- Header Section -->
<div class="header-section">
    <h1>Welcome to Grand Park Arena</h1>
</div>

<!-- Content Section -->
<div class="content-section">
    <h2>About Grand Park Arena</h2>
    <p>
        Grand Park Arena is the beating heart of cricket in Piliyandala. We take pride in providing a world-class
        experience for cricket enthusiasts of all skill levels. Whether you're a seasoned player, a budding talent,
        or simply a fan of the game, our state-of-the-art facilities cater to all.
    </p>
    <p>
        From professional-grade indoor nets to a fully illuminated outdoor stadium, we offer an unparalleled environment
        for practice, tournaments, and recreational matches. Join us and be part of an ever-growing community that shares
        your passion for cricket.
    </p>

    <!-- Highlights Section -->
    <div class="highlight-box">
        <div class="highlight">
            <i class="fas fa-dumbbell"></i>
            <h3>4 Indoor Nets</h3>
            <p>Train like a pro with our premium indoor nets equipped for all skill levels.</p>
        </div>
        <div class="highlight">
            <i class="fas fa-lightbulb"></i>
            <h3>Illuminated Arena</h3>
            <p>Play under the stars with our cutting-edge lighting for night matches.</p>
        </div>
        <div class="highlight">
            <i class="fas fa-calendar-alt"></i>
            <h3>Exciting Tournaments</h3>
            <p>Host and participate in electrifying tournaments throughout the year.</p>
        </div>
        <div class="highlight">
            <i class="fas fa-heart"></i>
            <h3>Community Spirit</h3>
            <p>Fostering friendships and rivalries that make cricket truly special.</p>
        </div>
    </div>

    <!-- Call to Action -->
    <!-- <div class="call-to-action">
        <a href="/GPA-FrontEnd/contact">Join the Action Now</a>
    </div> -->
</div>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
