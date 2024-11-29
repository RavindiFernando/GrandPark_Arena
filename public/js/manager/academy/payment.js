document.addEventListener('DOMContentLoaded', function() {
    const paidTab = document.getElementById('paid-tab');
    const pendingTab = document.getElementById('pending-tab');
    const paidTable = document.getElementById('paid-table');
    const pendingTable = document.getElementById('pending-table');

    function switchTab(showPaid) {
        if (showPaid) {
            paidTable.style.display = 'table';
            pendingTable.style.display = 'none';
            paidTab.classList.add('active');
            pendingTab.classList.remove('active');
        } else {
            paidTable.style.display = 'none';
            pendingTable.style.display = 'table';
            pendingTab.classList.add('active');
            paidTab.classList.remove('active');
        }
    }

    paidTab.addEventListener('click', () => switchTab(true));
    pendingTab.addEventListener('click', () => switchTab(false));

    // Initialize with paid tab active
    switchTab(true);
});
