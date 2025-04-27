<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Academy-Player','General-Player'])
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
        
        .status-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .cancel-btn {
            background-color: #f44336;
            color: white;
        }
        
        .cancel-btn:hover {
            background-color: #d32f2f;
        }
        
        .status-actions {
            margin-top: 10px;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            font-family: 'Poppins', sans-serif;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .modal-header h2 {
            margin: 0;
            color: #333;
            font-size: 1.5rem;
        }
        
        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #333;
        }
        
        .modal-body {
            margin-bottom: 20px;
        }
        
        .modal-body p {
            margin: 10px 0;
            line-height: 1.5;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .modal-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .confirm-btn {
            background-color: #f44336;
            color: white;
        }
        
        .confirm-btn:hover {
            background-color: #d32f2f;
        }
        
        .cancel-modal-btn {
            background-color: #e0e0e0;
            color: #333;
        }
        
        .cancel-modal-btn:hover {
            background-color: #d0d0d0;
        }
        
        .refund-policy {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 10px 15px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="store-header">
        <h1>Welcome to GPA Academy Store !!</h1>
        <div class="header-buttons">
            <a href="<?php echo URLROOT; ?>/Cart">
                <button class="btn white-btn" id="viewCartBtn">View Cart</button>
            </a>
            <input type="text" placeholder="Search your item" class="search-bar" id="searchBar">
        </div>
    </div>

    <div class="wrapper">
        <div class="order-status-tabs">
            <button class="tab-btn active-tab" id="processingBtn">Processing</button>
            <button class="tab-btn" id="completedBtn">Completed</button>
            <button class="tab-btn" id="cancelledBtn">Cancelled</button>
            <button class="tab-btn" id="refundedBtn">Refunded</button>
        </div>

        <div id="orderContainer" class="order-container">
            <?php if (!empty($data['orders'])): ?>
                <?php
                $currentOrderId = '';
                ?>
                <?php foreach ($data['orders'] as $order): ?>
                    <?php if ($currentOrderId !== $order->orderId): ?>
                        <?php if ($currentOrderId !== ''): ?>
        </div>
    </div>
<?php endif; ?>

<div class="order-card" data-status="<?php echo htmlspecialchars($order->status); ?>">
    <div class="order-summary">
        <p>Order: #<?php echo htmlspecialchars($order->orderId); ?></p>
        <p>Total: Rs.<?php echo number_format($order->total_amount, 2); ?></p>
        <p>Status: <span class="status-<?php echo strtolower(htmlspecialchars($order->status)); ?>"><?php echo htmlspecialchars($order->status); ?></span></p>
        <p>Placed on: <?php echo date('d F Y H:i:s', strtotime($order->order_date)); ?></p>
        
        <!-- Add cancel button for processing orders -->
        <?php if($order->status === 'processing'): ?>
        <div class="status-actions">
            <button class="status-btn cancel-btn" data-orderid="<?php echo $order->orderId; ?>" data-status="cancelled" data-amount="<?php echo $order->total_amount; ?>" data-date="<?php echo $order->order_date; ?>">Cancel Order</button>
        </div>
        <?php endif; ?>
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

<!-- Cancellation Confirmation Modal -->
<div id="cancellationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Order Cancellation</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to cancel this order?</p>
            
            <div class="refund-policy">
                <p><strong>Refund Policy:</strong></p>
                <p>• Refund amount must be collected from the GPA Arena physically.</p>
                <p id="refundAmount">• Full refund: Rs. <span></span></p>
                <p id="partialRefund" style="display: none;">• Partial refund (70%): Rs. <span></span> (Order is older than 14 days)</p>
            </div>
        </div>
        <div class="modal-footer">
            <button id="confirmCancellation" class="modal-btn confirm-btn">Confirm Cancellation</button>
            <button class="modal-btn cancel-modal-btn">Cancel</button>
        </div>
    </div>
</div>

<script src="/GPA-FrontEnd/public/js/academyplayer/academy/orderhistory.js"></script>
<script>
    // Get the modal
    const modal = document.getElementById("cancellationModal");
    const closeBtn = document.querySelector(".close");
    const cancelModalBtn = document.querySelector(".cancel-modal-btn");
    const confirmBtn = document.getElementById("confirmCancellation");
    const successPopup = document.getElementById("successPopup");
    
    let currentOrderId = null;
    let currentStatus = null;
    
    // Add event listeners for the cancel buttons
    document.querySelectorAll('.cancel-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Get order details
            currentOrderId = this.dataset.orderid;
            currentStatus = this.dataset.status;
            const orderAmount = parseFloat(this.dataset.amount);
            const orderDate = new Date(this.dataset.date);
            const today = new Date();
            
            // Calculate days difference
            const diffTime = Math.abs(today - orderDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Update refund information in the modal
            const fullRefundElement = document.getElementById("refundAmount");
            const partialRefundElement = document.getElementById("partialRefund");
            
            if (diffDays > 14) {
                // Show partial refund (70%)
                const partialRefundAmount = (orderAmount * 0.7).toFixed(2);
                fullRefundElement.style.display = "none";
                partialRefundElement.style.display = "block";
                partialRefundElement.querySelector("span").textContent = partialRefundAmount;
            } else {
                // Show full refund
                fullRefundElement.style.display = "block";
                partialRefundElement.style.display = "none";
                fullRefundElement.querySelector("span").textContent = orderAmount.toFixed(2);
            }
            
            // Show the modal
            modal.style.display = "block";
        });
    });
    
    // Close the modal when clicking the close button
    closeBtn.addEventListener("click", function() {
        modal.style.display = "none";
    });
    
    // Close the modal when clicking the cancel button
    cancelModalBtn.addEventListener("click", function() {
        modal.style.display = "none";
    });
    
    // Close the modal when clicking outside of it
    window.addEventListener("click", function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    });
    
    // Handle the confirmation button click
    confirmBtn.addEventListener("click", function() {
        // Hide the modal
        modal.style.display = "none";
        
        // Process the cancellation
        fetch('/GPA-FrontEnd/managerOrderController/updateOrderStatus', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `orderId=${currentOrderId}&status=${currentStatus}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                successPopup.textContent = `Order #${currentOrderId} has been cancelled! Please visit GPA Arena to collect your refund.`;
                successPopup.style.display = 'block';
                
                // Hide the message after 3 seconds
                setTimeout(() => {
                    successPopup.style.display = 'none';
                }, 3000);
                
                // Reload the page after a short delay to show the updated status
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            successPopup.textContent = 'An error occurred. Please try again.';
            successPopup.style.backgroundColor = '#f44336';
            successPopup.style.display = 'block';
            
            setTimeout(() => {
                successPopup.style.display = 'none';
            }, 3000);
        });
    });
</script>
</body>

</html>
