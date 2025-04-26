document.addEventListener("DOMContentLoaded", function () {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const playerSearchInput = document.getElementById('player-search');
    const clearFiltersButton = document.getElementById('clear-filters');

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
        filterData(); // Call filterData to apply filters when switching tabs
    }

    Object.entries(tabs).forEach(([key, tab]) => {
        tab.button?.addEventListener('click', () => switchTab(tab));
    });

    function filterData() {
        const startDate = startDateInput?.value;
        const endDate = endDateInput?.value;
        const playerSearch = playerSearchInput?.value.toLowerCase().trim();

        const currentTab = Object.values(tabs).find(tab => tab.section.style.display !== 'none') || tabs.upcoming;
        currentTab.section.querySelectorAll('.table-row:not(:first-child)').forEach(row => {
            const dateCell = row.querySelector('.table-cell.date');
            const playerCell = row.querySelector('.table-cell.player');

            const rowDate = dateCell.textContent.trim(); // assuming format: YYYY-MM-DD
            const rowDateObj = new Date(rowDate);
            const startDateObj = startDate ? new Date(startDate) : null;
            const endDateObj = endDate ? new Date(endDate) : null;

            const dateMatch = (!startDateObj || rowDateObj >= startDateObj) && (!endDateObj || rowDateObj <= endDateObj);
            const playerMatch = playerCell ? playerCell.textContent.toLowerCase().includes(playerSearch) : true;

            row.style.display = (dateMatch && playerMatch) ? '' : 'none';
        });
    }

    startDateInput?.addEventListener('change', filterData);
    endDateInput?.addEventListener('change', filterData);
    playerSearchInput?.addEventListener('input', filterData);

    clearFiltersButton?.addEventListener('click', clearAllFilters);

    function clearAllFilters() {
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
        if (playerSearchInput) playerSearchInput.value = '';
    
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
                if (!sessionId) {
                    console.error("Session ID is missing or undefined.");
                    alert("An error occurred: Session ID not found.");
                    return;
                }
                
                const modal = document.getElementById(modalId);
                console.log("Session ID:", sessionId);
                if (modal) {
                    modal.style.display = 'flex';
                    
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
    
                                
                            }
                            // Close the confirmation modal
                            modal.style.display = 'none';
                            
                            // Show the processing modal
                            const processingModal = document.getElementById('processingModal');
                            if (processingModal) {
                                processingModal.style.display = 'flex';
                            }
                            console.log("Sending request:", requestBody);
                            console.log("API Endpoint:", `${apiEndpoint}/${sessionId}`);

                            fetch(`${apiEndpoint}/${sessionId}`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify(requestBody)
                            })
                            .then(res => res.json())
                            .then(data => {
                                // Close confirmation modal AND dropdown
                                // Hide the processing modal
                                if (processingModal) {
                                    processingModal.style.display = 'none';
                                }                                
                                closeAllDropdowns();
                                
                                if (data.success) {
                                    let displayMessage =  "Session Cancelled Successfully!";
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
    setupConfirmation(".cancel-button", "confirmation2", "/GPA-FrontEnd/coachSessions/cancel", "Cancelled");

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