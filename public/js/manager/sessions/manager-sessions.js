document.addEventListener("DOMContentLoaded", function () {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const playerSearchInput = document.getElementById('player-search');
    const coachSearchInput = document.getElementById('coach-search');
    const clearFiltersButton = document.getElementById('clear-filters');
    const typeFilter = document.getElementById('session-type-filter');

    // Tab elements
    const tabs = {
        upcoming: {
            section: document.getElementById('upcoming-section'),
            button: document.getElementById('upcoming-button')
        },
        completed: {
            section: document.getElementById('completed-section'),
            button: document.getElementById('completed-button')
        },
        cancelled: {
            section: document.getElementById('cancelled-section'),
            button: document.getElementById('cancelled-button')
        }
    };

    function closeAllDropdowns() {
        document.querySelectorAll('.payment-details-dropdown.active, .refund-details-dropdown.active, .session-details-dropdown.active')
            .forEach(dropdown => dropdown.classList.remove('active'));
        document.querySelector('.dropdown-overlay')?.classList.remove('active');
    }

    function closeAllModals() {
        ['confirmation', 'confirmation2', 'confirmation3','confirmation4', 'messageModal', 'processingModal'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal) modal.style.display = 'none';
        });
    }

    function switchTab(activeTab) {
        Object.values(tabs).forEach(tab => {
            tab.section.style.display = (tab === activeTab) ? 'block' : 'none';
            tab.button.classList.toggle('active', tab === activeTab);
        });
        closeAllDropdowns();
        closeAllModals();
        updateFilterVisibility(activeTab);
        filterData();
    }
    function updateFilterVisibility(activeTab) {
        const filterDateLabels = document.querySelectorAll('.filter-date label');
        const filterCoach = document.querySelector('.filter-coach');
        
        if (activeTab === tabs.cancelled) {
            // For cancelled tab, change date filter labels and hide coach search
            if (filterDateLabels[0]) filterDateLabels[0].textContent = "Cancelled From:";
            if (filterDateLabels[1]) filterDateLabels[1].textContent = "Cancelled To:";
            if (filterCoach) filterCoach.style.display = 'none';
        } else {
            // For other tabs, reset to default labels and show coach search
            if (filterDateLabels[0]) filterDateLabels[0].textContent = "Start Date:";
            if (filterDateLabels[1]) filterDateLabels[1].textContent = "End Date:";
            if (filterCoach) filterCoach.style.display = 'block';
        }
    }
    Object.entries(tabs).forEach(([key, tab]) => {
        tab.button?.addEventListener('click', () => switchTab(tab));
    });

    function filterData() {
        const startDate = startDateInput?.value;
        const endDate = endDateInput?.value;
        const playerSearch = playerSearchInput?.value.toLowerCase().trim();
        const coachSearch = coachSearchInput?.value.toLowerCase().trim();
        const typeFilterValue = typeFilter?.value;

        const currentTab = Object.values(tabs).find(tab => tab.section.style.display !== 'none') || tabs.upcoming;
        currentTab.section.querySelectorAll('.table-row:not(:first-child)').forEach(row => {
            let dateCell;            
            const playerCell = row.querySelector('.table-cell.player');
            const coachCell = row.querySelector('.table-cell.coach');

            // Different date field based on the active tab
            if (currentTab === tabs.cancelled) {
                dateCell = row.querySelector('.table-cell.cancelledAt');
            } else {
                dateCell = row.querySelector('.table-cell.date');
            }

            if (!dateCell) return;

            const rowDate = dateCell.textContent.trim(); // assuming format: YYYY-MM-DD
            const rowDateObj = new Date(rowDate);
            const startDateObj = startDate ? new Date(startDate) : null;
            const endDateObj = endDate ? new Date(endDate) : null;

            // Apply coach filter only if not on cancelled tab
            const coachMatch = currentTab === tabs.cancelled ? true : 
                (coachSearch ? coachCell?.textContent.toLowerCase().includes(coachSearch) : true);

            const dateMatch = (!startDateObj || rowDateObj >= startDateObj) && (!endDateObj || rowDateObj <= endDateObj);
            const playerMatch = playerSearch ? playerCell.textContent.toLowerCase().includes(playerSearch) : true;
            const typeMatch = typeFilterValue ? row.dataset.type === typeFilterValue : true;
            row.style.display = (dateMatch && playerMatch && coachMatch && typeMatch) ? '' : 'none';
        });
    }

    startDateInput?.addEventListener('change', filterData);
    endDateInput?.addEventListener('change', filterData);
    playerSearchInput?.addEventListener('input', filterData);
    coachSearchInput?.addEventListener('input', filterData);
    typeFilter?.addEventListener('change', filterData);

    clearFiltersButton?.addEventListener('click', clearAllFilters);

    function clearAllFilters() {
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
        if (playerSearchInput) playerSearchInput.value = '';
        if (coachSearchInput) coachSearchInput.value = '';
        if (typeFilter) typeFilter.value = '';
    
        filterData(); // Re-apply filters to show all data
    }

    const overlay = document.createElement('div');
    overlay.className = 'dropdown-overlay';
    document.body.appendChild(overlay);
    overlay.addEventListener('click', closeAllDropdowns);

    function setupDropdownToggle(buttonClass, dropdownClass) {
        document.querySelectorAll(buttonClass).forEach(button => {
            button.addEventListener('click', function (e) {
                e.stopPropagation();
                const dropdown = this.nextElementSibling;

                console.log(`Toggling dropdown for ${buttonClass}`);
                console.log(dropdown);
                document.querySelectorAll(dropdownClass).forEach(el => {
                    if (el !== dropdown) el.classList.remove('active');
                });

                dropdown.classList.toggle('active');
                console.log(dropdown.classList);
                overlay.classList.toggle('active', document.querySelectorAll(dropdownClass + '.active').length > 0);
            });
        });
    }

    setupDropdownToggle('.payment-details-toggle', '.payment-details-dropdown.active');
    setupDropdownToggle('.refund-details-toggle', '.refund-details-dropdown.active');
    setupDropdownToggle('.session-button', '.session-details-dropdown.active');

    // Special handling for "Mark as Fully Paid" button
    document.querySelectorAll('.mark-paid-button').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const sessionId = this.getAttribute("data-session-id");
            const confirmationModal = document.getElementById('confirmation4');
            
            if (confirmationModal) {
                confirmationModal.style.display = 'flex';
                
                // Get the Yes button using the correct ID
                const confirmButton = document.getElementById('confirmYes4');
                
                if (confirmButton) {
                    confirmButton.setAttribute("data-session-id", sessionId);
                    
                    // Set up the onclick event for the Yes button
                    confirmButton.onclick = function() {
                        fetch(`/GPA-FrontEnd/managerSessions/markAsCollected/${sessionId}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ status: 'Paid' })
                        })
                        .then(res => res.json())
                        .then(data => {
                            // Close confirmation modal AND dropdown
                            confirmationModal.style.display = 'none';
                            closeAllDropdowns();
                            
                            if (data.success) {
                                // Update the UI to reflect the payment
                                const paymentStatusElem = button.closest('.payment-details-content')
                                    .querySelector('.payment-detail:last-of-type');
                                if (paymentStatusElem) {
                                    paymentStatusElem.querySelector('span:last-child').textContent = 'Rs.0.00';
                                }
                                
                                // Hide the Mark as Fully Paid button
                                button.style.display = 'none';
                                
                                // Update the payment status in the table
                                const paymentStatus = button.closest('.table-cell').querySelector('.payment-status');
                                if (paymentStatus) {
                                    paymentStatus.textContent = 'Fully';
                                }
                                
                                // Show success message
                                showModal("Session payment status updated to 'Fully Paid'", true);
                            } else {
                                showModal("Failed to update payment status. Please try again.", true);
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            confirmationModal.style.display = 'none';
                            closeAllDropdowns();
                            showModal("An error occurred while updating payment status.");
                        });
                    };
                } else {
                    console.error("Confirm button (confirmYes3) not found in the DOM");
                }
                
                // Set up the onclick event for the No button
                const cancelButton = document.getElementById('confirmNo3');
                if (cancelButton) {
                    cancelButton.onclick = function() {
                        confirmationModal.style.display = 'none';
                    };
                }
            }
        });
    });

    document.querySelectorAll('.mark-collected-button').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const sessionId = this.getAttribute("data-session-id");
            const confirmationModal = document.getElementById('confirmation4');
            
            if (confirmationModal) {
                confirmationModal.style.display = 'flex';
                
                // Get the Yes button using the correct ID
                const confirmButton = document.getElementById('confirmYes4');
                
                if (confirmButton) {
                    confirmButton.setAttribute("data-session-id", sessionId);
                    
                    // Set up the onclick event for the Yes button
                    confirmButton.onclick = function() {
                        fetch(`/GPA-FrontEnd/managerSessions/markAsCollected/${sessionId}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ status: 'Collected' })
                        })
                        .then(res => res.json())
                        .then(data => {
                            // Close confirmation modal AND dropdown
                            confirmationModal.style.display = 'none';
                            closeAllDropdowns();
                            
                            if (data.success) {
                                // Update the UI to reflect the payment
                                const refundStatusElem = button.closest('.refund-details-content')
                                    .querySelector('.refund-detail:last-of-type');
                                if (refundStatusElem) {
                                    refundStatusElem.querySelector('span:last-child').textContent = 'Rs.0.00';
                                }
                                
                                // Hide the Mark as Fully Paid button
                                button.style.display = 'none';
                                
                                // Update the payment status in the table
                                const refundStatus = button.closest('.table-cell').querySelector('.refund-status');
                                if (refundStatus) {
                                    refundStatus.textContent = 'Fully';
                                }
                                
                                // Show success message
                                showModal("Session refund status updated to 'Collected'", true);
                            } else {
                                showModal("Failed to update refund status. Please try again.", true);
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            confirmationModal.style.display = 'none';
                            closeAllDropdowns();
                            showModal("An error occurred while updating refund status.");
                        });
                    };
                } else {
                    console.error("Confirm button (confirmYes3) not found in the DOM");
                }
                
                // Set up the onclick event for the No button
                const cancelButton = document.getElementById('confirmNo4');
                if (cancelButton) {
                    cancelButton.onclick = function() {
                        confirmationModal.style.display = 'none';
                    };
                }
            }
        });
    });


    // The issue is in the setupConfirmation function
function setupConfirmation(buttonClass, modalId, apiEndpoint, successMessage) {
    document.querySelectorAll(buttonClass).forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const sessionId = this.getAttribute("data-session-id");
            const modal = document.getElementById(modalId);

            if (modal) {
                modal.style.display = 'flex';
                
                // Get confirm buttons by their specific IDs based on the modal
                let confirmId;
                let noId;
                let reasonId;
                
                if (modalId === "confirmation") {
                    confirmId = "confirmYes";
                    noId = "confirmNo";
                } else if (modalId === "confirmation2") {
                    confirmId = "confirmYes2";
                    noId = "confirmNo2";
                    reasonId = "cancellationReason";
                }
                
                const confirmButton = document.getElementById(confirmId);
                if (confirmButton) {
                    confirmButton.setAttribute("data-id", sessionId);
                    
                    confirmButton.onclick = function () {
                        // Create the base request body
                        const requestBody = {
                            status: successMessage
                        };

                        // Add reason only for cancellation
                        if (successMessage === "Cancelled") {
                            const reasonInput = document.getElementById(reasonId);
                            if (reasonInput) {
                                requestBody.reason = reasonInput.value;
                                
                                // Validation: Check if reason is provided
                                if (!requestBody.reason || requestBody.reason.trim() === "") {
                                    alert("Please provide a cancellation reason");
                                    return;
                                }
                            } else {
                                console.error("Cancellation reason input not found with ID:", reasonId);
                                alert("Cancellation reason field not found");
                                return;
                            }

                            const refundRateSelect = document.getElementById("refundRate");
                            if (refundRateSelect) {

                                if (!refundRateSelect.value) {
                                    alert("Please select a refund rate.");
                                    return;
                                }

                                if (refundRateSelect.value === "full") {
                                    requestBody.refundRate = 1; // Full refund
                                } else if (refundRateSelect.value === "60%") {
                                    requestBody.refundRate = 0.6; // 60% refund
                                } else {
                                    requestBody.refundRate = 0; // No refund
                                }
                            }
                        }
                        
                        // Hide the confirmation modal
                        modal.style.display = 'none';
                        
                        // Show the processing modal
                        const processingModal = document.getElementById('processingModal');
                        if (processingModal) {
                            processingModal.style.display = 'flex';
                        }

                        console.log("Sending request:", requestBody);
                        
                        fetch(`${apiEndpoint}/${sessionId}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(requestBody)
                        })
                        .then(res => res.json())
                        .then(data => {
                            // Hide the processing modal when response is received
                            if (processingModal) {
                                processingModal.style.display = 'none';
                            }
                            closeAllDropdowns();
                            
                            if (data.success) {
                                let displayMessage = successMessage === "Completed" ? 
                                    "Session marked as 'Completed'" : 
                                    "Session Cancelled Successfully!";
                                console.log("About to show modal");
                                showModal(displayMessage, true);
                                console.log("After calling showModal");
                            } else {
                                showModal("Failed to update. Please try again.", true);
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            // Hide the processing modal even if there's an error
                            if (processingModal) {
                                processingModal.style.display = 'none';
                            }
                            closeAllDropdowns();
                            showModal("An error occurred.", true);
                        });
                    };
                }
                
                // Add event handler for No button
                const noButton = document.getElementById(noId);
                if (noButton) {
                    noButton.onclick = function() {
                        // Reset modal fields when 'No' is clicked
                        if (reasonId) {
                            document.getElementById(reasonId).value = ''; // Reset cancellation reason
                        }
                        
                        const refundRateSelect = document.getElementById("refundRate");
                        if (refundRateSelect) {
                            refundRateSelect.value = ""; // Reset refund rate selection
                        }
                        modal.style.display = 'none';
                    };
                }
            }
        });
    });
}

    // Setup for other buttons
    setupConfirmation(".complete-button", "confirmation", "/GPA-FrontEnd/managerSessions/complete", "Completed");
    setupConfirmation(".cancel-button", "confirmation2", "/GPA-FrontEnd/managerSessions/cancel", "Cancelled");

    function showModal(message, shouldReload = false) {
        console.log("Showing modal with message:", message);
        const modal = document.getElementById('messageModal');
        const modalMessage = document.getElementById('modalMessage');
        const modalOkButton = document.getElementById('modalOkButton');
    
        if (!modal || !modalMessage || !modalOkButton) {
            console.error("Modal elements missing.");
            alert(message);
            return;
        }
    
        modalMessage.textContent = message;
        modal.style.display = 'flex';
    
        modalOkButton.onclick = () => {
            modal.style.display = 'none';
            if (shouldReload) {
                location.reload();
            }
        };
    }

    console.log("All scripts initialized successfully!");
});