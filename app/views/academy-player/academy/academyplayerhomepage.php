<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tournamentMainPage page</title>
<!--     <link rel="stylesheet" href="../../../../public/css/guest/tournaments/tournamentMainPage.css"> -->
    <link rel="stylesheet" href="../../../../public/css/components/banner.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../public/css/components/homecard.css">
    <link rel="stylesheet" href="./public/css/components/buttons.css">
    <style> * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    padding: 20px;
}

.academy-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #000; /* Black background for the text side */
    color: #fff;
    padding: 20px;
    max-width: 100%;
    height: 300px; /* Adjust height as needed */
}

.text-box {
    flex: 1;
    padding: 20px;
}

.text-box p {
    font-size: 18px;
    line-height: 1.5;
    text-align: left;
    margin-right: 20px;
}

.image-box {
    flex: 1;
    display: flex;
    justify-content: flex-end;
}

.image-box img {
    max-width: 100%;
    height: auto;
    object-fit: cover;
    max-height: 280px; /* Adjust height to fit nicely */
}

</style>
</head>

<?php include '../../components/navbar.php'; ?>   
<body>  
    <script>
        localStorage.setItem('userRole', 'registered'); 
    </script>
  <br>
    <div class="academy-section">
        <div class="text-box">
            <p>
                "Grand Park Arena operates its own cricket academy, offering structured programs for young players. With a team of experienced and certified coaches, our academy is dedicated to providing top-notch training."
            </p>
        </div>
        <div class="image-box">
            <img src="../../../../public/images/academy/image2.png" alt="Cricket Player">
        </div>
    </div>
   <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="../../../../public/images/academy/cricketplayer.png" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Don't forget your<br>session schedule</h2>
            <h2>See it now!!!</h2>
            <div class="button-container">
                <div class="button-data" data-text="View Schedule" data-variant="secondary"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-black" src="../../../../public/images/academy/academykit.png" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Having a mood to purchase something? </h2>
            <h2>Have a look into our store!!</h2>
            <div class="button-container">
                <div class="button-data" data-text="View Store" data-variant="secondary"></div>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="../../../../public/images/academy/academyhomepage2.png" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Wanna pay your <br>monthly fees?</h2>
            <div class="button-container">
                <div class="button-data" data-text="Pay Here" data-variant="secondary"></div>
            </div>
        </div>
    </div>
    
    <script src="../../../../public/js/components/homecard.js"></script>
    <script type="module" src="../../../../public/js/components/buttons.js"></script>
</body>

</html>
