document.addEventListener('DOMContentLoaded', () => {
    // Show the modal form when the "Add Item" button is clicked
    document.getElementById('add-item').addEventListener('click', showAddItemForm);

    // Handle form submission for adding an item
    document.getElementById('add-item-form').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        // Collect form data
        const name = document.getElementById('item-name').value;
        const price = document.getElementById('item-price').value;
        const quantity = document.getElementById('item-quantity').value;
        const image = document.getElementById('item-image').value;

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
