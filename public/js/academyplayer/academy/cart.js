// Wait until the DOM content is fully loaded
document.addEventListener("DOMContentLoaded", function() {
    // Select all cart items
    const cartItems = document.querySelectorAll('.cart-item');

    // Iterate through each cart item
    cartItems.forEach((item) => {
        const incrementBtn = item.querySelector('.quantity-btn:nth-child(1)'); // "+" button
        const decrementBtn = item.querySelector('.quantity-btn:nth-child(3)'); // "-" button
        const quantityInput = item.querySelector('input[type="number"]'); // Quantity input field
        const price = parseFloat(item.querySelector('td:nth-child(3)').innerText.replace('Rs.', '').replace(',', '')); // Product price
        const totalPriceCell = item.querySelector('td:nth-child(5)'); // Total price cell

        // Update the total price when the quantity changes
        const updateTotalPrice = () => {
            let quantity = parseInt(quantityInput.value);
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1; // Ensure quantity is at least 1
                quantityInput.value = 1;
            }
            const totalPrice = price * quantity;
            totalPriceCell.innerText = 'Rs.' + totalPrice.toFixed(2); // Update total price in the table
        };

        // Add event listener for the increment button
        incrementBtn.addEventListener('click', () => {
            let quantity = parseInt(quantityInput.value);
            quantity += 1; // Increment quantity
            quantityInput.value = quantity; // Update the input field
            updateTotalPrice(); // Update the total price
        });

        // Add event listener for the decrement button
        decrementBtn.addEventListener('click', () => {
            let quantity = parseInt(quantityInput.value);
            if (quantity > 1) {
                quantity -= 1; // Decrement quantity, but don't go below 1
                quantityInput.value = quantity;
                updateTotalPrice();
            }
        });

        // Add event listener for manual input change
        quantityInput.addEventListener('change', () => {
            updateTotalPrice();
        });
    });

    // Handle "Update Cart" button click
    document.querySelector('.cart-btn').addEventListener('click', () => {
        alert('Cart updated successfully!');
        // Optionally, you can send the updated cart data to the backend here using AJAX or Fetch.
    });

    // Handle "Check Out" button click
    document.querySelector('.checkout-btn').addEventListener('click', () => {
        alert('Proceeding to checkout...');
        // Redirect to the checkout page or send the form data to the server
    });
});
