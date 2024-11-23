<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .header-section {
            background: url('/GPA-FrontEnd/public/images/aboutus.jpg') no-repeat center center/cover;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .header-section h1 {
            font-size: 48px;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        .content-section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .content-section h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .content-section p {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        .highlight-box {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .highlight {
            flex: 1;
            min-width: 250px;
            max-width: 300px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .highlight i {
            font-size: 40px;
            color: #007BFF;
            margin-bottom: 10px;
        }
        .highlight h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .highlight p {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'guest');
 </script>
</div>
    <!-- Header Section -->
    <div class="header-section">
        <h1>About Grand Park Arena</h1>
    </div>

    <!-- Content Section -->
    <div class="content-section">
        <p>
            At Grand Park Arena, we celebrate the spirit of cricket and camaraderie. Nestled in the heart of Piliyandala, 
            our world-class cricket stadium is the ultimate destination for players and fans alike. Whether you're here 
            for a casual match, an intense tournament, or just to soak in the energy of the game, we ensure every visit 
            is memorable.
        </p>
        <p>
            Our facility is designed to accommodate players of all skill levels, providing a professional-grade experience 
            with modern amenities, well-maintained pitches, and spectacular lighting for day and night play. From thrilling 
            indoor nets to the expansive outdoor arena, we cater to all your cricketing needs.
        </p>

        <!-- Highlights Section -->
        <div class="highlight-box">
            <div class="highlight">
                <i class="fas fa-running"></i>
                <h3>4 Indoor Nets</h3>
                <p>Perfectly equipped for practice sessions, our indoor nets offer players a chance to fine-tune their skills.</p>
            </div>
            <div class="highlight">
                <i class="fas fa-lightbulb"></i>
                <h3>Illuminated Outdoor Arena</h3>
                <p>Experience cricket under the lights, with our arena designed for night and day matches.</p>
            </div>
            <div class="highlight">
                <i class="fas fa-calendar-check"></i>
                <h3>Tournaments & Events</h3>
                <p>Host or participate in exciting tournaments and events at our top-notch facility.</p>
            </div>
            <div class="highlight">
                <i class="fas fa-users"></i>
                <h3>Community Engagement</h3>
                <p>We bring the cricketing community together, fostering talent and creating opportunities for all.</p>
            </div>
        </div>
    </div>
</body>
</html>
