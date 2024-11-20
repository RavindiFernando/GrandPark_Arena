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

                        //newly added
                        if (status === 'confirmed' && payment === 'pending') {
                            paymentButton.style.display = 'inline-block'; // Show payment button
                        }
                        else if(status=== 'declined') {
                            paymentButton.style.visibility = 'hidden';// Hide payment button
                            button.style.visibility = 'hidden';// Hide cancel button
                        }
                        else{
                            paymentButton.style.visibility = 'hidden';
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
    

        function showPopup1(event, eventId) {
            // Display the popup
            console.log("eventId is:", eventId);
            hideModal();
            const popup = document.getElementById("popupOverlay");
            popup.style.display = "flex"; 
        
            const row = event.target.closest('.table-row2'); 
        
            if (row) {
                const date = row.querySelector('.head1.date').textContent;
                const venue = row.querySelector('.venue').textContent;
                const price = row.querySelector('.pay').textContent;
                const type1 = row.querySelector('.type').textContent;
                const time1 = row.querySelector('.time').textContent;
                const status1 = row.querySelector('.status').textContent;
                const paymentStatus = row.querySelector('.payment').textContent.trim();
        
                const popupContainer = popup.querySelector('.popup-container');
                const locationElement = popupContainer.querySelector('.location');
                const priceElement = popupContainer.querySelector('.price');
                const typeElement = popupContainer.querySelector('.typing');
                const dateElement = popupContainer.querySelector('.dating');
                const timeElement = popupContainer.querySelector('.timing');
                const statusElement = popupContainer.querySelector('.staying');
        
                if (locationElement && priceElement && typeElement && dateElement && timeElement && statusElement) {
                    locationElement.textContent = venue;
                    priceElement.textContent = price;
                    typeElement.textContent = type1;
                    dateElement.textContent = date;
                    timeElement.textContent = time1;
                    statusElement.textContent = status1;
        
                    const sessionDetails = {
                        date: date,
                        time: time1,
                        type: type1,
                        venue: venue,
                        status: status1,
                        paymentStatus: paymentStatus, 
                    };
        
                    console.log("eventId is2:", eventId);
        
                    const request = document.getElementById("clicking2");
                    // Remove any existing event listeners to prevent duplicate handlers
                    request.replaceWith(request.cloneNode(true));
                    const newRequest = document.getElementById("clicking2");
        
                    newRequest.addEventListener("click", function(event) {
                        console.log("eventId is3:", eventId);
                        event.preventDefault();
                        showModal(eventId); // Pass the eventId to the showModal function
                    });
        
                    localStorage.setItem('sessionData', encodeURIComponent(JSON.stringify(sessionDetails)));
                } else {
                    console.error("Popup elements not found.");
                }
            } else {
                console.error("Row not found.");
            }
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
        }
        
        function hideModal() {
            const modal = document.querySelector('.cancelationModal');
            modal.style.display = 'none';
        }
        
        // To show the modal
        function showModal(eventId) {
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
        }
        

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
        
        
        


    // You can add an event listener to close the modal when clicking outside the container
 