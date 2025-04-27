<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Manager'])
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/academyinventory.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'manager');
</script> -->
<header>
    <div class="logo">
        <h1>GPA Academy Inventory</h1>
    </div>

    <div class="header-buttons">
        <button id="add-item"><i class="fa fa-cart-plus"></i> Add item </button>
        
        <?php
        // Initialize categories dynamically from the data
        $categories = [];
        if (!empty($data['items'])) {
            foreach ($data['items'] as $item) {
                if (!isset($categories[$item->category])) {
                    $categories[$item->category] = [];
                }
                $categories[$item->category][] = $item;
            }
        }

        // Dynamic category filter dropdown
        echo "<select id='category-filter'>";
        echo "<option value='all'>All Categories</option>";
        foreach (array_keys($categories) as $cat) {
            echo "<option value='" . htmlspecialchars($cat) . "'>" . htmlspecialchars(ucfirst($cat)) . "</option>";
        }
        echo "</select>";
        ?>
        
        <input type="text" id="search-item" placeholder="Search your item">
    </div>
</header>
 
<?php if(!empty($data['lowStockItems'])): ?>
<div class="low-stock-alert">
    
    <div class="alert-content">
        
        <ul class="low-stock-list">
            <?php foreach($data['lowStockItems'] as $item): ?>
                <li>
                    <span class="item-name"><?php echo htmlspecialchars($item->name); ?></span>
                    <span class="item-quantity <?php echo $item->quantity <= 2 ? 'critical' : ''; ?>">
                        <?php echo $item->quantity; ?> units left
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
        
    </div>
</div>
<?php endif; ?>
    <main>
        <div class="product-grid" id="product-grid">
            <?php
            if (!empty($data['items'])):
                $categories = [];
                foreach ($data['items'] as $item) {
                    $categories[$item->category][] = $item;
                }
                foreach ($categories as $categoryName => $items): ?>
                    <div class="category-group">
                        <h2 class="category-name"><?php echo htmlspecialchars(ucfirst($categoryName)); ?></h2>
                        <div class="category-items">
                            <?php foreach ($items as $item): ?>
                                <div class="product-item" data-id="<?php echo $item->id; ?>" data-name="<?php echo $item->name; ?>">
                                    <img src="<?php echo htmlspecialchars($item->image); ?>"
                                        alt="<?php echo htmlspecialchars($item->name); ?>" class="product-image">
                                    <h2><?php echo htmlspecialchars($item->name); ?></h2>
                                    <p>Rs. <?php echo number_format((float) str_replace("Rs.", "", $item->price), 2, '.', ','); ?>
                                    </p>

                                    <p>Quantity: <?php echo htmlspecialchars($item->quantity); ?></p>
                                    <div class="product-actions">
                                        <i class="fa fa-pencil-square-o update-icon" aria-hidden="true"></i>
                                        <i class="fa fa-trash-o delete-icon" aria-hidden="true"></i>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No items found in the inventory.</p>
            <?php endif; ?>
        </div>
    </main>

    <!-- Add Item Form (Popup Modal) -->
    <div id="add-item-form-container" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close-button" onclick="hideAddItemForm()">×</span>
            <form id="add-item-form" enctype="multipart/form-data">
                <h3>Add New Item</h3>

                <!-- Name Input -->
                <label for="item-name">Name:</label>
                <input type="text" id="item-name" name="name" required>

                <!-- Price Input -->
                <label for="item-price">Price (Rs.):</label>
                <input type="number" id="item-price" name="price" required>

                <!-- Quantity Input -->
                <label for="item-quantity">Quantity:</label>
                <input type="number" id="item-quantity" name="quantity" required>

                <!-- Category Input -->
                <label for="item-category">Category:</label>
                <select id="item-category" name="category" required>
                    <!-- Categories dynamically populated via JavaScript -->
                </select>
                <input type="text" id="custom-category" name="customCategory" placeholder="Enter custom category"
                    style="display: none;">
                <br>
                <!-- Image Input -->
                <label for="item-image">Image:</label>
                <input type="file" id="item-image" name="image" required>

                <button type="submit">Add Item</button>
            </form>
        </div>
    </div>




    <!-- Update Item Form (Popup Modal) -->
    <div id="update-item-form-container" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close-button" onclick="hideUpdateItemForm()">×</span>
            <form id="update-item-form" enctype="multipart/form-data">
                <h3>Update Item</h3>
                <input type="hidden" id="update-item-id" name="id">

                <label for="update-item-name">Name:</label>
                <input type="text" id="update-item-name" name="name" required>

                <label for="update-item-price">Price (Rs.):</label>
                <input type="number" id="update-item-price" name="price" required>

                <label for="update-item-quantity">Quantity:</label>
                <input type="number" id="update-item-quantity" name="quantity" required>


                <!-- Category Input -->
                <label for="update-item-category">Category:</label>
                <select id="update-item-category" name="category" required>
                    <!-- Categories will be populated dynamically -->
                </select>
                <input type="text" id="update-custom-category" name="custom-category"
                    placeholder="Enter custom category" style="display: none;">


                <label for="update-item-image">Image:</label>
                <input type="file" id="update-item-image" name="image">
                <img id="update-item-existing-image" src="" alt="Current Image" style="display: none;">
                <button type="submit">Update Item</button>
            </form>
        </div>
    </div>


    <script src="/GPA-FrontEnd/public/js/manager/academy/academyinventory.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("search-item");

            // Search functionality to filter product items by name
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

        document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-item");
    const categoryFilter = document.getElementById("category-filter");
    const categoryGroups = document.querySelectorAll(".category-group");

    // Search functionality to filter product items by name
    searchInput.addEventListener("input", function () {
        filterProducts();
    });
    
    // Category filter functionality
    categoryFilter.addEventListener("change", function() {
        filterProducts();
    });
    
    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        
        categoryGroups.forEach((group) => {
            const categoryName = group.querySelector(".category-name").textContent.toLowerCase();
            const products = group.querySelectorAll(".product-item");
            let hasVisibleProducts = false;
            
            // Show/hide category based on filter
            const categoryVisible = selectedCategory === "all" || 
                                   categoryName.includes(selectedCategory.toLowerCase());
            
            if (categoryVisible) {
                // Filter products within visible categories
                products.forEach((product) => {
                    const productName = product.querySelector("h2").textContent.toLowerCase();
                    
                    if (productName.includes(searchTerm)) {
                        product.style.display = "block";
                        hasVisibleProducts = true;
                    } else {
                        product.style.display = "none";
                    }
                });
                
                // Show category only if it has visible products
                group.style.display = hasVisibleProducts ? "block" : "none";
            } else {
                group.style.display = "none";
            }
        });
    }
});

    </script>

</body>

</html>