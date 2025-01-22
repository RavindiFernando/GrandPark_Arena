<?php
require_once APPROOT . '/helpers/auth_check.php';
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
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <header>
        <div class="logo">
            <h1>Welcome to GPA Academy Store !!</h1>
        </div>

        <div class="header-buttons">
            <a href="<?php echo URLROOT; ?>/pages/orderhistory">
                <button id="view-orders">View Orders</button>
            </a>
            <a href="<?php echo URLROOT; ?>/Cart">
                <button id="view-cart">View Cart</button>
            </a>

            <?php
            // Initialize categories dynamically from the data
            $categories = [];
            if (isset($data['products']) && !empty($data['products'])) {
                foreach ($data['products'] as $product) {
                    if (!isset($categories[$product->category])) {
                        $categories[$product->category] = [];
                    }
                    $categories[$product->category][] = $product;
                }
            }

            // Dynamic category filter dropdown
            echo "<select id='category-filter'>";
            echo "<option value='all'>All Categories</option>";
            foreach (array_keys($categories) as $cat) {
                echo "<option value='" . htmlspecialchars($cat) . "'>" . htmlspecialchars($cat) . "</option>";
            }
            echo "</select>";
            ?>

            <input type="text" id="search" placeholder="Search your item">
        </div>
    </header>

    <main>
        <?php
        // Display products grouped by category
        foreach ($categories as $categoryName => $items) {
            if (!empty($items)) {
                echo "<div class='category-section' data-category='" . htmlspecialchars($categoryName) . "'>";
                echo "<h2 class='category-heading'>" . htmlspecialchars(ucfirst($categoryName)) . "</h2>";
                echo "<div class='product-grid'>";

                foreach ($items as $product) {
                    echo "<div class='product-item' data-category='" . htmlspecialchars($product->category) . "'>";
                    // Match the image path structure from academyinventory.php
                    echo "<img src='/GPA-FrontEnd/" . htmlspecialchars($product->image) . "' alt='" . htmlspecialchars($product->name) . "' class='product-image'>";
                    echo "<h2>" . htmlspecialchars($product->name) . "</h2>";
                    echo "<p>Rs. " . number_format($product->price, 2, '.', ',') . "</p>";
                    echo "<div class='buttons-container'>";
                    echo "<button class='add-to-cart' data-id='" . $product->id . "'><i class='fa fa-shopping-cart' aria-hidden='true'></i></button>";
                    echo "<button class='buy-now' data-id='" . $product->id . "'><i class='fa fa-shopping-bag' aria-hidden='true'></i></button>";
                    echo "</div>";
                    echo "</div>";
                }



                echo "</div>";
                echo "</div>";
            }
        }
        ?>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("search");
            const categoryFilter = document.getElementById("category-filter");
            const categorySections = document.querySelectorAll(".category-section");

            // Search functionality
            searchInput.addEventListener("input", function() {
                const searchTerm = searchInput.value.toLowerCase();
                filterProducts(searchTerm, categoryFilter.value);
            });

            // Category filter functionality
            categoryFilter.addEventListener("change", function() {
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

                    section.style.display = hasVisibleProducts ? "block" : "none";
                });
            }
        });


        document.addEventListener('DOMContentLoaded', function() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');

                    fetch('/GPA-FrontEnd/AcademyStore/addToCart', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `productId=${productId}`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Item added to cart successfully!');
                            } else {
                                alert('Failed to add item to cart');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while adding item to cart');
                        });
                });
            });
        });
    </script>
</body>

</html>