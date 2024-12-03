<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: white;
        }

        header {
            text-align: center;
            font-size: 2.5em;
            color: #fff;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .gallery-container {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .gallery-title {
            text-align: center;
            font-size: 2.5em;
            color: #fff;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .gallery-item {
            position: relative;
            width: 300px;
            height: 200px;
            overflow: hidden;
            border-radius: 12px;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            background: #222;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .gallery-item:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 25px rgba(255, 0, 0, 0.7); /* Stronger red glow */
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: #fff;
            padding: 12px;
            text-align: center;
            font-size: 1.1em;
            opacity: 0;
            transform: translateY(100%);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .gallery-item:hover .gallery-caption {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <div class="navbar" style="position: fixed; top: 0; width: 100%; z-index: 1000;"></div>
        <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--         <script>
            localStorage.setItem('userRole', 'guest');
        </script> -->
    </div>

    <br/>
    <!-- Gallery Section -->
    <header>
        <h3>Venue Gallery</h3>
    </header>
    <div class="gallery-container">
        <div class="gallery-grid">
            <?php
            // Array of image paths and captions
            $images = [
                ["src" => "/GPA-FrontEnd/public/images/gallery/photo1.jpg", "caption" => "USA Team"],
                ["src" => "/GPA-FrontEnd/public/images/gallery/photo2.jpg", "caption" => "Two Batsmen"],
                ["src" => "/GPA-FrontEnd/public/images/gallery/photo3.jpg", "caption" => "Bhanuka"],
                ["src" => "/GPA-FrontEnd/public/images/gallery/photo4.jpg", "caption" => "Team"],
                // Add more images as needed
            ];

            // Loop through the images array and display each item
            foreach ($images as $image) {
                echo '<div class="gallery-item">';
                echo '<img src="' . $image['src'] . '" alt="' . $image['caption'] . '">';
                echo '<div class="gallery-caption">' . $image['caption'] . '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
