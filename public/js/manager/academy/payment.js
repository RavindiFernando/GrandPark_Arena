document.addEventListener('DOMContentLoaded', function() {
    const paidTab = document.getElementById('paid-tab');
    const pendingTab = document.getElementById('pending-tab');
    const paidTable = document.getElementById('paid-table');
    const pendingTable = document.getElementById('pending-table');
    const monthSelect = document.getElementById('month-select');
    const yearSelect = document.getElementById('year-select');
    
    // Modal elements
    const modal = document.getElementById('payment-modal');
    const closeBtn = document.querySelector('.close');
    const cancelBtn = document.querySelector('.cancel-btn');
    const paymentForm = document.getElementById('physical-payment-form');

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

    // Modal handling
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('mark-paid-btn')) {
            const playerId = e.target.getAttribute('data-player-id');
            const month = e.target.getAttribute('data-month');
            const year = e.target.getAttribute('data-year');
            const amount = e.target.getAttribute('data-amount');
            
            // Set form values
            document.getElementById('player-id').value = playerId;
            document.getElementById('payment-month').value = month;
            document.getElementById('payment-year').value = year;
            document.getElementById('payment-amount').value = amount;
            
            // Generate a unique transaction ID
            document.getElementById('transaction-id').value = 'MANUAL-' + Date.now().toString().slice(-6);
            
            // Show modal
            modal.style.display = 'block';
        }
    });
    
    // Close modal when clicking X or Cancel
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
    
    cancelBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Handle form submission
    paymentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(paymentForm);
        const formDataObj = {};
        
        formData.forEach((value, key) => {
            formDataObj[key] = value;
        });
        
        // Convert to URL encoded string
        const urlEncodedData = new URLSearchParams(formDataObj).toString();
        
        fetch('/GPA-FrontEnd/Academypayment/recordPhysicalPayment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: urlEncodedData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Payment recorded successfully!');
                modal.style.display = 'none';
                // Refresh the payment tables
                fetchPayments();
            } else {
                alert('Error: ' + (data.message || 'Failed to record payment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing the payment');
        });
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
                        <td>Rs. ${parseFloat(payment.amount).toFixed(2)}</td>
                        <td>${payment.payment_status}</td>
                        <td>
                            <button class="mark-paid-btn" 
                                    data-player-id="${payment.playerId}"
                                    data-month="${payment.payment_month}"
                                    data-year="${payment.payment_year}"
                                    data-amount="${payment.amount}">
                                Mark as Paid
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="6">No pending payments found for this month</td></tr>';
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
