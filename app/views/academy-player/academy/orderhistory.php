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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #000;
            font-family: 'Poppins', sans-serif;
        }

        .store-header {
            background-color: #dbdbdb;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .store-header h1 {
            font-size: 24px;
            color: #000;
        }

        .header-buttons {
            display: flex;
            align-items: center;
        }

        .header-buttons .white-btn:hover {
            background-color: #000;
            color: #fff;
        }

        .header-buttons .btn {
            margin-left: 15px;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            background-color: #000;
            color: #fff;
        }

        .search-bar {
            margin-left: 15px;
            padding: 10px;
            background-color: black;
            border-radius: 5px;
            width: 200px;
            color: #fff;
        }

        .search-bar::placeholder {
            color: #fff;
        }

        .order-status-tabs {
            display: flex;
            margin: 20px 50px;
        }

        .tab-btn {
            flex: 1;
            max-width: 300px;
            padding: 10px;
            border: none;
            background-color: #565656;
            border-radius: 10px 10px 0 0;
            font-size: 16px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        .active-tab {
            background-color: rgb(9, 9, 9);
            outline: 2px solid rgb(206, 2, 2);
        }

        .wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            background-color: #dbdbdb;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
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
    <script>
        localStorage.setItem('userRole', 'general-player');
    </script>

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
            <button class="tab-btn active-tab" id="toBeReceivedBtn">To be received</button>
            <button class="tab-btn" id="receivedBtn">Received</button>
        </div>

        <div id="orderContainer" class="order-container">
            <div class="order-card" data-status="to-be-received">
                <div class="order-summary">
                    <p>Order <strong>#13234567</strong></p>
                    <p>Total: Rs.1000.00</p>
                    <p>Status: <span class="status-received">To be received</span></p>
                    <p>Placed on: 03 February 2024 11:32:42</p>
                </div>
                <div class="order-details-hidden">
                    <div class="order-image">
                        <img src="/GPA-FrontEnd/public/images/academy/gloves.jpg" alt="GPA Gloves">
                    </div>
                    <div class="order-details">
                        <p>Item: Gloves</p>
                        <p>Quantity: 2</p>
                        <p>Category: Equipment</p>
                        <p>Seller: GPA Academy Store</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const toBeReceivedBtn = document.getElementById('toBeReceivedBtn');
        const receivedBtn = document.getElementById('receivedBtn');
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

        toBeReceivedBtn.addEventListener('click', () => {
            filterOrders('to-be-received');
            toBeReceivedBtn.classList.add('active-tab');
            receivedBtn.classList.remove('active-tab');
        });

        receivedBtn.addEventListener('click', () => {
            filterOrders('received');
            receivedBtn.classList.add('active-tab');
            toBeReceivedBtn.classList.remove('active-tab');
        });

        searchBar.addEventListener('input', () => {
            const activeTab = toBeReceivedBtn.classList.contains('active-tab') ? 'to-be-received' : 'received';
            filterOrders(activeTab);
        });

        filterOrders('to-be-received');
    </script>
    <?php include APPROOT . '/views/components/footer.php'; ?>
</body>

</html>
