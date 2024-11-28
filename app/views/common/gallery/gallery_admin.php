<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management</title>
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

        .gallery-container {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .gallery-title {
            text-align: center;
            font-size: 2.5em;
            color: #fff;
            margin-top: 50px;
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

        /* Admin Form Styles */
        .admin-form {
            margin: 20px auto;
            max-width: 400px;
            padding: 20px;
            background-color: #1c1c1c;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(255, 0, 0, 0.3);
            color: white;
        }

        .admin-form h3 {
            margin-bottom: 15px;
            text-align: center;
            text-transform: uppercase;
        }

        .admin-form input,
        .admin-form button {
            width: 95%;
            margin: 10px 0;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 8px;
            background-color: #333;
            color: #fff;
        }

        .admin-form button {
            background-color: #9B0000;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .admin-form button:hover {
            background-color: #ff0000;
        }

        .delete-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff4c4c;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .delete-btn:hover {
            background-color: #ff0000;
        }
    </style>
</head>

<br>
    <div class="navbar"style="position: fixed; top: 0; width: 100%; z-index: 1000;">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--         <script>
            localStorage.setItem('userRole', 'admin'); // Set role for admin
        </script> -->
    </div>
    <div class="gallery-container">
        <h3 class="gallery-title">Manage Gallery</h3>

        <!-- Admin Form for Adding Images -->
        <div class="admin-form">
            <h3>Add New Image</h3>
            <form action="/add_image.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="caption" placeholder="Image Caption" required>
                <input type="file" name="image" accept="image/*" required>
                <button type="submit">Add Image</button>
            </form>
        </div>

        <!-- Gallery Section -->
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
            foreach ($images as $index => $image) {
                echo '<div class="gallery-item">';
                echo '<img src="' . $image['src'] . '" alt="' . $image['caption'] . '">';
                echo '<div class="gallery-caption">' . $image['caption'] . '</div>';
                // Delete button
                echo '<form action="/delete_image.php" method="POST" style="display: inline-block; position: absolute; top: 0; right: 0;">';
                echo '<input type="hidden" name="imageIndex" value="' . $index . '">';
                echo '<button type="submit" class="delete-btn">Delete</button>';
                echo '</form>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>

</html>
