// Select all cart items
const cartItems = document.querySelectorAll('.cart-item');

// Handle quantity changes
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', async function() {
        const cartItemId = this.closest('.cart-item').querySelector('.fa-trash-alt').dataset.itemId;
        const quantity = this.value;

        const response = await fetch('/GPA-FrontEnd/Cart/updateQuantity', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `cartItemId=${cartItemId}&quantity=${quantity}`
        });

        if (response.ok) {
            location.reload();
        }
    });
});

// Handle increment/decrement buttons
document.querySelectorAll('.quantity-btn').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.quantity-input');
        const currentValue = parseInt(input.value);
        
        if (this.textContent === '+') {
            input.value = currentValue + 1;
        } else if (currentValue > 1) {
            input.value = currentValue - 1;
        }
        
        input.dispatchEvent(new Event('change'));
    });
});

// Handle delete buttons
document.querySelectorAll('.fa-trash-alt').forEach(deleteBtn => {
    deleteBtn.addEventListener('click', async function() {
        const cartItemId = this.dataset.itemId;
        
        if (confirm('Are you sure you want to remove this item?')) {
            const response = await fetch('/GPA-FrontEnd/Cart/deleteItem', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `cartItemId=${cartItemId}`
            });
            
            if (response.ok) {
                window.location.href = '/GPA-FrontEnd/Cart';
            }
        }
    });
});

// Handle search functionality
const searchBar = document.getElementById('search-bar');
searchBar.addEventListener('input', () => {
    const searchValue = searchBar.value.toLowerCase();
    cartItems.forEach(item => {
        const itemName = item.querySelector('td:nth-child(2)').innerText.toLowerCase();
        item.style.display = itemName.includes(searchValue) ? '' : 'none';
    });
});

// Handle checkout button
document.querySelector('.checkout-btn').addEventListener('click', () => {
    window.location.href = '/GPA-FrontEnd/pages/paymentCheckOut';
});

// Handle view orders button
document.getElementById('view-orders-btn').addEventListener('click', () => {
    window.location.href = '/GPA-FrontEnd/AllControllers/orderhistory';
});
