document.addEventListener('DOMContentLoaded', function() {
    const paidTab = document.getElementById('paid-tab');
    const pendingTab = document.getElementById('pending-tab');
    const paidTable = document.getElementById('paid-table');
    const pendingTable = document.getElementById('pending-table');
    const monthSelect = document.getElementById('month-select');

    // Get current month and trigger filter on page load
    const currentMonth = monthSelect.value;
    fetch('/GPA-FrontEnd/Academypayment/filterPayments', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'month=' + currentMonth
    })
    .then(response => response.json())
    .then(data => {
        updateTables(data);
    });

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

    monthSelect.addEventListener('change', function() {
        fetch('/GPA-FrontEnd/Academypayment/filterPayments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'month=' + this.value
        })
        .then(response => response.json())
        .then(data => {
            updateTables(data);
        });
    });

    function updateTables(data) {
        updatePaidTable(data.paid);
        updatePendingTable(data.pending);
    }

    function updatePaidTable(payments) {
        const tbody = paidTable.querySelector('tbody');
        tbody.innerHTML = payments.map(payment => `
            <tr>
                <td>${payment.player_id}</td>
                <td>${payment.firstName} ${payment.lastName}</td>
                <td>${new Date(payment.payment_date).toLocaleDateString()}</td>
                <td>Rs. ${parseFloat(payment.amount).toFixed(2)}</td>
                <td>${payment.payment_method}</td>
                <td>${payment.transaction_id}</td>
            </tr>
        `).join('');
    }

    function updatePendingTable(payments) {
        const tbody = pendingTable.querySelector('tbody');
        tbody.innerHTML = payments.map(payment => `
            <tr>
                <td>${payment.player_id}</td>
                <td>${payment.firstName} ${payment.lastName}</td>
                <td>${new Date(payment.payment_date).toLocaleDateString()}</td>
                <td>Rs. ${parseFloat(payment.amount).toFixed(2)}</td>
                <td>${payment.payment_status}</td>
            </tr>
        `).join('');
    }

    paidTab.addEventListener('click', () => switchTab(true));
    pendingTab.addEventListener('click', () => switchTab(false));

    // Initialize with paid tab active
    switchTab(true);
});
