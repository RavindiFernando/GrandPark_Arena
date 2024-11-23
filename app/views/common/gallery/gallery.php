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
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        /* Gallery Styles */
        .gallery-container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .gallery-title {
            text-align: center;
            font-size: 2em;
            color: #333;
            margin-bottom: 20px;
        }

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 10px;
            text-align: center;
            font-size: 1em;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-caption {
            opacity: 1;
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
    <!-- Gallery Section -->
    <div class="gallery-container">
        <h2 class="gallery-title">Our Venue Gallery</h2>
        <div class="gallery-grid">
            <?php
                // Array of image paths and captions
                $images = [
                    ["src" => "/GPA-FrontEnd/public/images/gallery/photo1.jpg", "caption" => "usa team"],
                    ["src" => "/GPA-FrontEnd/public/images/gallery/photo2.jpg", "caption" => "two batsman"],
                    ["src" => "/GPA-FrontEnd/public/images/gallery/photo3.jpg", "caption" => "bhanuka"],
                    ["src" => "/GPA-FrontEnd/public/images/gallery/photo4.jpg", "caption" => "team"],
                    // Add more images as needed
                ];

                // Loop through the images array and display each item
                foreach ($images as $image) {
                    echo '<div class="gallery-item" style="width: 300px; height: 200px;">';
                    echo '<img src="' . $image['src'] . '" alt="' . $image['caption'] . '">';
                    echo '<div class="gallery-caption">' . $image['caption'] . '</div>';
                    echo '</div>';
                }
            ?>
        </div>
    </div>

</body>
</html>
