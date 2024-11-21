// Select elements
const toBeReceivedBtn = document.getElementById('toBeReceivedBtn');
const receivedBtn = document.getElementById('receivedBtn');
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


// Event listener for search bar
searchBar.addEventListener('input', () => {
    const activeTab = toBeReceivedBtn.classList.contains('active-tab') ? 'to-be-received' : 'received';
    filterOrders(activeTab);
});

// Initially display 'To be received' orders
filterOrders('to-be-received');

document.addEventListener('DOMContentLoaded', function () {
    // Handle Update button click
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function () {
            alert('Update functionality coming soon!');
            // Add your update logic here
        });
    });

    // Handle Cancel button click
    document.querySelectorAll('.cancel-btn').forEach(button => {
        button.addEventListener('click', function () {
            const confirmation = confirm('Are you sure you want to cancel this order?');
            if (confirmation) {
                alert('Order canceled successfully!');
                // Add your cancel logic here
            }
        });
    });
});

