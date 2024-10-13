<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store</title>
    <!-- Use Font Awesome 4.7.0 for consistent icon usage -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/manager/academy/academyinventory.css">
</head>
<body>
    <?php include '../../components/navbar.php'; ?> 
    <header>
        <div class="logo">
            <h1>GPA Academy Inventory !!</h1>
        </div>
        <div class="header-buttons">
            <button id="add-item"><i class="fa fa-cart-plus"></i> Add item</button>
            <button id="search-item"><i class="fa fa-filter"></i> Search item</button>
        </div>
    </header>

    <main>
    <div class="product-grid">
        <?php
            // Sample product data
            $products = [
                ["name" => "Whole Cricket Pack", "price" => 8000.00, "quantity" => 25, "image" => "../../../../public/images/academy/gloves.jpg"],
                //this is not working.It is defined in js file
            ];
            

            // Render product cards
            foreach ($products as $product) {
                echo "<div class='product-item'>";
                echo "<img src='" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>Rs. " . $product['price'] . "</p>";
                echo "<p>Quantity: " . $product['quantity'] . "</p>";
                echo "<div class='product-actions'>";
                echo "<i class='fa fa-pencil-square-o update-icon' aria-hidden='true'></i>";
                echo "<i class='fa fa-trash-o delete-icon' aria-hidden='true'></i>";
                echo "</div>";
                echo "</div>";
            }
        ?>
    </div>
    </main>
    <script src="../../../../public/js/manager/academy/academystore.js"></script>

</body>
</html>
