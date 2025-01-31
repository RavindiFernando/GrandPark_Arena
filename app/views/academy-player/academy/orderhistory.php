<?php
require_once APPROOT.'/helpers/auth_check.php';
authCheck(['Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store Orders</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/orderhistory.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .wrapper {
            flex: 1;
            padding: 20px;
        }
        .order-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .order-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: box-shadow 0.3s ease;
        }
        .order-card:hover {
            box-shadow: 0 3px 3px #900000;
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }
        .order-summary {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 14px;
        }
        .status-received {
            color: green;
            font-weight: bold;
        }
        .order-details-hidden {
            display: none;
            margin-top: 15px;
        }
        .order-card.expanded .order-details-hidden {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .order-image img {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }
        .order-details {
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="store-header">
        <h1>Welcome to GPA Academy Store !!</h1>
        <div class="header-buttons">
            <a href="<?php echo URLROOT; ?>/pages/viewcart">
                <button class="btn white-btn" id="viewCartBtn">View Cart</button>
            </a>
            <input type="text" placeholder="Search your item" class="search-bar" id="searchBar">
        </div>
    </div>

    <div class="wrapper">
        <div class="order-status-tabs">
            <button class="tab-btn active-tab" id="processingBtn">Processing</button>
            <button class="tab-btn" id="shippedBtn">Shipped</button>
            <button class="tab-btn" id="completedBtn">Completed</button>
            <button class="tab-btn" id="cancelledBtn">Cancelled</button>
        </div>

        <div id="orderContainer" class="order-container">
            <?php if (!empty($data['orders'])): ?>
                <?php 
                $currentOrderId = '';
                ?>
                <?php foreach ($data['orders'] as $order): ?>
                    <?php if ($currentOrderId !== $order->orderId): ?>
                        <?php if ($currentOrderId !== ''): ?>
                            </div></div>
                        <?php endif; ?>
                        
                        <div class="order-card" data-status="<?php echo htmlspecialchars($order->status); ?>">
                            <div class="order-summary">
                                <p>Order <strong>#<?php echo htmlspecialchars($order->orderId); ?></strong></p>
                                <p>Total: Rs.<?php echo number_format($order->total_amount, 2); ?></p>
                                <p>Status: <span class="status-received"><?php echo htmlspecialchars($order->status); ?></span></p>
                                <p>Placed on: <?php echo date('d F Y H:i:s', strtotime($order->order_date)); ?></p>
                            </div>
                            <div class="order-details-hidden">
                    <?php endif; ?>
                    
                    <div class="order-item">
                        <div class="order-image">
                            <img src="<?php echo URLROOT . '/' . htmlspecialchars($order->image); ?>" alt="<?php echo htmlspecialchars($order->product_name); ?>">
                        </div>
                        <div class="order-details">
                            <p>Item: <?php echo htmlspecialchars($order->product_name); ?></p>
                            <p>Quantity: <?php echo htmlspecialchars($order->quantity); ?></p>
                            <p>Price: Rs.<?php echo number_format($order->price, 2); ?></p>
                            <p>Seller: GPA Academy Store</p>
                        </div>
                    </div>
                    
                    <?php $currentOrderId = $order->orderId; ?>
                <?php endforeach; ?>
                <?php if (!empty($data['orders'])): ?>
                    </div></div>
                <?php endif; ?>
            <?php else: ?>
                <p class="no-orders">No orders found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const processingBtn = document.getElementById('processingBtn');
        const shippedBtn = document.getElementById('shippedBtn');
        const completedBtn = document.getElementById('completedBtn');
        const cancelledBtn = document.getElementById('cancelledBtn');
        const searchBar = document.getElementById('searchBar');
        const orderCards = document.querySelectorAll('.order-card');

        function filterOrders(status) {
            const searchQuery = searchBar.value.toLowerCase();
            
            orderCards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                const cardSummaryText = card.querySelector('.order-summary').textContent.toLowerCase();
                
                if ((cardStatus === status || status === 'all') && 
                    (cardSummaryText.includes(searchQuery) || searchQuery === '')) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        orderCards.forEach(card => {
            card.addEventListener('click', () => {
                card.classList.toggle('expanded');
            });
        });

        processingBtn.addEventListener('click', () => {
            filterOrders('processing');
            processingBtn.classList.add('active-tab');
            [shippedBtn, completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
        });

        shippedBtn.addEventListener('click', () => {
            filterOrders('shipped');
            shippedBtn.classList.add('active-tab');
            [processingBtn, completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
        });

        completedBtn.addEventListener('click', () => {
            filterOrders('completed');
            completedBtn.classList.add('active-tab');
            [processingBtn, shippedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
        });

        cancelledBtn.addEventListener('click', () => {
            filterOrders('cancelled');
            cancelledBtn.classList.add('active-tab');
            [processingBtn, shippedBtn, completedBtn].forEach(btn => btn.classList.remove('active-tab'));
        });

        searchBar.addEventListener('input', () => {
            const activeTab = document.querySelector('.active-tab').id.replace('Btn', '').toLowerCase();
            filterOrders(activeTab);
        });

        filterOrders('processing');
    </script>
</body>
</html>
