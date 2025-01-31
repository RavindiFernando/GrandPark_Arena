const processingBtn = document.getElementById('processingBtn');
const shippedBtn = document.getElementById('shippedBtn');
const completedBtn = document.getElementById('completedBtn');
const cancelledBtn = document.getElementById('cancelledBtn');
const searchBar = document.getElementById('searchBar');
const orderCards = document.querySelectorAll('.order-card');

function filterOrders(status) {
    const searchQuery = searchBar.value.toLowerCase();
    
    orderCards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        const cardSummaryText = card.querySelector('.order-summary').textContent.toLowerCase();
        
        if ((cardStatus === status || status === 'all') && 
            (cardSummaryText.includes(searchQuery) || searchQuery === '')) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Event listeners for status buttons
processingBtn.addEventListener('click', () => {
    filterOrders('processing');
    processingBtn.classList.add('active-tab');
    [shippedBtn, completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
});

shippedBtn.addEventListener('click', () => {
    filterOrders('shipped');
    shippedBtn.classList.add('active-tab');
    [processingBtn, completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
});

completedBtn.addEventListener('click', () => {
    filterOrders('completed');
    completedBtn.classList.add('active-tab');
    [processingBtn, shippedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
});

cancelledBtn.addEventListener('click', () => {
    filterOrders('cancelled');
    cancelledBtn.classList.add('active-tab');
    [processingBtn, shippedBtn, completedBtn].forEach(btn => btn.classList.remove('active-tab'));
});

// Initialize with processing orders
filterOrders('processing');
