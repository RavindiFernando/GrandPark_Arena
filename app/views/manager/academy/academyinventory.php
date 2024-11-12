<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/academyinventory.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/components/navbar.php'; ?>

<!-- academyinventory.php (view file) -->
<header>
    <div class="logo">
        <h1>GPA Academy Inventory !!</h1>
    </div>
    <div class="header-buttons">
        <button id="add-item"><i class="fa fa-cart-plus"></i> Add item</button>
        <button id="search-item" onclick="transformToSearchBox()"><i class="fa fa-filter"></i> Search item</button>
    </div>
</header>

<main>
    <div class="product-grid" id="product-grid">
        <?php if (!empty($data['items'])): ?>
            <?php foreach ($data['items'] as $item): ?>
                <div class="product-item" data-id="<?php echo $item->id; ?>" data-name="<?php echo $item->name; ?>">
                    <img src="<?php echo $item->image; ?>" alt="<?php echo $item->name; ?>">
                    <h2><?php echo $item->name; ?></h2>
                    <p>Rs. <?php echo $item->price; ?></p>
                    <p>Quantity: <?php echo $item->quantity; ?></p>
                    <div class="product-actions">
                        <i class="fa fa-pencil-square-o update-icon" aria-hidden="true"></i>
                        <i class="fa fa-trash-o delete-icon" aria-hidden="true"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No items found in the inventory.</p>
        <?php endif; ?>
    </div>
</main>

<!-- Add Item Form (Initially hidden, will be shown dynamically by JS) -->
<div id="add-item-form-container" style="display: none;">
    <form id="add-item-form">
        <h3>Add New Item</h3>
        <label for="item-name">Name:</label>
        <input type="text" id="item-name" name="name" required>

        <label for="item-price">Price (Rs.):</label>
        <input type="number" id="item-price" name="price" required>

        <label for="item-quantity">Quantity:</label>
        <input type="number" id="item-quantity" name="quantity" required>

        <label for="item-image">Image URL:</label>
        <input type="text" id="item-image" name="image" required>

        <button type="submit">Add Item</button>
        <button type="button" onclick="hideAddItemForm()">Cancel</button>
    </form>
</div>

<script src="/GPA-FrontEnd/public/js/manager/academy/academystore.js"></script>


</body>
</html>
