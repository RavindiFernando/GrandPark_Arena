document.addEventListener("DOMContentLoaded", function () {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const coachSearchInput = document.getElementById('coach-search');
    const clearFiltersButton = document.getElementById('clear-filters');
    const typeFilter = document.getElementById('type-filter');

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

    Object.entries(tabs).forEach(([key, tab]) => {
        tab.button?.addEventListener('click', () => switchTab(tab));
    });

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
        const coachSearch = coachSearchInput?.value.toLowerCase().trim();
        const typeFilterValue = typeFilter?.value;

        const currentTab = Object.values(tabs).find(tab => tab.section.style.display !== 'none') || tabs.upcoming;
        currentTab.section.querySelectorAll('.table-row:not(:first-child)').forEach(row => {
            let dateCell;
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

            const dateMatch =
            (!startDateObj || rowDateObj >= startDateObj) &&
            (!endDateObj || rowDateObj <= endDateObj);
            
            // Apply coach filter only if not on cancelled tab
            const coachMatch = currentTab === tabs.cancelled ? true : 
                (coachSearch ? coachCell?.textContent.toLowerCase().includes(coachSearch) : true);
                
            const typeMatch = typeFilterValue ? row.dataset.type === typeFilterValue : true;
            row.style.display = (dateMatch && coachMatch && typeMatch) ? '' : 'none';
        });
    }

    startDateInput?.addEventListener('change', filterData);
    endDateInput?.addEventListener('change', filterData);
    coachSearchInput?.addEventListener('input', filterData);
    typeFilter?.addEventListener('change', filterData);

    clearFiltersButton?.addEventListener('click', clearAllFilters);

    function clearAllFilters() {
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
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

  


    // The issue is in the setupConfirmation function
    function setupConfirmation(buttonClass, modalId, apiEndpoint, successMessage) {
        document.querySelectorAll(buttonClass).forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
    
                const sessionId = this.getAttribute("data-session-id");
            
                const sessionStartTimeString = this.getAttribute('data-start-time');
                const sessionDate = this.getAttribute('data-date');

                // Combine date and time into a full datetime string (e.g., '2025-03-30T10:00:00')
                const fullDateTimeString = sessionDate + 'T' + sessionStartTimeString;
                console.log('Full DateTime String:', fullDateTimeString);

                // Create a Date object from the combined string
                const sessionStartTime = new Date(fullDateTimeString);
                console.log('Parsed session start time:', sessionStartTime);

                // Check if the Date object is valid
                if (isNaN(sessionStartTime)) {
                    console.error('Invalid session start time:', fullDateTimeString);
                    return;
                }
    
                const amountPaid = parseFloat(this.getAttribute("data-amount-paid") || 0);
                
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.style.display = 'flex';
                    
                    // Calculate the time difference between now and the session start time
                    const currentTime = new Date();
                    const timeDifference = sessionStartTime - currentTime; // in milliseconds
                    const hoursToSessionStart = timeDifference / (1000 * 60 * 60); // Convert to hours
                    console.log('Hours to session start:', hoursToSessionStart);
                    // Calculate the refund rate and amount
                    let refundRate = 0;
                    let refundAmount = 0;
                    
                    if (hoursToSessionStart > 48) {
                        refundRate = 1; // Full refund
                        refundAmount = amountPaid;
                    } else if (hoursToSessionStart > 0 && hoursToSessionStart <= 48) {
                        refundRate = 0.6; // 60% refund
                        refundAmount = amountPaid * 0.6;
                    } else {
                        refundRate = 0; // No refund if the session has already started
                        refundAmount = 0;
                    }
                    
                    console.log("Refund calculation:", {
                        hoursToSessionStart,
                        refundAmount
                    });

                    // Update the refund amount in the modal
                    const refundAmountElement = document.getElementById("refundAmount");
                    if (refundAmountElement) {
                        refundAmountElement.textContent = "Rs." + refundAmount.toFixed(2);
                    } 
                    // Get confirm buttons by their specific IDs based on the modal
                    let confirmId;
                    let noId;
                    let reasonId;
                    
                    if (modalId === "confirmation2") {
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
                                requestBody.refundRate = refundRate;
                            }

                            // Close the confirmation modal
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
                                // Close confirmation modal AND dropdown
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
        setupConfirmation(".cancel-button", "confirmation2", "/GPA-FrontEnd/playerSessions/cancel", "Cancelled");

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