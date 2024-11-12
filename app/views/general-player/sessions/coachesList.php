<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaches</title>
    <link rel="stylesheet" href="../../../../public/css/general-player/sessions/coachesList.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php
    // Assuming you'd like to set user role dynamically
    echo "<script>
        localStorage.setItem('userRole', 'player');
    </script>";
    ?>
    
    <div id="navbar-container"></div>
    <script src="../../../../public/js/components/navbar.js"></script>

    <header class="header-background">
        <img src="../../../../public/images/coachPageImg.png" alt="Background Image">
        <div class="header-text">
            <h2>COACHES</h2>
            <p>The Club Cricket Academy have an unrivalled team of dynamic, experienced coaches with a huge amount of relevant and current coaching experience in the game.</p>
        </div>
    </header>

    <div id="coaches-container" class="coaches-container"></div>

    <!-- Add this script to handle fetching the data -->
    <script src="../../../../public/js/general-player/sessions/coachesList.js"></script>
    <script src="../../../../public/js/components/buttons.js"></script>
    <script src="../../../../public/js/components/navbar.js"></script>

</body>

</html>