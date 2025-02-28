document.addEventListener('DOMContentLoaded', function() {
    const paidTab = document.getElementById('paid-tab');
    const pendingTab = document.getElementById('pending-tab');
    const paidTable = document.getElementById('paid-table');
    const pendingTable = document.getElementById('pending-table');
    const monthSelect = document.getElementById('month-select');

    paidTab.addEventListener('click', function() {
        paidTab.classList.add('active');
        pendingTab.classList.remove('active');
        paidTable.style.display = 'table';
        pendingTable.style.display = 'none';
    });

    pendingTab.addEventListener('click', function() {
        pendingTab.classList.add('active');
        paidTab.classList.remove('active');
        pendingTable.style.display = 'table';
        paidTable.style.display = 'none';
    });

    monthSelect.addEventListener('change', function() {
        const selectedMonth = this.value;
        
        fetch('/GPA-FrontEnd/academypayment/filterPayments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ month: selectedMonth })
        })
        .then(response => response.json())
        .then(data => updateTables(data))
        .catch(error => console.error('Error:', error));
    });

    function updateTables(data) {
        updatePaidTable(data.paidPayments);
        updatePendingTable(data.pendingPayments);
    }

    function updatePaidTable(payments) {
        const tbody = paidTable.querySelector('tbody');
        tbody.innerHTML = payments.length ? 
            payments.map(payment => `
                <tr>
                    <td>${payment.player_id}</td>
                    <td>${payment.firstName} ${payment.lastName}</td>
                    <td>${formatDate(payment.payment_date)}</td>
                    <td>Rs. ${formatAmount(payment.amount)}</td>
                    <td>${payment.payment_method}</td>
                    <td>${payment.transaction_id}</td>
                </tr>
            `).join('') :
            '<tr><td colspan="6">No paid payments found for this month</td></tr>';
    }

    function updatePendingTable(payments) {
        const tbody = pendingTable.querySelector('tbody');
        tbody.innerHTML = payments.length ?
            payments.map(payment => `
                <tr>
                    <td>${payment.player_id}</td>
                    <td>${payment.firstName} ${payment.lastName}</td>
                    <td>${formatDate(payment.payment_date)}</td>
                    <td>Rs. ${formatAmount(payment.amount)}</td>
                    <td>${payment.payment_status}</td>
                </tr>
            `).join('') :
            '<tr><td colspan="5">No pending payments found for this month</td></tr>';
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-GB');
    }

    function formatAmount(amount) {
        return Number(amount).toFixed(2);
    }
});
