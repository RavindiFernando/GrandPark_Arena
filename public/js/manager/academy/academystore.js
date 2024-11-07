document.addEventListener('DOMContentLoaded', () => {
    // Bind the 'add-item' button to show the form
    document.getElementById('add-item').addEventListener('click', addItem);
});

// Function to show the Add Item form
function addItem() {
    console.log("Add item button clicked!");

    const formHTML = `
        <div id="add-item-form-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center; z-index: 1000;">
            <div id="add-item-form" style="background: white; padding: 20px; border-radius: 8px; width: 300px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                <h2>Add New Item</h2>
                <form id="add-item-form-element">
                    <label for="name">Item Name:</label>
                    <input type="text" id="name" name="name" required>
                    <label for="price">Price:</label>
                    <input type="number" id="price" name="price" required>
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" required>
                    <label for="image">Image URL:</label>
                    <input type="text" id="image" name="image" required>
                    <button type="submit">Add Item</button>
                    <button type="button" id="cancel-button">Cancel</button>
                </form>
            </div>
        </div>
    `;
    
    // Insert the form HTML into the page
    document.body.insertAdjacentHTML('beforeend', formHTML);

    // Bind the cancel button to close the form
    document.getElementById('cancel-button').addEventListener('click', () => {
        document.getElementById('add-item-form-overlay').remove();
    });

    // Bind form submission to handle adding the item
    document.getElementById('add-item-form-element').addEventListener('submit', submitAddItemForm);
}

// Handle form submission
async function submitAddItemForm(event) {
    event.preventDefault(); // Prevent the default form submission

    const name = document.getElementById('name').value;
    const price = document.getElementById('price').value;
    const quantity = document.getElementById('quantity').value;
    const image = document.getElementById('image').value;

    const itemData = {
        name: name,
        price: price,
        quantity: quantity,
        image: image
    };

    try {
        const response = await fetch('/GPA-FrontEnd/app/controllers/Inventory/addItem', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(itemData)
        });

        const result = await response.json();

        if (result.success) {
            alert('Item added successfully');
            // Optionally refresh the product list after adding the item
            fetchProducts(); // Ensure this function exists to refresh the product display
        } else {
            alert('Failed to add item: ' + result.message);
        }

        // Close the form
        document.getElementById('add-item-form-overlay').remove();
    } catch (error) {
        console.error('Error adding item:', error);
        alert('Error adding item');
    }
}
