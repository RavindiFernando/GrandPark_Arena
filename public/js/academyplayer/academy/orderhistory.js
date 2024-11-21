// Select elements
const toBeReceivedBtn = document.getElementById('toBeReceivedBtn');
const receivedBtn = document.getElementById('receivedBtn');
const viewCartBtn = document.getElementById('viewCartBtn');
const searchBar = document.getElementById('searchBar');
const orderContainer = document.getElementById('orderContainer');
const orderCards = document.querySelectorAll('.order-card');

// Function to filter orders based on status
function filterOrders(status) {
    const searchQuery = searchBar.value.toLowerCase(); // Get search query

    orderCards.forEach(card => {
        const itemName = card.querySelector('.order-details p:nth-child(2)').textContent.toLowerCase();
        const cardStatus = card.getAttribute('data-status');

        // Check if the card matches the search query and status
        if (
            (cardStatus === status || status === 'all') &&
            (itemName.includes(searchQuery) || searchQuery === '')
        ) {
            card.style.display = 'flex'; // Show the card
        } else {
            card.style.display = 'none'; // Hide the card
        }
    });
}

// Event listener for 'To be received' button
toBeReceivedBtn.addEventListener('click', () => {
    filterOrders('to-be-received');
    toBeReceivedBtn.classList.add('active-tab');
    receivedBtn.classList.remove('active-tab');
});

// Event listener for 'Received' button
receivedBtn.addEventListener('click', () => {
    filterOrders('received');
    receivedBtn.classList.add('active-tab');
    toBeReceivedBtn.classList.remove('active-tab');
});

// Event listener for 'View Cart' button (redirect to cart page)
viewCartBtn.addEventListener('click', () => {
    window.location.href = '/GPA-FrontEnd/pages/viewcart'; // Update with your cart page URL
});

// Event listener for search bar
searchBar.addEventListener('input', () => {
    const activeTab = toBeReceivedBtn.classList.contains('active-tab') ? 'to-be-received' : 'received';
    filterOrders(activeTab);
});

// Initially display 'To be received' orders
filterOrders('to-be-received');
