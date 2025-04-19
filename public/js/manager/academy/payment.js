document.addEventListener('DOMContentLoaded', function() {
    const paidTab = document.getElementById('paid-tab');
    const pendingTab = document.getElementById('pending-tab');
    const paidTable = document.getElementById('paid-table');
    const pendingTable = document.getElementById('pending-table');
    const monthSelect = document.getElementById('month-select');
    const yearSelect = document.getElementById('year-select');

    // Tab switching
    paidTab.addEventListener('click', () => {
        paidTab.classList.add('active');
        pendingTab.classList.remove('active');
        paidTable.style.display = 'table';
        pendingTable.style.display = 'none';
    });

    pendingTab.addEventListener('click', () => {
        pendingTab.classList.add('active');
        paidTab.classList.remove('active');
        pendingTable.style.display = 'table';
        paidTable.style.display = 'none';
    });

    function updateAvailableMonths() {
        const selectedYear = parseInt(yearSelect.value);
        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth();

        Array.from(monthSelect.options).forEach((option, index) => {
            option.disabled = false;
            if (selectedYear === currentYear && index > currentMonth) {
                option.disabled = true;
            }
        });

        if (monthSelect.selectedIndex > currentMonth && selectedYear === currentYear) {
            monthSelect.selectedIndex = currentMonth;
        }

        fetchPayments();
    }

    function fetchPayments() {
        const year = yearSelect.value;
        const month = monthSelect.value;
        
        fetch('/GPA-FrontEnd/Academypayment/getPaymentsByMonth', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `month=${month}&year=${year}`
        })
        .then(response => response.json())
        .then(data => updateTables(data))
        .catch(error => console.error('Error fetching payments:', error));
    }
    
    function updatePaidTable(paidPayments) {
        const paidTableBody = document.querySelector('#paid-table tbody');
        let html = '';

        if (paidPayments && paidPayments.length > 0) {
            paidPayments.forEach(payment => {
                html += `
                    <tr>
                        <td>${payment.playerId}</td>
                        <td>${payment.firstName} ${payment.lastName}</td>
                        <td>${new Date(payment.payment_date).toLocaleDateString()}</td>
                        <td>Rs. ${parseFloat(payment.amount).toFixed(2)}</td>
                        <td>${payment.payment_method}</td>
                        <td>${payment.transaction_id}</td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="6">No paid payments found for this month</td></tr>';
        }
        paidTableBody.innerHTML = html;
    }

    function updatePendingTable(pendingPayments) {
        const pendingTableBody = document.querySelector('#pending-table tbody');
        let html = '';

        if (pendingPayments && pendingPayments.length > 0) {
            pendingPayments.forEach(payment => {
                html += `
                    <tr>
                        <td>${payment.playerId}</td>
                        <td>${payment.firstName} ${payment.lastName}</td>
                        <td>${new Date(payment.payment_date).toLocaleDateString()}</td>
                        <td>Rs. ${parseFloat(payment.amount).toFixed(2)}</td>
                        <td>${payment.payment_status}</td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="5">No pending payments found for this month</td></tr>';
        }
        pendingTableBody.innerHTML = html;
    }

    function updateTables(data) {
        updatePaidTable(data.paidPayments);
        updatePendingTable(data.pendingPayments);
    }

    yearSelect.addEventListener('change', updateAvailableMonths);
    monthSelect.addEventListener('change', fetchPayments);

    // Initial load
    updateAvailableMonths();
});
