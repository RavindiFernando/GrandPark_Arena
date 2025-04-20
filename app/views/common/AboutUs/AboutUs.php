<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #e63946;
            --secondary: #cf1124;
            --dark: #121212;
            --darker: #0a0a0a;
            --light: #f8f9fa;
            --grey: #333333;
            --light-grey: #444444;
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #fff;
        }

        /* Original banner styling preserved */
        .header-section {
            background: url('/GPA-FrontEnd/public/image/img1.png') no-repeat center center/cover;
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

        .section-title {
            color: var(--light);
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }

        .section-title h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary);
            margin: 0 auto;
        }

        .content-section p {
            color: #ccc;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .highlight-box {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            margin-top: 60px;
        }

        .highlight {
            flex: 1;
            min-width: 250px;
            max-width: 280px;
            background: var(--grey);
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
            border-bottom: 3px solid var(--primary);
        }

        .highlight:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--grey) 0%, var(--light-grey) 100%);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.4s ease;
        }

        .highlight:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 35px rgba(230, 57, 70, 0.2);
        }

        .highlight:hover:before {
            opacity: 0.3;
        }

        .highlight i {
            font-size: 45px;
            color: var(--primary);
            margin-bottom: 25px;
            transition: transform 0.3s ease-in-out;
        }

        .highlight:hover i {
            transform: scale(1.2);
        }

        .highlight h3 {
            color: var(--light);
            font-size: 22px;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 15px;
        }

        .highlight h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .highlight p {
            font-size: 16px;
            color: #ccc;
            margin: 0;
        }

        .call-to-action {
            margin-top: 80px;
            background: var(--grey);
            padding: 50px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-left: 5px solid var(--primary);
        }

        .cta-content h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--light);
        }

        .cta-content p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #ccc;
        }

        .cta-btn {
            display: inline-block;
            padding: 12px 30px;
            font-size: 18px;
            font-weight: 600;
            color: var(--light);
            background: var(--primary);
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cta-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(230, 57, 70, 0.5);
            background: var(--secondary);
        }

        .testimonials {
            margin-top: 80px;
        }

        .testimonial-slider {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px 0;
        }

        .testimonial {
            background: var(--grey);
            padding: 30px;
            border-radius: 10px;
            text-align: left;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            border-top: 3px solid var(--primary);
        }

        .testimonial-content {
            position: relative;
            padding-left: 30px;
            margin-bottom: 20px;
        }

        .testimonial-content:before {
            content: '"';
            font-family: Georgia, serif;
            font-size: 60px;
            color: var(--primary);
            position: absolute;
            left: -20px;
            top: -20px;
            opacity: 0.5;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            border: 3px solid var(--primary);
        }

        .author-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            margin: 0;
            color: var(--light);
            font-size: 18px;
        }

        .author-info p {
            margin: 5px 0 0;
            color: #999;
            font-size: 14px;
        }

        .stats-section {
            margin-top: 60px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            background: var(--grey);
            padding: 40px 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            min-width: 200px;
            position: relative;
        }

        .stat-item:not(:last-child):after {
            content: '';
            position: absolute;
            right: 0;
            top: 30%;
            height: 40%;
            width: 1px;
            background: rgba(255, 255, 255, 0.1);
        }

        .stat-number {
            font-size: 42px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: #ccc;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 40px;
            }
            .section-title h2 {
                font-size: 28px;
            }
            .highlight {
                min-width: 100%;
            }
            .stat-item {
                min-width: 150px;
            }
            .stat-item:not(:last-child):after {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<!-- Header Section - Original Banner Preserved -->
<div class="header-section">
    <h1>ABOUT US</h1>
</div>

<!-- Content Section -->
<div class="content-section">
    <div class="section-title" data-aos="fade-up">
        <h2>About Grand Park Arena</h2>
    </div>
    
    <p data-aos="fade-up" data-aos-delay="100">
        Grand Park Arena is the beating heart of cricket in Piliyandala. We take pride in providing a world-class
        experience for cricket enthusiasts of all skill levels. Whether you're a seasoned player, a budding talent,
        or simply a fan of the game, our state-of-the-art facilities cater to all.
    </p>
    
    <p data-aos="fade-up" data-aos-delay="200">
        From professional-grade indoor nets to a fully illuminated outdoor stadium, we offer an unparalleled environment
        for practice, tournaments, and recreational matches. Join us and be part of an ever-growing community that shares
        your passion for cricket.
    </p>

    <!-- Stats Section -->
    <div class="stats-section" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-item">
            <div class="stat-number">4</div>
            <div class="stat-label">Indoor Nets</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">10+</div>
            <div class="stat-label">Years Experience</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Happy Players</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Tournaments Hosted</div>
        </div>
    </div>

    <!-- Highlights Section -->
    <div class="section-title" data-aos="fade-up" style="margin-top: 60px;">
        <h2>What Makes Us Special</h2>
    </div>
    
    <div class="highlight-box">
        <div class="highlight" data-aos="flip-left" data-aos-delay="100">
            <i class="fas fa-dumbbell"></i>
            <h3>4 Indoor Nets</h3>
            <p>Train like a pro with our premium indoor nets equipped for all skill levels.</p>
        </div>
        
        <div class="highlight" data-aos="flip-left" data-aos-delay="200">
            <i class="fas fa-lightbulb"></i>
            <h3>Illuminated Arena</h3>
            <p>Play under the stars with our cutting-edge lighting for night matches.</p>
        </div>
        
        <div class="highlight" data-aos="flip-left" data-aos-delay="300">
            <i class="fas fa-calendar-alt"></i>
            <h3>Exciting Tournaments</h3>
            <p>Host and participate in electrifying tournaments throughout the year.</p>
        </div>
        
        <div class="highlight" data-aos="flip-left" data-aos-delay="400">
            <i class="fas fa-heart"></i>
            <h3>Community Spirit</h3>
            <p>Fostering friendships and rivalries that make cricket truly special.</p>
        </div>
    </div>

    <!-- Testimonials Section -->
    <!-- <div class="testimonials" data-aos="fade-up">
        <div class="section-title">
            <h2>What Our Community Says</h2>
        </div>
        
        <div class="testimonial-slider">
            <div class="testimonial">
                <div class="testimonial-content">
                    <p>"Grand Park Arena transformed my cricket experience. The facilities are unmatched anywhere in the area, and the community feeling makes every visit special."</p>
                </div>
                <div class="testimonial-author">
                    <div class="author-img">
                        <img src="/api/placeholder/60/60" alt="Testimonial Author">
                    </div>
                    <div class="author-info">
                        <h4>Rajith Perera</h4>
                        <p>Regular Player</p>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Call to Action -->
    <div class="call-to-action" data-aos="zoom-in">
        <div class="cta-content">
            <h3>Ready to Join Our Cricket Community?</h3>
            <p>Experience world-class facilities and be part of a thriving cricket family</p>
            <a href="/GPA-FrontEnd/contact" class="cta-btn">Join Us Today</a>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    });
</script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>