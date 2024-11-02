// Function to render products (now also includes data-id)
function renderProducts(products) {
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

// Fetch products from the server
async function fetchProducts() {
    try {
        const response = await fetch('/GPA-FrontEnd/app/controllers/Inventory/getItems'); // Adjust to your actual endpoint
        const products = await response.json();
        renderProducts(products);
    } catch (error) {
        console.error('Error fetching products:', error);
    }
}

// Function to add a new item
async function addItem() {
    const name = prompt('Enter product name:');
    const price = prompt('Enter product price:');
    const quantity = prompt('Enter product quantity:');
    const image = prompt('Enter image URL:'); 

    if (name && price && quantity) {
        const newItem = { name, price, quantity, image };
        try {
            const response = await fetch('/GPA-FrontEnd/app/controllers/Inventory/addItem', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(newItem),
            });
            if (response.ok) {
                fetchProducts(); // Re-fetch products after adding
            } else {
                alert('Failed to add item: ' + response.statusText); // Log response status
            }
        } catch (error) {
            console.error('Error adding item:', error);
        }
    }
}


// Function to update an item
async function updateItem(productId) {
    const productElement = document.querySelector(`.product-item[data-id='${productId}']`);
    const productName = productElement.querySelector('h2').innerText;
    const productPrice = productElement.querySelector('p:nth-of-type(1)').innerText.replace('Rs. ', '');
    const productQuantity = productElement.querySelector('p:nth-of-type(2)').innerText.replace('Quantity: ', '');

    const newName = prompt('Enter new product name:', productName);
    const newPrice = prompt('Enter new product price:', productPrice);
    const newQuantity = prompt('Enter new product quantity:', productQuantity);
    const newImage = prompt('Enter new image URL:', productElement.querySelector('img').src);

    const updatedItem = { name: newName, price: newPrice, quantity: newQuantity, image: newImage };

    try {
        const response = await fetch(`/GPA-FrontEnd/app/controllers/Inventory/updateItem/${productId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(updatedItem),
        });
        if (response.ok) {
            fetchProducts(); // Re-fetch products after updating
        } else {
            alert('Failed to update item.');
        }
    } catch (error) {
        console.error('Error updating item:', error);
    }
}

// Function to delete an item
async function deleteItem(productId) {
    try {
        const response = await fetch(`/GPA-FrontEnd/app/controllers/Inventory/deleteItem/${productId}`, {
            method: 'DELETE',
        });
        if (response.ok) {
            fetchProducts(); // Re-fetch products after deleting
        } else {
            alert('Failed to delete item.');
        }
    } catch (error) {
        console.error('Error deleting item:', error);
    }
}

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
    fetchProducts(); // Initial fetch of products

    // Add item event
    document.getElementById('add-item').addEventListener('click', addItem);

    // Search item event
    document.getElementById('search-item').addEventListener('click', searchItems);

    // Update and Delete events using event delegation
    document.querySelector('.product-grid').addEventListener('click', (e) => {
        const productId = parseInt(e.target.closest('.product-item').getAttribute('data-id'));
        if (e.target.classList.contains('update-icon')) {
            updateItem(productId);
        }
        if (e.target.classList.contains('delete-icon')) {
            if (confirm('Are you sure you want to delete this item?')) {
                deleteItem(productId);
            }
        }
    });
});
