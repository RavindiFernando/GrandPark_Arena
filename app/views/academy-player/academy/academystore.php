<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Academy-Player','General-Player'])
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
    <style>/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
}

.modal-content {
    background-color: #1a1a1a;
    color: white;
    margin: 10% auto;
    padding: 20px;
    border-radius: 10px;
    width: 80%;
    max-width: 500px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
}

.summary-content {
    margin: 20px 0;
}

.summary-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #333;
}

.summary-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 5px;
}

.summary-details h3 {
    margin: 0 0 10px 0;
}

.quantity-control {
    display: flex;
    align-items: center;
    margin: 20px 0;
}

.quantity-control label {
    margin-right: 10px;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    background-color: #333;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
}

.quantity-input {
    width: 50px;
    height: 30px;
    text-align: center;
    margin: 0 10px;
    background-color: #222;
    border: 1px solid #444;
    color: white;
    border-radius: 4px;
}

#quickOrderTotal {
    font-size: 18px;
    font-weight: bold;
    margin: 15px 0;
}

.modal-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.modal-buttons button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

#confirmQuickOrder {
    background-color: #222;
    color: white;
}

#cancelQuickOrder {
    background-color: #f44336;
    color: white;
}

</style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <header>
        <div class="logo">
            <h1>GPA STORES</h1>
        </div>

        <div class="header-buttons">
            <a href="<?php echo URLROOT; ?>/orderhistory">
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
        
       
// In the main section where products are displayed
foreach ($categories as $categoryName => $items) {
    if (!empty($items)) {
        echo "<div class='category-section' data-category='" . htmlspecialchars($categoryName) . "'>";
        echo "<h2 class='category-heading'>" . htmlspecialchars(ucfirst($categoryName)) . "</h2>";
        echo "<div class='product-grid'>";

        // Filter out items with quantity less than 5
        $availableItems = array_filter($items, function($product) {
            return $product->quantity >= 5;
        });

        // Check if there are any available items after filtering
        if (empty($availableItems)) {
            echo "<p class='no-items-message'>No items currently available in this category.</p>";
        } else {
            foreach ($availableItems as $product) {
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

        // Add this to your existing script section

// Add this to your existing script section
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add small delay for each item to create a cascade effect
                const delay = Array.from(entry.target.parentElement.children).indexOf(entry.target) * 100;
                entry.target.style.animationDelay = `${delay}ms`;
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    const productItems = document.querySelectorAll('.product-item');
    productItems.forEach(item => observer.observe(item));
});

// Add this to your existing script section
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    // Observer for category headings
    const headingObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    // Observer for products (existing code)
    const productObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = Array.from(entry.target.parentElement.children).indexOf(entry.target) * 100;
                entry.target.style.animationDelay = `${delay}ms`;
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    // Observe both headings and products
    const categoryHeadings = document.querySelectorAll('.category-heading');
    const productItems = document.querySelectorAll('.product-item');

    categoryHeadings.forEach(heading => headingObserver.observe(heading));
    productItems.forEach(item => productObserver.observe(item));
});

    </script>
 <!-- Order Summary Modal -->
<div id="quickOrderModal" class="modal">
    <div class="modal-content">
        <h2>Quick Order Summary</h2>
        <div id="quickOrderItem" class="summary-content">
            <!-- Item details will be inserted here -->
        </div>
        <div class="quantity-control">
            <label for="quick-quantity">Quantity:</label>
            <button class="quantity-btn" id="decrease-btn">-</button>
            <input id="quick-quantity" class="quantity-input" type="number" value="1" min="1">
            <button class="quantity-btn" id="increase-btn">+</button>
        </div>
        <div id="quickOrderTotal"></div>
        <div class="modal-buttons">
            <button id="confirmQuickOrder">Proceed to Payment</button>
            <button id="cancelQuickOrder">Cancel</button>
        </div>
    </div>
</div>

<script src="/GPA-FrontEnd/public/js/academyplayer/academy/quickorder.js"></script>

</body>

</html>