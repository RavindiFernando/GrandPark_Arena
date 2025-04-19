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
/*
document.addEventListener("DOMContentLoaded", function() {
    const cancelButton = document.querySelector(".button-data[data-text='Cancel']");
    cancelButton.addEventListener("click", function(event) {
      event.preventDefault();
      window.location.href = "../../../../../app/views/general-player/events/page2.php";
    });
  });
*/

  
        // Global variable to store the selected row
        let currentSelectedRow = null;
    
        // Function to show or hide the popup for payment
        function showPopup(event) {
            currentSelectedRow = event.target.closest('.table-row2');
    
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
                const paymentButton = currentSelectedRow.querySelector('.button-primary1');
                const eventId = paymentButton.id;
        
    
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
                        // Redirect to payment processing
                        window.location.href = `/GPA-FrontEnd/EventController/event_payment?eventId=${eventId}`;

   
                    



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
            const rows = document.querySelectorAll('.table-row2');
            rows.forEach(row => {
                const statusCell = row.querySelector('.status'); // Select the status cell
                const paymentButton = row.querySelector('.button-primary1'); // Ensure this is the correct selector
                const paymentCell = row.querySelector('.payment');
                const button=row.querySelector('.cancel-button');
    
                if (statusCell && paymentButton && paymentCell) {
                    const status = statusCell.textContent.trim(); // Get the status text
                    const payment = paymentCell.textContent.trim();
    /*
                    if (status === 'confirmed' && payment === 'pending') {
                        paymentButton.style.display = 'inline-block'; // Show payment button
                    } else {
                        paymentButton.style.visibility = 'hidden';// Hide payment button
                    }

                    if (status === 'confirmed') {
                        button.style.display = 'inline-block'; // Show payment button
                    } else {
                        //button.style.cursor = 'not-allowed'; // Change cursor to "not allowed"
                        //button.style.pointerEvents = 'none'; // Disable pointer events (clicks)
                        //button.style.opacity = '0.5'; // Make the button look disabled
                    }*/

                        //newly added  //latest update status === 'Confirmed' && payment === 'Pending'
                        if ( payment === 'Pending') {
                            paymentButton.style.display = 'inline-block'; // Show payment button
                        }
                        //comment this line of the latest update
                        /*else if(status=== 'declined') {
                            paymentButton.style.visibility = 'hidden';// Hide payment button
                            button.style.display='inline-block';
                        }*/
                        else{
                            paymentButton.style.visibility = 'hidden';
                        }
                }
            });
        }
    
        // Function to handle section switching (Upcoming/Completed)
       // Function to handle section switching (Upcoming/Completed/Cancelled)
document.addEventListener('DOMContentLoaded', function () {
    const upcomingButton = document.getElementById('upcoming-button');
    const completedButton = document.getElementById('completed-button');
    const completButton = document.getElementById('complet-button');
    const cancelledButton = document.getElementById('cancelled-button'); // Add this line
    const upcomingSection = document.getElementById('upcoming-section');
    const completedSection = document.getElementById('completed-section');
    const completedSection2 = document.getElementById('completed-section2');
    const cancelledSection = document.getElementById('cancelled-section'); // Add this line

    upcomingButton.addEventListener('click', () => {
        upcomingSection.style.display = 'block';
        completedSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledSection.style.display = 'none'; // Add this line
        upcomingButton.classList.add('active');
        completedButton.classList.remove('active');
        completButton.classList.remove('active');
        cancelledButton.classList.remove('active'); // Add this line
    });

    completedButton.addEventListener('click', () => {
        completedSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledSection.style.display = 'none'; // Add this line
        completedButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completButton.classList.remove('active');
        cancelledButton.classList.remove('active'); // Add this line
    });

    completButton.addEventListener('click', () => {
        completedSection2.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'none'; // Add this line
        completButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        cancelledButton.classList.remove('active'); // Add this line
    });

    // Add new event listener for cancelled button
    cancelledButton.addEventListener('click', () => {
        cancelledSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        completButton.classList.remove('active');
    });

    // Attach event listener to the "Payment Process" button once
    const paymentProcessButton = document.querySelector('.paying');
    paymentProcessButton.addEventListener('click', dis);

    // Update payment button visibility based on status and payment
    updatePaymentButtons();
});

    
        function showPopup1(event, eventId, status, payStatus) {
            console.log("eventId is:", eventId);
            const popup = document.getElementById("popupOverlay");
            popup.style.display = "flex";
        
            const row = event.target.closest('.table-row2');
                // Get the cancellation reason div
    const cancellationReasonDiv = document.querySelector('.cancellation-reason');
    
    // Show or hide the cancellation reason field based on status and pay_status
    if (status === 'confirmed' && payStatus === 'paid') {
        cancellationReasonDiv.style.display = 'block';
    } else {
        cancellationReasonDiv.style.display = 'none';
    }
        
            if (row) {
                const date = row.querySelector('.head1.date').textContent;
                const venue = row.querySelector('.venue').textContent;
                const price = row.querySelector('.pay').textContent;
                const type1 = row.querySelector('.type').textContent;
                const time1 = row.querySelector('.time').textContent;
                const status1 = row.querySelector('.status').textContent;
                const paymentStatus = row.querySelector('.payment').textContent.trim();
        
                const popupContainer = popup.querySelector('.popup-container');
                popupContainer.querySelector('.location').textContent = venue;
                popupContainer.querySelector('.price').textContent = price;
                popupContainer.querySelector('.typing').textContent = type1;
                popupContainer.querySelector('.dating').textContent = date;
                popupContainer.querySelector('.timing').textContent = time1;
                popupContainer.querySelector('.staying').textContent = status1;
        
                const cancelButton = document.getElementById("clicking2");
                cancelButton.replaceWith(cancelButton.cloneNode(true));
                const newCancelButton = document.getElementById("clicking2");
        
                newCancelButton.addEventListener("click", function() {
                    if (paymentStatus === 'Paid' && status1 != 'Refunded') {
                        updateToRefunded(eventId);
                    } else {
                        deleteBookingFromDatabase(eventId);
                    }
                    popup.style.display = "none";
                });
            } else {
                console.error("Row not found.");
            }
        }
        
        // Update the updateToRefunded function to include the cancellation reason
function updateToRefunded(eventId) {
    // Get the cancellation reason from the textarea
    const cancelReason = document.getElementById('cancelReason').value.trim();
    
    fetch('http://localhost/GPA-FrontEnd/EventController/updateToRefunded', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            eventId: eventId,
            cancelReason: cancelReason // Add the cancellation reason to the request
        })
    })
    .then(response => {
        return response.text().then(text => {
            try {
                // If we have multiple JSON objects, just take the first one
                if (text.includes('}{')) {
                    text = text.substring(0, text.indexOf('}')+1);
                }
                return JSON.parse(text);
            } catch (e) {
                // If we can't parse the JSON, but we know it contains "success":true
                if (text.includes('"success":true')) {
                    return { success: true };
                }
                throw e;
            }
        });
    })
    .then(data => {
        if (data.success) {
            // Set success message in session and reload
            fetch('http://localhost/GPA-FrontEnd/EventController/setDeleteMessage', {
                method: 'POST'
            })
            .then(() => {
                // Just reload the page - no immediate alert
                window.location.reload();
                localStorage.setItem('activeTab', 'upcoming');
            })
            .catch(error => {
                console.error("Error setting delete message:", error);
                window.location.reload();
            });
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}

        
        
        
        //localStorage.setItem('activeTab', 'upcoming');

        
        

        // Function to send AJAX request to the server to delete booking
        function deleteBookingFromDatabase(eventId) {
            fetch('http://localhost/GPA-FrontEnd/EventController/deleteEvent2', {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ eventId: eventId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Set success message in session via another fetch call
                    fetch('http://localhost/GPA-FrontEnd/EventController/setDeleteMessage', {
                        method: 'POST'
                    }).then(() => {
                        window.location.reload(); // Reload to show the message
                    });
                }
            })
            .catch(error => console.error("Error:", error));
        }
        
        
        
        
        // Event listener to open popup
        document.getElementById('openPopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'flex';
        });
        
        // Event listener to close popup
        document.getElementById('closePopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'none';
        });

        document.getElementById('closePopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'none';
        });
        // cncel request of second popup
        /*
        document.addEventListener("DOMContentLoaded", function() {
            const request = document.getElementById("clicking");
            
            request.addEventListener("click", function(event) {
                
                event.preventDefault();
                window.location.href = "../../../../../app/views/general-player/events/page5.php"; // Use the relative path to the home.html page
                
            });
        });*/
        /*
        function filterByDate() {
            // Get the selected date from the date input (in YYYY-MM-DD format)
            const selectedDate = document.getElementById('category').value;
        
            // Get all rows in the table (excluding the header row)
            const rows = document.querySelectorAll('.table-row2');
        
            rows.forEach(row => {
                // Extract the date from the table row (format like "26 Jul 2024")
                const rowDateText = row.querySelector('.date').textContent.trim();
                
                // Manually parse the row date (e.g., "26 Jul 2024")
                const [day, month, year] = rowDateText.split(' ');
                
                // Convert month abbreviation to a numerical month (e.g., "Jul" to "07")
                const months = {
                    'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04',
                    'May': '05', 'Jun': '06', 'Jul': '07', 'Aug': '08',
                    'Sep': '09', 'Oct': '10', 'Nov': '11', 'Dec': '12'
                };
                const monthNumber = months[month];
        
                // Format the row date as YYYY-MM-DD
                const formattedRowDate = `${year}-${monthNumber}-${day.padStart(2, '0')}`;
                
                // Compare the selected date with the row date
                if (selectedDate === formattedRowDate) {
                    // If the dates match, show the row
                    row.style.display = 'flex'; // or 'table-row' if using a table element
                } else {
                    // If the dates do not match, hide the row
                    row.style.display = 'none';
                }
            });
        }*/
        
        function hideModal() {
            const modal = document.querySelector('.cancelationModal');
            modal.style.display = 'none';
        }
        
        // To show the modal
        /*function showModal(eventId) {
            const modal = document.querySelector('.cancelationModal');
            modal.style.display = 'flex'; // Show the modal
        
            console.log("Event ID passed to showModal:", eventId);
        
            const cancelButton = modal.querySelector('.confirmCancelButton');
            if (cancelButton) {
                cancelButton.id = eventId; // Set the button's id to the eventId
        
                // Remove any existing event listeners to prevent duplication
                const newCancelButton = cancelButton.cloneNode(true);
                cancelButton.replaceWith(newCancelButton);
        
                newCancelButton.addEventListener('click', function () {
                    // Send request to delete the event
                    deleteEvent(eventId);
                });
        
                console.log("Cancel button ID set to:", cancelButton.id);
            } else {
                console.error("Cancel button not found in the modal.");
            }
        }*/
        
/*
        function deleteEvent(eventId) {
            console.log("Deleting event with ID:", eventId);
        
            fetch('http://localhost/GPA-FrontEnd/EventController/deleteEvent2', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ eventId: eventId }),
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        alert("Event deleted successfully.");
                        location.reload(); // Refresh the page or update the UI dynamically
                    } else {
                        alert("Failed to delete event: " + data.message);
                    }
                })
                .catch((error) => {
                    console.error("Error deleting event:", error);
                    alert("An error occurred. Please try again.");
                });
        }
        
   */     
        
        function showSuccessMessage(message) {
            const alert = document.querySelector('.alert-success');
            const messageSpan = document.getElementById('success-message');
            messageSpan.textContent = message;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                    alert.style.opacity = '1';
                }, 500);
            }, 3000);
        }

    // You can add an event listener to close the modal when clicking outside the container
 