<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../../../../public/css/components/banner.css"> 
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="./public/css/components/buttons.css">
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">
    <?php include '../../components/navbar.php'; ?> 
    <script>
        localStorage.setItem('userRole', 'guest'); 
    </script>

    <div id="banner-section"></div>
    <script src="../../../../public/js/components/banner.js"></script><!-- Link to external JavaScript -->
    <script>
        const homeBannerItems = [
            { text: "Contact Us", src: "../../../../public/images/tournament/MSC_Cricket_003.jpg", type: "image" },
            { text: "Contact Us", src: "../../../../public/images/tournament/poonaclubltd-slider-img-3.jpg", type: "image" }
        ];
        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>

    <!-- Directions Box (Google Map) -->
    <div style="width: 100%; height: 400px; padding: 10px;">
        <iframe src="https://maps.google.com/maps?q=Grand%20Park%20arena&t=&z=13&ie=UTF8&iwloc=&output=embed" 
                style="width: 100%; height: 100%; border: 0;"></iframe>
    </div>

    <!-- Contact Form and Information Section -->
    <div style="display: flex; justify-content: space-between; padding: 20px; width: 100%;">
        <!-- Contact Form -->
        <div style="flex: 1; padding: 20px; max-width: 50%; box-sizing: border-box;">
            <div style="background-color: #333; padding: 20px; border-radius: 8px; color: #fff;">
                <p style="font-size: 14px; line-height: 1.5;">
                    For general inquiries about any of our bookings, tournaments, or events, please call us OR complete the
                    information request form below. One of our team will get back to you shortly.
                </p>
                <form action="#" method="POST">
                    <label for="name" style="display: block; margin: 10px 0;">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Full Name" 
                           style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">

                    <label for="contact" style="display: block; margin: 10px 0;">Contact No</label>
                    <input type="text" id="contact" name="contact" placeholder="Contact No" 
                           style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">

                    <label for="email" style="display: block; margin: 10px 0;">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email" 
                           style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">

                    <label for="message" style="display: block; margin: 10px 0;">Message</label>
                    <textarea id="message" name="message" placeholder="Message" 
                              style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; height: 80px;"></textarea>

                    <button type="submit" style="width: 100%; padding: 10px; background-color: #fff; color: #333; border: none; border-radius: 4px; margin-top: 10px;">
                        Submit
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Information -->
        <div style="flex: 1; padding: 20px; max-width: 40%; box-sizing: border-box;">
            <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; color: #333;">
                <p><strong>Address:</strong><br> Grand Park Arena, Devananda Rd, Piliyandala, RW29+FQ2.</p>
                <p><strong>Phone:</strong><br> 0777364194</p>
                <p><strong>Email:</strong><br> grandparkarena@gmail.com</p>
            </div>
        </div>
    </div>
</body>
</html>
