document.addEventListener("DOMContentLoaded", function() { 
    const startDateInput = document.getElementById('start-date');
    const playerSearchInput = document.getElementById('player-search');
    const coachSearchInput = document.getElementById('coach-search');
    const clearFiltersButton = document.getElementById('clear-filters');
    
    // Get tab elements
    const upcomingSection = document.getElementById('upcoming-section');
    const completedSection = document.getElementById('completed-section');
    const cancelledSection = document.getElementById('cancelled-section');
    const upcomingButton = document.getElementById('upcoming-button');
    const completedButton = document.getElementById('completed-button');
    const cancelledButton = document.getElementById('cancelled-button');

    // Function to close all dropdowns and modals
    function closeAllDropdowns() {
        // Close all payment dropdowns
        document.querySelectorAll('.payment-details-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
        
        // Close all refund dropdowns
        document.querySelectorAll('.refund-details-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
        
        // Hide the overlay
        document.querySelector('.dropdown-overlay').classList.remove('active');
        
        // Close all modals
        document.getElementById('confirmation').style.display = 'none';
        document.getElementById('confirmation2').style.display = 'none';
        document.getElementById('confirmation3').style.display = 'none';
        /* if (document.getElementById('confirmation4')) {
            document.getElementById('confirmation4').style.display = 'none';
        } */
        document.getElementById('messageModal').style.display = 'none';
    }

    // Tab Switching Logic
    upcomingButton.addEventListener('click', () => {
        upcomingSection.style.display = 'block';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'none';
        upcomingButton.classList.add('active');
        completedButton.classList.remove('active');
        cancelledButton.classList.remove('active');
        closeAllDropdowns();
    });

    completedButton.addEventListener('click', () => {
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'block';
        cancelledSection.style.display = 'none';
        completedButton.classList.add('active');
        upcomingButton.classList.remove('active');
        cancelledButton.classList.remove('active');
        closeAllDropdowns();
    });

    cancelledButton.addEventListener('click', () => {
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'block';
        cancelledButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        closeAllDropdowns();
    });

    // Filtering Function
    function filterData() {
        const startDate = startDateInput.value;
        const playerSearch = playerSearchInput.value.toLowerCase().trim();
        const coachSearch = coachSearchInput ? coachSearchInput.value.toLowerCase().trim() : '';
        
        // Determine which section is currently visible
        let currentSection;
        if (upcomingSection.style.display !== 'none') {
            currentSection = upcomingSection;
        } else if (completedSection.style.display !== 'none') {
            currentSection = completedSection;
        } else {
            currentSection = cancelledSection;
        }

        const tableRows = currentSection.querySelectorAll('.table-row:not(.table-row .table-cell.head)');

        tableRows.forEach(row => {
            const dateCell = row.querySelector('.table-cell.date');
            const playerCell = row.querySelector('.table-cell.player');
            
            if (!dateCell && !playerCell) return;

            let dateMatch = true;
            if (dateCell && startDate) {
                const rowDate = dateCell.textContent.trim();
                dateMatch = rowDate === startDate;
            }
            
            let playerMatch = true;
            if (playerCell && playerSearch) {
                const rowPlayer = playerCell.textContent.trim().toLowerCase();
                playerMatch = rowPlayer.includes(playerSearch);
            }

            row.style.display = (dateMatch && playerMatch) ? '' : 'none';
        });
    }

    // Attach filter event listeners
    if (startDateInput) {
        startDateInput.addEventListener('change', filterData);
    }

    if (playerSearchInput) {
        playerSearchInput.addEventListener('input', filterData);
    }

    // Clear filters
    if (clearFiltersButton) {
        clearFiltersButton.addEventListener('click', () => {
            if (startDateInput) startDateInput.value = '';
            if (playerSearchInput) playerSearchInput.value = '';
            if (coachSearchInput) coachSearchInput.value = '';
            
            // Show all rows in the currently visible section
            let currentSection;
            if (upcomingSection.style.display !== 'none') {
                currentSection = upcomingSection;
            } else if (completedSection.style.display !== 'none') {
                currentSection = completedSection;
            } else {
                currentSection = cancelledSection;
            }
            
            const tableRows = currentSection.querySelectorAll('.table-row:not(:first-child)');
            tableRows.forEach(row => {
                row.style.display = '';
            });
        });
    }

    // Create overlay for dropdowns
    const overlay = document.createElement('div');
    overlay.className = 'dropdown-overlay';
    document.body.appendChild(overlay);
    
    // Add click event listeners to payment toggle buttons
    const paymentToggleButtons = document.querySelectorAll('.payment-details-toggle');
    if (paymentToggleButtons.length > 0) {
        paymentToggleButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event from bubbling up
                
                // Only process if the button is in the visible section
                if (this.closest('#upcoming-section') && upcomingSection.style.display === 'none') return;
                if (this.closest('#completed-section') && completedSection.style.display === 'none') return;
                if (this.closest('#cancelled-section') && cancelledSection.style.display === 'none') return;
                
                // Close all other dropdowns first
                document.querySelectorAll('.payment-details-dropdown.active').forEach(dropdown => {
                    if (dropdown !== this.nextElementSibling) {
                        dropdown.classList.remove('active');
                    }
                });
                
                // Toggle this dropdown
                const dropdown = this.nextElementSibling;
                dropdown.classList.toggle('active');
                
                // Show/hide overlay
                if (dropdown.classList.contains('active')) {
                    overlay.classList.add('active');
                } else {
                    overlay.classList.remove('active');
                }
            });
        });
    }
    
    // Close dropdown when clicking on the overlay
    overlay.addEventListener('click', () => {
        document.querySelectorAll('.payment-details-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
        document.querySelectorAll('.refund-details-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
        overlay.classList.remove('active');
    });
    
    // Add click event listeners to refund toggle buttons
    const refundToggleButtons = document.querySelectorAll('.refund-details-toggle');
    if (refundToggleButtons.length > 0) {
        refundToggleButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event from bubbling up
                
                // Only process if the button is in the visible section
                if (this.closest('#upcoming-section') && upcomingSection.style.display === 'none') return;
                if (this.closest('#completed-section') && completedSection.style.display === 'none') return;
                if (this.closest('#cancelled-section') && cancelledSection.style.display === 'none') return;
                
                // Close all other dropdowns first
                document.querySelectorAll('.refund-details-dropdown.active').forEach(dropdown => {
                    if (dropdown !== this.nextElementSibling) {
                        dropdown.classList.remove('active');
                    }
                });
                
                // Toggle this dropdown
                const dropdown = this.nextElementSibling;
                dropdown.classList.toggle('active');
                
                // Show/hide overlay
                if (dropdown.classList.contains('active')) {
                    overlay.classList.add('active');
                } else {
                    overlay.classList.remove('active');
                }
            });
        });
    }
    
    // Function to mark a session as fully paid
    const paymentButtons = document.querySelectorAll(".mark-paid-button");
    paymentButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            
            // Only show modal if we're in the upcoming tab
            if (upcomingSection.style.display === 'none') return;
            
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            document.getElementById('confirmation3').style.display = 'flex';
            document.getElementById('confirmYes3').setAttribute("data-id", sessionId);
        });
    });

    /* const refundButtons = document.querySelectorAll(".mark-collected-button");
    refundButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            
            // Only show modal if we're in the cancelled tab
            if (cancelledSection.style.display === 'none') return;
            
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            
            if (document.getElementById('confirmation4')) {
                document.getElementById('confirmation4').style.display = 'flex';
                document.getElementById('confirmYes4').setAttribute("data-id", sessionId);
            }
        });
    }); */

    // Payment confirmation
    if (document.getElementById('confirmYes3')) {
        document.getElementById('confirmYes3').addEventListener('click', function() {
            const sessionId = this.getAttribute("data-id");
            
            fetch(`/GPA-FrontEnd/managerSessions/markAsPaid/${sessionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: 'Fully Paid' })
                
            })
            .then(response => {
                console.log("Request URL:", `/GPA-FrontEnd/managerSessions/markAsPaid/${sessionId}`);
                console.log("Response status:", response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json(); // Directly parse as JSON
            })
            .then(data => {
                console.log("Parsed Response Data:", data);
                if (data.success) {
                    showModal("Session payment status updated to 'Fully Paid' successfully!");
                } else {
                    showModal("Failed to update session payments. Please try again.");
                }
                // Close the modal
                document.getElementById('confirmation3').style.display = 'none';
                
            })
            .catch(error => {
                console.error("Error:", error);
                alert("An error occurred. Please try again.");
                document.getElementById('confirmation3').style.display = 'none';
            });
        });
    }

    if (document.getElementById('confirmNo3')) {
        document.getElementById('confirmNo3').addEventListener('click', function() {
            // Close the modal without any action
            console.log("Confirm No Button Clicked.");
            document.getElementById('confirmation3').style.display = 'none';
        });
    }

    // Handle complete button click
    const completeButtons = document.querySelectorAll(".complete-button");
    completeButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            console.log("Complete button clicked");
            event.preventDefault();
            
            // Only show modal if we're in the upcoming tab
            if (upcomingSection.style.display === 'none') return;
            
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            document.getElementById('confirmation').style.display = 'flex';
            document.getElementById('confirmYes').setAttribute("data-id", sessionId);
        });
    });

    if (document.getElementById('confirmYes')) {
        document.getElementById('confirmYes').addEventListener('click', function() {
            const sessionId = this.getAttribute("data-id");
            
            fetch(`/GPA-FrontEnd/managerSessions/complete/${sessionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: 'Completed' })
                
            })
            .then(response => {
                console.log("Request URL:", `/GPA-FrontEnd/managerSessions/complete/${sessionId}`);
                console.log("Response status:", response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log("Parsed Response Data:", data);
                if (data.success) {
                    const sessionRow = document.querySelector(`[data-session-id="${sessionId}"]`).closest('.table-row');
                    if (sessionRow) {
                        sessionRow.remove();
                    }                
                    showModal("Session status updated to 'Completed' successfully!");
                } else {
                    showModal("Failed to update session status to 'Completed'. Please try again.");
                }
                // Close the modal
                document.getElementById('confirmation').style.display = 'none';
            })
            .catch(error => {
                console.error("Error:", error);
                alert("An error occurred. Please try again.");
                document.getElementById('confirmation').style.display = 'none';
            });
        });
    }

    if (document.getElementById('confirmNo')) {
        document.getElementById('confirmNo').addEventListener('click', function() {
            // Close the modal without any action
            console.log("Confirm No Button Clicked.");
            document.getElementById('confirmation').style.display = 'none';
        });
    }

    // Handle cancel button click
    const declineButtons = document.querySelectorAll(".cancel-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            
            // Only show modal if we're in the upcoming tab
            if (upcomingSection.style.display === 'none') return;
            
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            document.getElementById('confirmation2').style.display = 'flex';
            document.getElementById('confirmYes2').setAttribute("data-id", sessionId);
        });
    });

    if (document.getElementById('confirmYes2')) {
        document.getElementById('confirmYes2').addEventListener('click', function() {
            const sessionId = this.getAttribute("data-id");

            const cancellationReason = document.getElementById('cancellationReason').value.trim(); 
            if (cancellationReason === '') {
                alert('Please provide a cancellation reason.');
                return;
            } 
            
            fetch(`/GPA-FrontEnd/managerSessions/cancel/${sessionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    status: 'Cancelled',
                    reason: cancellationReason
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json(); 
            })
            .then(data => {
                console.log("Decline Response Data:", data);
                if (data.success) {
                    const sessionRow = document.querySelector(`[data-session-id="${sessionId}"]`).closest('.table-row');
                    if (sessionRow) {
                        sessionRow.remove();
                    }                 
                    showModal("Session cancelled successfully!");
                    console.log('Session canceled with reason:', cancellationReason);
                } else {
                    showModal("Failed to cancel session. Please try again.");
                }
                document.getElementById('confirmation2').style.display = 'none';
                // Clear the reason field
                document.getElementById('cancellationReason').value = '';
            })
            .catch(error => {
                console.error("Error:", error);
                alert("An error occurred. Please try again.");
                document.getElementById('confirmation2').style.display = 'none';
            });
        });
    }

    if (document.getElementById('confirmNo2')) {
        document.getElementById('confirmNo2').addEventListener('click', function() {
            document.getElementById('confirmation2').style.display = 'none';
            // Clear the reason field
            document.getElementById('cancellationReason').value = '';
        });
    }

    function showModal(message) {
        const modal = document.getElementById('messageModal');
        const modalMessage = document.getElementById('modalMessage');
        modalMessage.textContent = message;
        modal.style.display = 'flex';

        // Remove any existing event listeners to prevent multiple bindings
        const modalOkButton = document.getElementById('modalOkButton');
        const newModalOkButton = modalOkButton.cloneNode(true);
        modalOkButton.parentNode.replaceChild(newModalOkButton, modalOkButton);

        document.getElementById('modalOkButton').addEventListener('click', () => {
            modal.style.display = 'none';
            location.reload();
        });
    }

    
});

