<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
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

</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'general-player');
    </script> -->

    <div class="store-header">
        <h1>Welcome to GPA Academy Store !!</h1>
        <div class="header-buttons">
            <input type="text" placeholder="Search your item" class="search-bar" id="searchBar">
        </div>
        
    </div>


    
    <div class="wrapper">
    <div class="order-status-tabs">
        <button class="tab-btn active-tab" id="toBeReceivedBtn">To be received</button>
        <button class="tab-btn" id="receivedBtn">Received</button>
    </div>

        <div class="order-container" id="orderContainer">
            <div class="order-card" data-status="to-be-received">
                <div class="order-image">
                    <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Jersey">
                </div>
                <div class="order-details">
                    <p>Order <strong>#13234567</strong></p>
                    <p>Gloves</p>
                    <p>Qty: 2</p>
                    <p>Total: Rs.1000.00</p>
                    <p>Status: <span class="status-received">To be received</span></p>
                </div>

                <div class="order-date">
    <p>Placed on 03 February 2024 11.32.42</p>
    </div>
    <div class="order-actions">
        <button class="update-btn">Update</button>
        <button class="cancel-btn">Cancel</button>
    </div>


            </div>

            <div class="order-card" data-status="received">
                <div class="order-image">
                    <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Jersey">
                </div>
                <div class="order-details">
                    <p>Order <strong>#13234568</strong></p>
                    <p>GPA Jersey</p>
                    <p>Qty: 1</p>
                    <p>Total: Rs.500.00</p>
                    <p>Status: <span class="status-received">Received</span></p>
                </div>

                <div class="order-date">
                    <p>Placed on 02 January 2024 12.30.45</p>
                </div>
                <div class="order-actions">
        <button class="update-btn">Update</button>
        <button class="cancel-btn">Cancel</button>
    </div>
            </div>

            <div class="order-card" data-status="to-be-received">
                <div class="order-image">
                    <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Jersey">
                </div>
                <div class="order-details">
                    <p>Order <strong>#13234569</strong></p>
                    <p>GPA Jersey</p>
                    <p>Qty: 3</p>
                    <p>Total: Rs.1500.00</p>
                    <p>Status: <span class="status-received">To be received</span></p>
                </div>

                <div class="order-date">
                    <p>Placed on 01 March 2024 10.20.35</p>
                </div>
                <div class="order-actions">
        <button class="update-btn">Update</button>
        <button class="cancel-btn">Cancel</button>
    </div>
            </div>
            <div class="order-card" data-status="received">
                <div class="order-image">
                    <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Jersey">
                </div>
                <div class="order-details">
                    <p>Order <strong>#13234569</strong></p>
                    <p>GPA Jersey</p>
                    <p>Qty: 3</p>
                    <p>Total: Rs.1500.00</p>
                    <p>Status: <span class="status-received">Received</span></p>
                </div>

                <div class="order-date">
                    <p>Placed on 01 March 2024 10.20.35</p>
                </div>
                <div class="order-actions">
        <button class="update-btn">Update</button>
        <button class="cancel-btn">Cancel</button>
    </div>
            </div>
            <div class="order-card" data-status="to-be-received">
                <div class="order-image">
                    <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Jersey">
                </div>
                <div class="order-details">
                    <p>Order <strong>#13234569</strong></p>
                    <p>GPA Jersey</p>
                    <p>Qty: 3</p>
                    <p>Total: Rs.1500.00</p>
                    <p>Status: <span class="status-received">To be received</span></p>
                </div>

                <div class="order-date">
                    <p>Placed on 01 March 2024 10.20.35</p>
                </div>
                <div class="order-actions">
        <button class="update-btn">Update</button>
        <button class="cancel-btn">Cancel</button>
    </div>
            </div>

        </div>
    </div>

    <script src="/GPA-FrontEnd/public/js/manager/academy/orderhistory.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>
    </div>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>

</html>