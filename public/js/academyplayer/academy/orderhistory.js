const processingBtn = document.getElementById('processingBtn');
const completedBtn = document.getElementById('completedBtn');
const cancelledBtn = document.getElementById('cancelledBtn');
const refundedBtn = document.getElementById('refundedBtn');
const searchBar = document.getElementById('searchBar');
const orderCards = document.querySelectorAll('.order-card');
const orderContainer = document.getElementById('orderContainer');

function filterOrders(status) {
    const searchQuery = searchBar.value.toLowerCase();
    let visibleCount = 0;

    // Remove any existing no orders message
    const existingMessage = document.getElementById('noOrdersMessage');
    if (existingMessage) {
        existingMessage.remove();
    }

    orderCards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        const cardSummaryText = card.querySelector('.order-summary').textContent.toLowerCase();

        if ((cardStatus === status || status === 'all') &&
            (cardSummaryText.includes(searchQuery) || searchQuery === '')) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // If no orders are visible, display a message
    if (visibleCount === 0) {
        const noOrdersMessage = document.createElement('p');
        noOrdersMessage.id = 'noOrdersMessage';
        noOrdersMessage.className = 'no-orders';
        noOrdersMessage.textContent = `No ${status} orders found.`;
        // Add inline styles
    noOrdersMessage.style.textAlign = 'center';
    noOrdersMessage.style.padding = '30px';
    noOrdersMessage.style.fontSize = '18px';
    noOrdersMessage.style.color = '#fff';
    noOrdersMessage.style.backgroundColor = '#000';
    noOrdersMessage.style.borderRadius = '8px';
    noOrdersMessage.style.margin = '20px auto';
    noOrdersMessage.style.width = '80%';
    noOrdersMessage.style.fontFamily = "'Poppins', sans-serif";
    noOrdersMessage.style.border = '1px solid #fff';
        orderContainer.appendChild(noOrdersMessage);
    }
}

orderCards.forEach(card => {
    card.addEventListener('click', () => {
        card.classList.toggle('expanded');
    });
});

processingBtn.addEventListener('click', () => {
    filterOrders('processing');
    processingBtn.classList.add('active-tab');
    [completedBtn, cancelledBtn, refundedBtn].forEach(btn => btn.classList.remove('active-tab'));
});

completedBtn.addEventListener('click', () => {
    filterOrders('completed');
    completedBtn.classList.add('active-tab');
    [processingBtn, cancelledBtn, refundedBtn].forEach(btn => btn.classList.remove('active-tab'));
});

cancelledBtn.addEventListener('click', () => {
    filterOrders('cancelled');
    cancelledBtn.classList.add('active-tab');
    [processingBtn, completedBtn, refundedBtn].forEach(btn => btn.classList.remove('active-tab'));
});

refundedBtn.addEventListener('click', () => {
    filterOrders('refunded');
    refundedBtn.classList.add('active-tab');
    [processingBtn, completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
});

searchBar.addEventListener('input', () => {
    const activeTab = document.querySelector('.active-tab').id.replace('Btn', '').toLowerCase();
    filterOrders(activeTab);
});

// Initialize with processing orders
filterOrders('processing');
