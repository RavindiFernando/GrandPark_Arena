<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000; /* Black background */
            color: #fff;
        }

        .navbar {
            margin-bottom: 20px;
        }

        /* Map Section */
        .map-section {
            width: 100%;
            height: 400px;
            border: 0;
        }

        /* Contact Section */
        .contact-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .contact-form, .contact-info {
            flex: 1;
            min-width: 300px;
            border-radius: 8px;
            padding: 20px;
            box-sizing: border-box;
        }

        .contact-form {
            background-color: #222;
        }

        .contact-info {
            background-color: #333;
        }

        .contact-form h2, .contact-info h2 {
            margin-bottom: 20px;
            color: #fff;
            text-align: center;
        }

        .contact-form label {
            display: block;
            margin-bottom: 8px;
            color: #bbb;
        }

        .contact-form input, .contact-form textarea {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 4px;
            background-color: #444;
            color: #fff;
        }

        .contact-form button {
            width: 100%;
            padding: 12px;
            background-color: #555;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .contact-form button:hover {
            background-color: #777;
        }

        .contact-info p {
            margin-bottom: 15px;
        }

        .contact-info strong {
            color: #ff4141; /* Beautiful red color */
        }

        /* Icon Styling */
        .contact-info i {
            margin-right: 10px;
            color: #ff4141; /* Beautiful red color */
        }

        .contact-info p {
            font-size: 16px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--         <script>
            localStorage.setItem('userRole', 'guest');
        </script> -->
    </div>

    <!-- Directions Box (Google Map) -->
    <iframe class="map-section"
            src="https://maps.google.com/maps?q=Grand%20Park%20arena&t=&z=13&ie=UTF8&iwloc=&output=embed">
    </iframe>

    <!-- Contact Form and Information Section -->
    <div class="contact-container">
        <!-- Contact Form -->
        <div class="contact-form">
            <h2>Contact Us</h2>
            <p>For inquiries about bookings, tournaments, or events, fill out the form below. Our team will get back to you shortly.</p>
            <form action="#" method="POST">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>

                <label for="contact">Contact No</label>
                <input type="text" id="contact" name="contact" placeholder="Enter your contact number" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Enter your message" required></textarea>

                <button type="submit">Submit</button>
            </form>
        </div>

        <!-- Contact Information -->
        <div class="contact-info">
            <h2 style="font-weight: 600; font-size: 22px; text-transform: uppercase; text-align: center; margin-bottom: 20px; color: white; letter-spacing: 1px;">Get in Touch</h2>
            <br/>
            <!-- Address -->
            <p style="color: white; font-size: 16px; line-height: 1.6; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-map-marker-alt" style="color: white; font-size: 24px; margin-right: 15px; transition: transform 0.3s ease;"></i>
                <span>
                    Address: Grand Park Arena,<br>
                    Devananda Rd,<br>
                    Piliyandala,<br>
                    RW29+FQ2.
                </span>
            </p>
            <br/>
            <!-- Phone -->
            <p style="color: white; font-size: 16px; line-height: 1.6; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-phone-alt" style="color: white; font-size: 24px; margin-right: 15px; transition: transform 0.3s ease;"></i>
                <span>
                    Phone: 0777364194
                </span>
            </p>
            <br/>
            <!-- Email -->
            <p style="color: white; font-size: 16px; line-height: 1.6; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-envelope" style="color: white; font-size: 24px; margin-right: 15px; transition: transform 0.3s ease;"></i>
                <span>
                    Email: grandparkarena@gmail.com
                </span>
            </p>
            <br/>
            <!-- Opening Hours -->
            <p style="color: white; font-size: 16px; line-height: 1.6; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-clock" style="color: white; font-size: 24px; margin-right: 15px; transition: transform 0.3s ease;"></i>
                <span>
                    Hours: 8:00 AM - 10:00 PM
                </span>
            </p>
        </div>

    </div>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
