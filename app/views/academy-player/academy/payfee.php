<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Your Monthly Fee</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/payfee.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'academy-player');
    </script> -->

    
    <div class="payment-container">
        <form class="payment-form">
            <h2>Pay Your Fee!!</h2>
            <div class="form-group">
                <label for="first-name">First Name</label>
                <input type="text" id="first-name" placeholder="Abinaia" required>
            </div>
            <div class="form-group">
                <label for="last-name">Last Name</label>
                <input type="text" id="last-name" placeholder="Kuganesan" required>
            </div>
            <div class="form-group">
                <label for="player-id">Player ID</label>
                <input type="text" id="player-id" placeholder="22000941" required>
            </div>
            <div class="form-group">
                <label for="phone-number">Phone Number</label>
                <input type="tel" id="phone-number" placeholder="0779365318" required>
            </div>
            <div class="form-group">
                <label for="age-category">Age Category</label>
                <input type="text" id="age-category" placeholder="Under 13" required>
            </div>
            <div class="form-group">
                <label for="amount-to-pay">Amount to Pay</label>
                <input type="text" id="amount-to-pay" value="Rs.2400.00" readonly>
            </div>
            <div class="payment-options">
                <label><input type="radio" name="payment-method" value="payhere" required> Pay here <img src="/GPA-FrontEnd/public/images/academy/payhere.png" alt="PayHere"></label>
                <label><input type="radio" name="payment-method" value="credit-card" required> Credit Card</label>
            </div>
            <div class="terms">
                <label><input type="checkbox" required> I have read and agree to the website <a href="#">terms and conditions</a>.</label>
            </div>
            <button type="submit" class="pay-btn">Pay Now</button>
        </form>
        <div class="payment-image">
            <img src="/GPA-FrontEnd/public/images/academy/virat.jpg" alt="Payment Image">
        </div>
    </div>
    
    <?php include APPROOT . '/views/components/footer.php'; ?>
</body>
</html>
