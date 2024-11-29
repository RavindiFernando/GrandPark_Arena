
document.addEventListener('DOMContentLoaded', () => {
    // Show the modal form when the "Add Item" button is clicked
    document.getElementById('add-item').addEventListener('click', showAddItemForm);

    // Handle form submission for adding an item
    document.getElementById('add-item-form').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        const formData = new FormData(this);  // Collect the form data including file
        const name = document.getElementById('item-name').value.trim();
        const price = parseFloat(document.getElementById('item-price').value.trim());
        const quantity = parseInt(document.getElementById('item-quantity').value.trim());

        const category = document.getElementById('item-category').value; // Get the selected category
        const customCategory = document.getElementById('custom-category').value.trim(); // Get the custom category if selected
        const image = document.getElementById('item-image').files[0]; // Get the selected file

        // If the "other" option is selected for category, use the custom category
        if (category === 'other' && customCategory) {
            formData.append('category', customCategory);
        } else {
            formData.append('category', category);
        }

        // Validation checks
        if (!name || isNaN(price) || isNaN(quantity) || !image || !category) {
            alert('Please fill out all fields correctly.');
            return;
        }

        if (price < 0) {
            alert('Price cannot be negative.');
            return;
        }

        if (quantity < 0) {
            alert('Quantity cannot be negative.');
            return;
        }

        // Send AJAX request to add item
        fetch('/GPA-FrontEnd/inventory/addItem', {
            method: 'POST',
            body: formData, // Send formData with file included
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item added successfully');
                    hideAddItemForm(); // Hide the form on successful submission
                    location.reload(); // Reload the page to show the new item
                } else {
                    if (data.error === 'Duplicate') {
                        alert('Error: The product name already exists. Please choose a different name.');
                    } else {
                        alert(data.message || 'Error adding item');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding item');
            });
    });

    // Handle item update
    document.querySelectorAll('.update-icon').forEach((icon) => {
        icon.addEventListener('click', function () {
            const productId = this.closest('.product-item').dataset.id;
            const productName = this.closest('.product-item').dataset.name;
            const productPrice = this.closest('.product-item').querySelector('p').textContent.replace('Rs. ', '').replace(/,/g, '');            
            const productQuantity = this.closest('.product-item').querySelectorAll('p')[1].textContent.replace('Quantity: ', '');

            // Pre-fill the form with current product details
            document.getElementById('update-item-id').value = productId;
            document.getElementById('update-item-name').value = productName;
            document.getElementById('update-item-price').value = productPrice;
            document.getElementById('update-item-quantity').value = productQuantity;

            // Clear the file input to allow re-selection of the same image
            const fileInput = document.getElementById('update-item-image');
            fileInput.value = ''; // Reset file input on click
            fileInput.addEventListener('click', () => {
                fileInput.value = ''; // Ensure clearing every time it's clicked
            });

            // Show the update item form in the modal
            showUpdateItemForm();
        });
    });

    // Handle form submission for updating item
    document.getElementById('update-item-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);  // Collect form data
        const id = document.getElementById('update-item-id').value.trim();
        const name = document.getElementById('update-item-name').value.trim();
        const price = parseFloat(document.getElementById('update-item-price').value.trim());
        const quantity = parseInt(document.getElementById('update-item-quantity').value.trim());

        // Validation checks
        if (!name || isNaN(price) || isNaN(quantity)) {
            alert('Please fill out all fields correctly.');
            return;
        }

        if (price < 0) {
            alert('Price cannot be negative.');
            return;
        }

        if (quantity < 0) {
            alert('Quantity cannot be negative.');
            return;
        }

        // Check if a new image was selected
        const image = document.getElementById('update-item-image').files[0];
        if (image) {
            formData.append('image', image);  // Add the new image to the formData
        }

        // Send AJAX request to update item
        fetch('/GPA-FrontEnd/inventory/updateItem', {
            method: 'POST',
            body: formData, // Send formData to handle file and text inputs
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Item updated successfully');
                hideUpdateItemForm(); // Hide the form on successful update
                location.reload();  // Reload page to reflect changes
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

document.addEventListener("DOMContentLoaded", function () {
    // Add Item Form
    const addCategorySelect = document.getElementById('item-category');
    const customCategoryInput = document.getElementById('custom-category');

    addCategorySelect.addEventListener('change', function () {
        if (this.value === 'other') {
            customCategoryInput.style.display = 'block'; // Show custom category input
        } else {
            customCategoryInput.style.display = 'none'; // Hide custom category input
        }
    });

    // Update Item Form
    const updateCategorySelect = document.getElementById('update-item-category');
    const updateCustomCategoryInput = document.getElementById('update-custom-category');

    updateCategorySelect.addEventListener('change', function () {
        if (this.value === 'other') {
            updateCustomCategoryInput.style.display = 'block'; // Show custom category input
        } else {
            updateCustomCategoryInput.style.display = 'none'; // Hide custom category input
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    fetchCategories('item-category');
});

// Fetch dynamic categories from the database
function fetchCategories(dropdownId) {
    fetch('/GPA-FrontEnd/inventory/getCategories')
        .then(response => response.json())
        .then(categories => {
            const dropdown = document.getElementById(dropdownId);
            dropdown.innerHTML = `<option value="">Select Category</option>`;
            categories.forEach(cat => {
                dropdown.innerHTML += `<option value="${cat.category}">${cat.category}</option>`;
            });
            dropdown.innerHTML += `<option value="other">Other</option>`;
        })
        .catch(error => console.error('Error fetching categories:', error));
}

// Handle "Other" category selection
document.getElementById('item-category').addEventListener('change', function () {
    const customCategoryInput = document.getElementById('custom-category');
    if (this.value === 'other') {
        customCategoryInput.style.display = 'block'; // Show custom category input field
    } else {
        customCategoryInput.style.display = 'none'; // Hide custom category input field
    }
});
