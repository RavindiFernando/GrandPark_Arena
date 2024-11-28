<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player'])
?>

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
<!-- <script>
    localStorage.setItem('userRole', 'academy-player');
</script> -->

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
        <select id="category-filter">
            <option value="all">All Categories</option>
            <option value="kits">Kits</option>
            <option value="equipment">Equipment</option>
            <option value="shoes">Shoes</option>
        </select>
        <input type="text" id="search" placeholder="Search your item">
        
    </div>
</header>

<main>
    <?php
    $products = [
        ["name" => "Whole Cricket Pack", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg", "category" => "kits"],
        ["name" => "Gloves", "price" => "Rs.8000.00", "image" => "/GPA-FrontEnd/public/images/academy/kit2.webp", "category" => "equipment"],
        ["name" => "Cricket Shoes", "price" => "Rs.4000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg", "category" => "shoes"],
        ["name" => "Batting Pads", "price" => "Rs.5000.00", "image" => "/GPA-FrontEnd/public/images/academy/gloves.jpg", "category" => "equipment"],
        ["name" => "Helmet", "price" => "Rs.3500.00", "image" => "/GPA-FrontEnd/public/images/academy/helmet.jpg", "category" => "equipment"],
        ["name" => "Cricket Bag", "price" => "Rs.4500.00", "image" => "/GPA-FrontEnd/public/images/academy/bag.jpg", "category" => "kits"],
        ["name" => "Bowling Machine", "price" => "Rs.20000.00", "image" => "/GPA-FrontEnd/public/images/academy/machine.jpg", "category" => "equipment"],
        ["name" => "Training Shoes", "price" => "Rs.3000.00", "image" => "/GPA-FrontEnd/public/images/academy/shoes.jpg", "category" => "shoes"]
    ];
        // Group products by category
        $categories = ["kits" => [], "equipment" => [], "shoes" => []];
        foreach ($products as $product) {
            $categories[$product["category"]][] = $product;
        }

        // Display products grouped by category
        foreach ($categories as $categoryName => $items) {
            if (!empty($items)) {
                // Display category heading
                echo "<div class='category-section' data-category='$categoryName'>";
                echo "<h2 class='category-heading'>" . ucfirst($categoryName) . "</h2>";
                echo "<div class='product-grid'>";
                
                // Display items in the category
                foreach ($items as $product) {
                    echo "<div class='product-item' data-category='" . $product['category'] . "'>";
                    echo "<img src='" . $product['image'] . "' alt='" . $product['name'] . "'>";
                    echo "<h2>" . $product['name'] . "</h2>";
                    echo "<p>Rs. " . number_format((float)str_replace("Rs.", "", $product['price']), 2, '.', ',') . "</p>";

                    echo "<div class='buttons-container'>";
                    echo "<button class='add-to-cart'><i class='fa fa-shopping-cart' aria-hidden='true'></i></button>";
                    echo "<button class='buy-now'><i class='fa fa-shopping-bag' aria-hidden='true'></i></button>";
                    echo "</div>"; // End buttons container
                    echo "</div>"; // End product-item
                }
                
                echo "</div>"; // End product-grid
                echo "</div>"; // End category-section
            }
        }
    ?>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search");
    const categoryFilter = document.getElementById("category-filter");
    const categorySections = document.querySelectorAll(".category-section");

    // Search functionality
    searchInput.addEventListener("input", function () {
        const searchTerm = searchInput.value.toLowerCase();
        filterProducts(searchTerm, categoryFilter.value);
    });

    // Category filter functionality
    categoryFilter.addEventListener("change", function () {
        const selectedCategory = categoryFilter.value;
        filterProducts(searchInput.value.toLowerCase(), selectedCategory);
    });

    function filterProducts(searchTerm, selectedCategory) {
        categorySections.forEach((section) => {
            const products = section.querySelectorAll(".product-item");
            let hasVisibleProducts = false;

            products.forEach((product) => {
                const productName = product.querySelector("h2").textContent.toLowerCase();
                const productCategory = product.getAttribute("data-category");

                const matchesSearch = productName.includes(searchTerm);
                const matchesCategory = selectedCategory === "all" || productCategory === selectedCategory;

                if (matchesSearch && matchesCategory) {
                    product.style.display = "block";
                    hasVisibleProducts = true;
                } else {
                    product.style.display = "none";
                }
            });

            // Show or hide the entire category section based on product visibility
            section.style.display = hasVisibleProducts ? "block" : "none";
        });
    }
});
</script>

<?php include APPROOT. '/views/components/footer.php'; ?>
</body>
</html>
