// Sample product data
let products = [
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Gloves", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" },
    { id: 1, name: "Whole Cricket Pack", price: 8000.00, quantity: 25, image: "../../../../public/images/academy/gloves.jpg" }
    
    
];

// Function to render products
function renderProducts() {
    const productGrid = document.querySelector('.product-grid');
    productGrid.innerHTML = ''; // Clear current products
    products.forEach(product => {
        productGrid.innerHTML += `
            <div class='product-item' data-id='${product.id}'>
                <img src='${product.image}' alt='${product.name}'>
                <h2>${product.name}</h2>
                <p>Rs. ${product.price}</p>
                <p>Quantity: ${product.quantity}</p>
                <div class='product-actions'>
                    <i class='fa fa-pencil-square-o update-icon' aria-hidden='true'></i>
                    <i class='fa fa-trash-o delete-icon' aria-hidden='true'></i>
                </div>
            </div>
        `;
    });
}

// Function to add a new item
function addItem() {
    const newItem = {
        id: products.length + 1,
        name: prompt('Enter product name:'),
        price: prompt('Enter product price:'),
        quantity: prompt('Enter product quantity:'),
        image: '../../../../public/images/academy/gloves.jpg' // You can modify to let users add custom images
    };
    if (newItem.name && newItem.price && newItem.quantity) {
        products.push(newItem);
        renderProducts(); // Re-render products after adding
    }
}

// Function to search for items
function searchItems() {
    const searchTerm = prompt('Enter product name to search:').toLowerCase();
    const filteredProducts = products.filter(product => product.name.toLowerCase().includes(searchTerm));
    const productGrid = document.querySelector('.product-grid');
    productGrid.innerHTML = ''; // Clear current products
    filteredProducts.forEach(product => {
        productGrid.innerHTML += `
            <div class='product-item'>
                <img src='${product.image}' alt='${product.name}'>
                <h2>${product.name}</h2>
                <p>Rs. ${product.price}</p>
                <p>Quantity: ${product.quantity}</p>
                <div class='product-actions'>
                    <i class='fa fa-pencil-square-o update-icon' aria-hidden='true'></i>
                    <i class='fa fa-trash-o delete-icon' aria-hidden='true'></i>
                </div>
            </div>
        `;
    });
}

// Function to update an item
function updateItem(productId) {
    const product = products.find(p => p.id === productId);
    if (product) {
        const newName = prompt('Enter new product name:', product.name);
        const newPrice = prompt('Enter new product price:', product.price);
        const newQuantity = prompt('Enter new product quantity:', product.quantity);
        product.name = newName;
        product.price = newPrice;
        product.quantity = newQuantity;
        renderProducts(); // Re-render after updating
    }
}

// Function to delete an item
function deleteItem(productId) {
    products = products.filter(product => product.id !== productId);
    renderProducts(); // Re-render after deleting
}

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
    renderProducts(); // Initial render of products

    // Add item event
    document.getElementById('add-item').addEventListener('click', addItem);

    // Search item event
    document.getElementById('search-item').addEventListener('click', searchItems);

    // Update and Delete events using event delegation
    document.querySelector('.product-grid').addEventListener('click', (e) => {
        if (e.target.classList.contains('update-icon')) {
            const productId = parseInt(e.target.closest('.product-item').getAttribute('data-id'));
            updateItem(productId);
        }
        if (e.target.classList.contains('delete-icon')) {
            const productId = parseInt(e.target.closest('.product-item').getAttribute('data-id'));
            if (confirm('Are you sure you want to delete this item?')) {
                deleteItem(productId);
            }
        }
    });
});
