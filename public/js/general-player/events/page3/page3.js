function showContent(tabId) {
    // Remove the active class from all tabs
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.classList.remove('active');
    });

    // Hide all tab contents
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => {
        content.classList.remove('active-content');
    });

    // Add the active class to the clicked tab
    const activeTab = document.getElementById(tabId);
    activeTab.classList.add('active');

    // Show the corresponding tab content
    const activeContent = document.getElementById(`${tabId}-content`);
    activeContent.classList.add('active-content');
}

//only for testing purpose
document.addEventListener("DOMContentLoaded", function() {
    const cancelButton = document.querySelector(".button-data[data-text='Cancel']");
    cancelButton.addEventListener("click", function(event) {
      event.preventDefault();
      window.location.href = "../../../../../app/views/general-player/events/page2.php";
    });
  });













        // Global variable to store the selected row
        let currentSelectedRow = null;
    
        // Function to show or hide the popup for payment
        function showPopup(event) {
            currentSelectedRow = event.target.closest('.table-row');
    
            if (currentSelectedRow) {
                const date = currentSelectedRow.querySelector('.head1.date').textContent.trim();
                const time = currentSelectedRow.querySelector('.head1.time').textContent.trim();
                const type = currentSelectedRow.querySelector('.type').textContent.trim();
                const venue = currentSelectedRow.querySelector('.venue').textContent.trim();
                const status = currentSelectedRow.querySelector('.status').textContent.trim();
                const paymentStatus = currentSelectedRow.querySelector('.payment').textContent.trim();
                const payment = currentSelectedRow.querySelector('.pay').textContent.trim();
    
                // Update the popup content with these details
                
                document.querySelector('.month-year').textContent = date;
                document.querySelector('.type').textContent = type;
                document.querySelector('.location').textContent = venue;
                document.querySelector('.price').textContent = payment;
    
                const popup = document.getElementById('popup');
                popup.style.display = 'flex';
    
                // Do not redirect here
                // window.location.href = './page4.html';
            }
        }
    
        // Function to handle the payment process
        function dis(event) {
            if (currentSelectedRow) {
                const date = currentSelectedRow.querySelector('.head1.date').textContent.trim();
                const time = currentSelectedRow.querySelector('.head1.time').textContent.trim();
                const type = currentSelectedRow.querySelector('.type').textContent.trim();
                const venue = currentSelectedRow.querySelector('.venue').textContent.trim();
                const status = currentSelectedRow.querySelector('.status').textContent.trim();
                const paymentStatus = currentSelectedRow.querySelector('.payment').textContent.trim();
                const payment = currentSelectedRow.querySelector('.pay').textContent.trim();
    
                // Store these details in localStorage
                const sessionDetails = {
                    date: date,
                    time: time,
                    type: type,
                    venue: venue,
                    status: status,
                    paymentStatus: paymentStatus,
                    payment: payment
                };
                localStorage.setItem('sessionDetails', JSON.stringify(sessionDetails));
    
                // Redirect to page4.html
                window.location.href = './page4.php';
            } else {
                console.log('No selected row');
            }
        }
    
        function closePopup(event) {
            const popup = document.getElementById('popup');
            popup.style.display = 'none';
        }
    
        // Function to update the visibility of payment buttons based on session status and payment status
        function updatePaymentButtons() {
            const rows = document.querySelectorAll('.table-row');
            rows.forEach(row => {
                const statusCell = row.querySelector('.status'); // Select the status cell
                const paymentButton = row.querySelector('.button-primary1'); // Ensure this is the correct selector
                const paymentCell = row.querySelector('.payment');
                const button=row.querySelector('.cancel-button');
    
                if (statusCell && paymentButton && paymentCell) {
                    const status = statusCell.textContent.trim(); // Get the status text
                    const payment = paymentCell.textContent.trim();
    
                    if (status === 'Confirmed' && payment === 'Pending') {
                        paymentButton.style.display = 'inline-block'; // Show payment button
                    } else {
                        paymentButton.style.visibility = 'hidden';// Hide payment button
                    }

                    if (status === 'Confirmed') {
                        button.style.display = 'inline-block'; // Show payment button
                    } else {
                        button.style.cursor = 'not-allowed'; // Change cursor to "not allowed"
                        button.style.pointerEvents = 'none'; // Disable pointer events (clicks)
                        button.style.opacity = '0.5'; // Make the button look disabled
                    }
                }
            });
        }
    
        // Function to handle section switching (Upcoming/Completed)
        document.addEventListener('DOMContentLoaded', function () {
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
    
            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
    
                // Update payment buttons when switching sections
                updatePaymentButtons();
            });
    
            completedButton.addEventListener('click', () => {
                completedSection.style.display = 'block';
                upcomingSection.style.display = 'none';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
    
                // Update payment buttons when switching sections
                updatePaymentButtons();
            });
    
            // Attach event listener to the "Payment Process" button once
            const paymentProcessButton = document.querySelector('.paying');
            paymentProcessButton.addEventListener('click', dis);
    
            // Update payment button visibility based on status and payment
            updatePaymentButtons();
        });
    