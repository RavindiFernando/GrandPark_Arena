<?php
require_once APPROOT.'/helpers/auth_check.php';
authCheck(['Manager']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store Orders</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/orderhistory.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Add styles for the success message popup */
        .success-popup {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: fadeIn 0.3s, fadeOut 0.3s 2.7s;
            font-family: 'Poppins', sans-serif;
        }
        
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        
        @keyframes fadeOut {
            from {opacity: 1; transform: translateY(0);}
            to {opacity: 0; transform: translateY(-20px);}
        }
    </style>
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="store-header">
        <h1>Welcome to GPA Academy Store !!</h1>
        <div class="header-buttons">
            <input type="text" placeholder="Search orders" class="search-bar" id="searchBar">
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
                foreach ($data['orders'] as $order):
                    if ($currentOrderId !== $order->orderId):
                        if ($currentOrderId !== ''): ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="order-card" data-status="<?php echo htmlspecialchars($order->status); ?>">
                            <div class="order-summary">
                                <p><i class="fas fa-shopping-cart"></i> Order <strong>#<?php echo htmlspecialchars($order->orderId); ?></strong></p>
                                <p><i class="fas fa-user"></i> Customer ID: <strong><?php echo htmlspecialchars($order->userId); ?></strong></p>
                                <p><i class="fas fa-envelope"></i> Customer Email: <strong><?php echo htmlspecialchars($order->customer_email); ?></strong></p>
                                <p><i class="fas fa-money-bill"></i> Total: Rs.<?php echo number_format($order->total_amount, 2); ?></p>
                                <p><i class="fas fa-clock"></i> Status: <span class="status-received"><?php echo htmlspecialchars($order->status); ?></span></p>
                                <p><i class="fas fa-calendar"></i> Placed on: <?php echo date('d F Y H:i:s', strtotime($order->order_date)); ?></p>
                                
                                <div class="status-actions">
                                    <?php if($order->status === 'shipped'): ?>
                                        <button class="status-btn complete-btn" data-orderid="<?php echo $order->orderId; ?>" data-status="completed">Mark Completed</button>
                                        <button class="status-btn cancel-btn" data-orderid="<?php echo $order->orderId; ?>" data-status="cancelled">Cancel Order</button>
                                    <?php endif; ?>
                                    <?php if($order->status === 'processing'): ?>
                                        <button class="status-btn ship-btn" data-orderid="<?php echo $order->orderId; ?>" data-status="shipped">Mark Shipped</button>
                                        <button class="status-btn cancel-btn" data-orderid="<?php echo $order->orderId; ?>" data-status="cancelled">Cancel Order</button>
                                    <?php endif; ?>
                                </div>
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
                            
                        </div>
                    </div>

                    <?php 
                    $currentOrderId = $order->orderId;
                endforeach;
                
                if (!empty($data['orders'])): ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="no-orders">No orders found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Success message popup -->
    <div id="successPopup" class="success-popup"></div>

    <script>
        document.querySelectorAll('.order-summary').forEach(summary => {
            summary.addEventListener('click', (e) => {
                if (!e.target.classList.contains('status-btn')) {
                    const card = summary.closest('.order-card');
                    card.classList.toggle('expanded');
                }
            });
        });

        const processingBtn = document.getElementById('processingBtn');
        const shippedBtn = document.getElementById('shippedBtn');
        const completedBtn = document.getElementById('completedBtn');
        const cancelledBtn = document.getElementById('cancelledBtn');
        const searchBar = document.getElementById('searchBar');
        const orderCards = document.querySelectorAll('.order-card');
        const successPopup = document.getElementById('successPopup');

        // Function to show success message
        function showSuccessMessage(message) {
            successPopup.textContent = message;
            successPopup.style.display = 'block';
            
            // Hide the message after 3 seconds
            setTimeout(() => {
                successPopup.style.display = 'none';
            }, 3000);
        }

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

        document.querySelectorAll('.status-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const orderId = this.dataset.orderid;
                const status = this.dataset.status;
                
                fetch('/GPA-FrontEnd/pages/updateOrderStatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `orderId=${orderId}&status=${status}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show appropriate success message based on the action
                        let successMessage = '';
                        
                        if (status === 'shipped') {
                            successMessage = `Order #${orderId} has been marked as shipped!`;
                        } else if (status === 'completed') {
                            successMessage = `Order #${orderId} has been marked as completed!`;
                        } else if (status === 'cancelled') {
                            successMessage = `Order #${orderId} has been cancelled!`;
                        }
                        
                        showSuccessMessage(successMessage);
                        
                        // Reload the page after a short delay to show the updated status
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showSuccessMessage('An error occurred. Please try again.');
                });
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
