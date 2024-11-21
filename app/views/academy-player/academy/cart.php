<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store - Cart</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/cart.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'general-player');
    </script>
</div>
    <div class="container">
        <!-- Header Section -->
        <header>
            <h1>Welcome to your cart page !!</h1>
            <div class="header-buttons">
            <button id="view-orders-btn" class="header-btn">View Orders</button>
            <input id="search-bar" type="text" placeholder="Search your item" class="search-bar">

            </div>
        </header>

        <!-- Cart Section -->
        <section class="cart-section">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- First Cart Item -->
                    <tr class="cart-item">
                        <td>
                            <input class="check_box" type="checkbox">
                            <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="SS Gloves" class="cart-image">
                        </td>
                        <td>SS Gloves</td>
                        <td>Rs.1500.00</td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn">+</button>
                                <input class="quantity-input" type="number" value="2" min="1">
                                <button class="quantity-btn">-</button>
                            </div>
                        </td>
                        <td>Rs.3000.00</td>
                        <td><i class="fas fa-trash-alt"></i></td>
                    </tr>
                    <!-- Repeat for more items if necessary -->
                    <tr class="cart-item">
                        <td>
                            <input class="check_box" type="checkbox">
                            <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="SS Gloves" class="cart-image">
                        </td>
                        <td>SS Gloves</td>
                        <td>Rs.1500.00</td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn">+</button>
                                <input class="quantity-input" type="number" value="2" min="1">
                                <button class="quantity-btn">-</button>
                            </div>
                        </td>
                        <td>Rs.3000.00</td>
                        <td><i class="fas fa-trash-alt"></i></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Footer Buttons -->
        <div class="cart-buttons">
            <button class="cart-btn">Update Cart</button>
            <button class="cart-btn checkout-btn">Check Out</button>
        </div>
    </div>
    <script src="/GPA-FrontEnd/public/js/academyplayer/academy/cart.js"></script>
    <script>
        localStorage.setItem('userRole', 'registered');
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("search");
        });
    </script>
    <script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>
    <?php include APPROOT . '/views/components/footer.php'; ?>
</body>
</html>
