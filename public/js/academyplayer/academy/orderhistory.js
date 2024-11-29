document.addEventListener('DOMContentLoaded', () => {
    const toBeReceivedBtn = document.getElementById('toBeReceivedBtn');
    const receivedBtn = document.getElementById('receivedBtn');
    const searchBar = document.getElementById('searchBar');
    const orderCards = document.querySelectorAll('.order-card');

    function filterOrders(status) {
        const searchQuery = searchBar.value.toLowerCase();

        orderCards.forEach(card => {
            const itemName = card.querySelector('.order-details p:nth-child(2)').textContent.toLowerCase();
            const cardStatus = card.getAttribute('data-status');

            if ((cardStatus === status || status === 'all') && 
                (itemName.includes(searchQuery) || searchQuery === '')) {
                card.style.display = 'flex';
                card.style.animation = 'fadeIn 0.5s ease';
            } else {
                card.style.display = 'none';
            }
        });
    }

    toBeReceivedBtn.addEventListener('click', () => {
        filterOrders('to-be-received');
        toBeReceivedBtn.classList.add('active-tab');
        receivedBtn.classList.remove('active-tab');
    });

    receivedBtn.addEventListener('click', () => {
        filterOrders('received');
        receivedBtn.classList.add('active-tab');
        toBeReceivedBtn.classList.remove('active-tab');
    });

    searchBar.addEventListener('input', () => {
        const activeTab = toBeReceivedBtn.classList.contains('active-tab') ? 'to-be-received' : 'received';
        filterOrders(activeTab);
    });

    filterOrders('to-be-received');
});
