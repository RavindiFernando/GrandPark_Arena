
    const processingBtn = document.getElementById('processingBtn');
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

    orderCards.forEach(card => {
        card.addEventListener('click', () => {
            card.classList.toggle('expanded');
        });
    });

    processingBtn.addEventListener('click', () => {
        filterOrders('processing');
        processingBtn.classList.add('active-tab');
        [completedBtn, cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
    });

    
    completedBtn.addEventListener('click', () => {
        filterOrders('completed');
        completedBtn.classList.add('active-tab');
        [processingBtn,  cancelledBtn].forEach(btn => btn.classList.remove('active-tab'));
    });

    cancelledBtn.addEventListener('click', () => {
        filterOrders('cancelled');
        cancelledBtn.classList.add('active-tab');
        [processingBtn, completedBtn].forEach(btn => btn.classList.remove('active-tab'));
    });

    searchBar.addEventListener('input', () => {
        const activeTab = document.querySelector('.active-tab').id.replace('Btn', '').toLowerCase();
        filterOrders(activeTab);
    });

    filterOrders('processing');
