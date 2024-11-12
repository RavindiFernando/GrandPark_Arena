<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment & Billing</title>
    <link rel="stylesheet" href="../../../../public/css/academy-player/academy/paybill.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../../public/css/components/footer.css"> 
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
</head>
<?php include '../../components/navbar.php' ?>
<body>
<h1>Payment & Billing</h1>
    <div class="payment-billing-container">
        <div class="billing-details">
            <h2>Billing Details</h2>
            <form>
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
                    <input type="text" id="player-id" value="22000941" readonly>
                </div>
                <div class="form-group">
                    <label for="phone-number">Phone Number</label>
                    <input type="tel" id="phone-number" placeholder="Enter your phone number" required>
                </div>
            </form>
        </div>

        <div class="order-summary">
            <p>Kindly note that we do not hand-deliver the order</p>
            <div class="item">
                <img src="../../../../public/images/academy/gloves.jpg" alt="GPA Jersey">
                <div class="item-details">
                    <p>Name: GPA Jersey</p>
                    <p>Unit Price: Rs.1000.00</p>
                    <div class="quantity">
                        <label for="quantity1">Quantity:</label>
                        <input type="number" id="quantity1" value="2" min="1" data-price="1000" onchange="updatePrice()">
                    </div>
                    <p class="item-total-price">Total Price: Rs.2000.00</p>
                </div>
            </div>

            <div class="item">
                <img src="../../../../public/images/academy/gloves.jpg" alt="GPA Jersey">
                <div class="item-details">
                    <p>Name: GPA Jersey</p>
                    <p>Unit Price: Rs.1000.00</p>
                    <div class="quantity">
                        <label for="quantity2">Quantity:</label>
                        <input type="number" id="quantity2" value="2" min="1" data-price="1000" onchange="updatePrice()">
                    </div>
                    <p class="item-total-price">Total Price: Rs.2000.00</p>
                </div>
            </div>

            <div class="total-amount">
                <p id="grand-total">Total: Rs.4000.00</p>
            </div>

            <div class="payment-options">
                <label><input type="radio" name="payment-method" value="payhere" required> Pay Here <img src="../../../../public/images/academy/payhere.png" alt="PayHere"></label>
                <label><input type="radio" name="payment-method" value="credit-card" required> Credit Card</label>
            </div>
            <div class="terms">
                <label><input type="checkbox" required> I have read and agree to the website <a href="#">terms and conditions</a>.</label>
            </div>
            <button type="button" class="pay-btn">Pay Here</button>
        </div>
        <!-- <div class="billing-image">
            <img src="../../../../public/images/academy/paybill.png" alt="Payment Process">
        </div> -->
    </div>
    <script src="../../../../public/js/academyplayer/academy/paybill.js"></script>
    <script>
        localStorage.setItem('userRole', 'registered');
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("search");
        });
    </script>
    <?php include '../../components/footer.php' ?>
    <script src="../../../../public/js/components/navbar.js"></script>
</body>
</html>
