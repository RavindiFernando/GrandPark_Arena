<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store - Cart</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/cart.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'academy-player');
    </script> -->

    <div class="container">
        <!-- Header Section -->
        <header>
            <h1>Welcome to your cart page !!</h1>
            <div class="header-buttons">
            <a href="<?php echo URLROOT; ?>/orderhistory">
            <button id="view-orders-btn" class="header-btn">View Orders</button> </a>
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
    <?php if (!empty($data['cartItems'])): ?>
        <?php foreach ($data['cartItems'] as $item): ?>
            <tr class="cart-item">
                <td>
                    <input class="check_box" type="checkbox">
                    <img src="/GPA-FrontEnd/<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->name) ?>" class="cart-image">
                </td>
                <td><?= htmlspecialchars($item->name) ?></td>
                <td>Rs.<?= number_format($item->price, 2) ?></td>
                <td>
                    <div class="quantity-control">
                        <button class="quantity-btn">+</button>
                        <input class="quantity-input" type="number" value="<?= $item->quantity ?>" min="1">
                        <button class="quantity-btn">-</button>
                    </div>
                </td>
                <td>Rs.<?= number_format($item->quantity * $item->price, 2) ?></td>
                <td><i class="fas fa-trash-alt" data-item-id="<?= $item->cartItemId ?>"></i></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="empty-cart-message">Your cart is empty</td>
        </tr>
    <?php endif; ?>
</tbody>


            </table>
            <div class="cart-summary">
    <div class="total-amount">
        <strong>Total Amount: </strong>
        <span> Rs. <?= number_format($data['cartTotal'], 2) ?></span>
    </div>
</div>

        </section>

        <!-- Footer Buttons -->
        <div class="cart-buttons">
            <button class="cart-btn checkout-btn">Check Out</button>
        </div>
    </div>
    <script src="/GPA-FrontEnd/public/js/academyplayer/academy/cart.js"></script>  
    <!-- Add this before </body> -->
<!-- Order Summary Modal -->
<div id="orderSummaryModal" class="modal">
    <div class="modal-content">
        <h2>Order Summary</h2>
        <div id="itemsList" class="summary-content"></div>
        <div id="modalTotal"></div>
        <div class="modal-buttons">
            <button id="confirmCheckout">Confirm</button>
            <button id="cancelCheckout">Cancel</button>
        </div>
    </div>
</div>
</body>
</html>