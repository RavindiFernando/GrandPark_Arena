<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/academy-player/academy/academystore.css"> 
    
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'guest');
</script>
<header>
    <div class="logo">
        <h1>Welcome to GPA Academy Store !!</h1>
    </div>

    <div class="header-buttons">
    <a href="<?php echo URLROOT; ?>/pages/orderhistory">
        <button id="view-orders">View Orders</button>
        </a>
        <a href="<?php echo URLROOT; ?>/pages/viewcart">
        <button id="view-cart">View Cart</button>
        </a>
        <input type="text" id="search" placeholder="Search your item">
    </div>
</header>

<main>
    <div class="product-grid">
        <?php
            // Sample product data
            $products = [
                ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
                ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg"],
            ];

            // Render product cards
            foreach ($products as $product) {
                echo "<div class='product-item'>";
                echo "<img src='" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['price'] . "</p>";
                // Buttons container
                echo "<div class='buttons-container'>";
                echo "<button class='add-to-cart'><i class='fa fa-shopping-cart' aria-hidden='true'></i></button>";
                echo "<button class='buy-now'><i class='fa fa-shopping-bag' aria-hidden='true'></i></button>";
                echo "</div>"; // End buttons container
                echo "</div>";
            }
        ?>
    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("search");

        // Search functionality (simplified)
        searchInput.addEventListener("input", function () {
            const searchTerm = searchInput.value.toLowerCase();
            const products = document.querySelectorAll(".product-item");

            products.forEach((product) => {
                const productName = product.querySelector("h2").textContent.toLowerCase();
                if (productName.includes(searchTerm)) {
                    product.style.display = "block";
                } else {
                    product.style.display = "none";
                }
            });
        });
    });
</script>

<?php include APPROOT. '/views/components/footer.php'; ?>
</body>
</html>
