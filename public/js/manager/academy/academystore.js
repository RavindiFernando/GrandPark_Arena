document.addEventListener('DOMContentLoaded', () => {
    // Show the modal form when the "Add Item" button is clicked
    document.getElementById('add-item').addEventListener('click', showAddItemForm);

    // Handle form submission for adding an item
    document.getElementById('add-item-form').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        // Collect form data and validate
        const name = document.getElementById('item-name').value.trim();
        const price = document.getElementById('item-price').value.trim();
        const quantity = document.getElementById('item-quantity').value.trim();
        const image = document.getElementById('item-image').value.trim();

        if (!name || !price || !quantity || !image) {
            alert('Please fill out all fields.');
            return;
        }

        // Send AJAX request to add item
        fetch('/GPA-FrontEnd/inventory/addItem', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name, price, quantity, image })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data); // Log the response to debug
                if (data.success) {
                    alert('Item added successfully');
                    hideAddItemForm(); // Hide the form on successful submission
                    location.reload(); // Reload the page to show the new item
                } else {
                    alert(data.message || 'Error adding item');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding item');
            });
    });

    // Handle search box transformation
    const searchButton = document.getElementById('search-item');
    if (searchButton) {
        searchButton.addEventListener('click', transformToSearchBox);
    }

    // Handle item update
    document.querySelectorAll('.update-icon').forEach((icon) => {
        icon.addEventListener('click', function () {
            const productId = this.closest('.product-item').dataset.id;
            const productName = this.closest('.product-item').dataset.name;
            const productPrice = this.closest('.product-item').querySelector('p').textContent.replace('Rs. ', '');
            const productQuantity = this.closest('.product-item').querySelectorAll('p')[1].textContent.replace('Quantity: ', '');
            const productImage = this.closest('.product-item').querySelector('img').src;

            // Pre-fill the form with current product details
            document.getElementById('update-item-id').value = productId;
            document.getElementById('update-item-name').value = productName;
            document.getElementById('update-item-price').value = productPrice;
            document.getElementById('update-item-quantity').value = productQuantity;
            document.getElementById('update-item-image').value = productImage;

            showUpdateItemForm();
        });
    });

    // Handle form submission for updating item
    document.getElementById('update-item-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('update-item-id').value;
        const name = document.getElementById('update-item-name').value.trim();
        const price = document.getElementById('update-item-price').value.trim();
        const quantity = document.getElementById('update-item-quantity').value.trim();
        const image = document.getElementById('update-item-image').value.trim();

        if (!name || !price || !quantity || !image) {
            alert('Please fill out all fields.');
            return;
        }

        // Send AJAX request to update item
        fetch('/GPA-FrontEnd/inventory/updateItem', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id, name, price, quantity, image })
        })
            .then(response => response.json())  // Try to parse the response as JSON
            .then(data => {
                if (data.success) {
                    alert('Item updated successfully');
                    hideUpdateItemForm();
                    location.reload();
                } else {
                    alert(data.message || 'Error updating item');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating item');
            });
    });

    // Handle delete item
    document.querySelectorAll('.delete-icon').forEach((icon) => {
        icon.addEventListener('click', function () {
            const productId = this.closest('.product-item').dataset.id;
            if (confirm('Are you sure you want to delete this item?')) {
                // Send DELETE request to delete item
                fetch(`/GPA-FrontEnd/inventory/deleteItem/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Item deleted successfully');
                            location.reload();  // Reload page to reflect changes
                        } else {
                            alert(data.message || 'Error deleting item');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting item');
                    });
            }
        });
    });
});

// Function to show the Add Item form as a popup modal
function showAddItemForm() {
    const formContainer = document.getElementById('add-item-form-container');
    formContainer.style.display = 'block'; // Display the modal
}

// Function to hide the Add Item form
function hideAddItemForm() {
    const formContainer = document.getElementById('add-item-form-container');
    formContainer.style.display = 'none'; // Hide the modal
}

// Function to transform the search button into a search box
function transformToSearchBox() {
    const searchButton = document.getElementById('search-item');
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.placeholder = 'Search by item name...';
    searchInput.id = 'search-input';
    searchButton.parentNode.replaceChild(searchInput, searchButton); // Replace button with input

    // Add event listener to filter items as user types
    searchInput.addEventListener('input', filterItems);

    // Change the button text to 'Search'
    searchInput.focus();

    // Add a close button (X) to reset the search and revert to the original button
    const closeButton = document.createElement('button');
    closeButton.textContent = 'X';
    closeButton.id = 'close-search';
    closeButton.onclick = resetSearch;

    // Insert the close button next to the search input
    searchInput.parentNode.appendChild(closeButton);
}

// Function to filter the items based on the search input
function filterItems() {
    const searchQuery = document.getElementById('search-input').value.toLowerCase();
    const items = document.querySelectorAll('.product-item');

    items.forEach(item => {
        const itemName = item.getAttribute('data-name').toLowerCase();
        if (itemName.includes(searchQuery)) {
            item.style.display = 'block'; // Show item
        } else {
            item.style.display = 'none'; // Hide item
        }
    });
}

// Function to reset the search and revert the input back to a button
function resetSearch() {
    const searchInput = document.getElementById('search-input');
    searchInput.value = ''; // Clear search input
    filterItems(); // Reapply filter to reset the items

    // Replace the search input with the original button
    const searchButton = document.createElement('button');
    searchButton.id = 'search-item';
    searchButton.innerHTML = '<i class="fa fa-filter"></i> Search item';
    searchButton.onclick = transformToSearchBox;

    searchInput.parentNode.replaceChild(searchButton, searchInput); // Replace input with button

    // Remove the close button
    const closeButton = document.getElementById('close-search');
    if (closeButton) {
        closeButton.remove();
    }
}

// Function to show the Update Item form as a popup modal
function showUpdateItemForm() {
    const formContainer = document.getElementById('update-item-form-container');
    formContainer.style.display = 'block'; // Display the modal
}

// Function to hide the Update Item form
function hideUpdateItemForm() {
    const formContainer = document.getElementById('update-item-form-container');
    formContainer.style.display = 'none'; // Hide the modal
}
