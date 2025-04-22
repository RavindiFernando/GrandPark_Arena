<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary:rgb(156, 3, 15);
            --secondary:rgb(169, 0, 17);
            --dark: #121212;
            --darker: #0a0a0a;
            --light: #f8f9fa;
            --grey:rgb(34, 34, 34);
            --light-grey:rgb(53, 53, 53);
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #fff;
        }

        .navbar {
            margin-bottom: 0;
        }

        /* Header Banner */
        .header-section {
            background: url('/GPA-FrontEnd/public/image/img1.png') no-repeat center center/cover;
            height: 350px;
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

        /* Map Section */
        .map-section {
            width: 100%;
            height: 400px;
            border: 0;
            display: block;
        }

        /* Section Titles */
        .section-title {
            color: var(--light);
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            text-align: center;
            width: 100%;
            padding-top: 30px;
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

        /* Contact Section */
        .contact-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .contact-form, .contact-info {
            flex: 1;
            min-width: 300px;
            border-radius: 12px;
            padding: 30px;
            box-sizing: border-box;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .contact-form {
            background-color: var(--grey);
            border-bottom: 3px solid var(--primary);
        }

        .contact-info {
            background-color: var(--grey);
            border-bottom: 3px solid var(--primary);
        }

        .contact-form:hover, .contact-info:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(230, 57, 70, 0.2);
        }

        .contact-form h2, .contact-info h2 {
            color: var(--light);
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 15px;
        }

        .contact-form h2:after, .contact-info h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .contact-form p, .contact-info p {
            color: #ccc;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: center;
        }

        .contact-form label {
            display: block;
            margin-bottom: 8px;
            color: #bbb;
            font-weight: 500;
        }

        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 6px;
            background-color: var(--light-grey);
            color: #fff;
            transition: all 0.3s ease;
        }

        .contact-form input:focus, .contact-form textarea:focus {
            outline: none;
            box-shadow: 0 0 0 1px var(--primary);
        }

        .contact-form button {
            width: 100%;
            padding: 14px;
            background-color: var(--dark);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(74, 73, 73, 0.3);
        }

        .contact-form button:hover {
            background-color: var(--darker);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(68, 68, 68, 0.5);
        }

        /* Contact Info Icon Cards */
        .info-cards {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .info-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.1);
        }

        .info-card i {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 15px;
            transition: transform 0.3s ease-in-out;
        }

        .info-card:hover i {
            transform: scale(1.2);
        }

        .info-card span {
            color: #fff;
            text-align: center;
            font-size: 16px;
            line-height: 1.6;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 40px;
            }
            .contact-form, .contact-info {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>

    <!-- Header Banner -->
    <!-- <div class="header-section">
        <h1>CONTACT US</h1>
    </div> -->

    <!-- Directions Box (Google Map) -->
    <iframe class="map-section"
            src="https://maps.google.com/maps?q=Grand%20Park%20arena&t=&z=13&ie=UTF8&iwloc=&output=embed">
    </iframe>

    <!-- Section Title -->
    <div class="section-title" data-aos="fade-up">
        <h2>Get In Touch With Us</h2>
    </div>

    <!-- Contact Form and Information Section -->
    <div class="contact-container">
        <!-- Contact Form -->
        <div class="contact-form" data-aos="fade-right" data-aos-delay="100">
            <h2>Send Us a Message</h2>
            <p>For inquiries about bookings, tournaments, or events, fill out the form below. Our team will get back to you shortly.</p>
            <form action="#" method="POST">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>

                <label for="contact">Contact No</label>
                <input type="text" id="contact" name="contact" placeholder="Enter your contact number" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Enter your message" required></textarea>

                <button type="submit">Submit Message</button>
            </form>
        </div>

        <!-- Contact Information -->
        <div class="contact-info" data-aos="fade-left" data-aos-delay="200">
            <h2>Contact Information</h2>
            <p>Reach out to Grand Park Arena through any of the following contact methods:</p>
            
            <div class="info-cards">
                <!-- Address -->
                <div class="info-card" data-aos="zoom-in" data-aos-delay="300">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>
                        Grand Park Arena,<br>
                        Devananda Rd,<br>
                        Piliyandala,<br>
                        RW29+FQ2
                    </span>
                </div>
                
                <!-- Phone -->
                <div class="info-card" data-aos="zoom-in" data-aos-delay="400">
                    <i class="fas fa-phone-alt"></i>
                    <span>0777364194</span>
                </div>
                
                <!-- Email -->
                <div class="info-card" data-aos="zoom-in" data-aos-delay="500">
                    <i class="fas fa-envelope"></i>
                    <span>grandparkarena@gmail.com</span>
                </div>
                
                <!-- Hours -->
                <div class="info-card" data-aos="zoom-in" data-aos-delay="600">
                    <i class="fas fa-clock"></i>
                    <span>8:00 AM - 10:00 PM</span>
                </div>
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