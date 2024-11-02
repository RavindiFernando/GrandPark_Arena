function updatePrice() {
    const items = document.querySelectorAll('.item');
    let grandTotal = 0;

    items.forEach(item => {
        const quantityInput = item.querySelector('input[type="number"]');
        const unitPrice = parseFloat(quantityInput.getAttribute('data-price'));
        const quantity = parseInt(quantityInput.value);
        const totalPrice = unitPrice * quantity;

        item.querySelector('.item-total-price').textContent = 'Total Price: Rs.' + totalPrice.toFixed(2);
        grandTotal += totalPrice;
    });

    document.getElementById('grand-total').textContent = 'Total: Rs.' + grandTotal.toFixed(2);
}

// Initial calculation to set the correct total on page load
window.onload = updatePrice;

function handlePayment() {
    // Redirect to another page, change 'nextpage.html' to your desired page
    window.location.href = 'nextpage.html';
}

const payButton = document.querySelector('.pay-btn');
payButton.addEventListener('click', handlePayment);