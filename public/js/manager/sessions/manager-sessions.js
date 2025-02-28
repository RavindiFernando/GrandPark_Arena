document.addEventListener("DOMContentLoaded", function () {
    const startDateInput = document.getElementById('start-date');
    const playerSearchInput = document.getElementById('player-search');
    const coachSearchInput = document.getElementById('coach-search');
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
        document.querySelectorAll('.payment-details-dropdown.active, .refund-details-dropdown.active')
            .forEach(dropdown => dropdown.classList.remove('active'));
        document.querySelector('.dropdown-overlay')?.classList.remove('active');
    }

    function closeAllModals() {
        ['confirmation', 'confirmation2', 'confirmation3', 'messageModal'].forEach(id => {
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
    }

    Object.entries(tabs).forEach(([key, tab]) => {
        tab.button?.addEventListener('click', () => switchTab(tab));
    });

    function filterData() {
        const startDate = startDateInput?.value;
        const playerSearch = playerSearchInput?.value.toLowerCase().trim();
        const coachSearch = coachSearchInput?.value.toLowerCase().trim();

        const currentTab = Object.values(tabs).find(tab => tab.section.style.display !== 'none') || tabs.upcoming;
        currentTab.section.querySelectorAll('.table-row:not(:first-child)').forEach(row => {
            const dateCell = row.querySelector('.table-cell.date');
            const playerCell = row.querySelector('.table-cell.player');

            const dateMatch = dateCell ? dateCell.textContent.trim() === startDate || !startDate : true;
            const playerMatch = playerCell ? playerCell.textContent.toLowerCase().includes(playerSearch) : true;

            row.style.display = (dateMatch && playerMatch) ? '' : 'none';
        });
    }

    startDateInput?.addEventListener('change', filterData);
    playerSearchInput?.addEventListener('input', filterData);
    clearFiltersButton?.addEventListener('click', () => {
        startDateInput.value = '';
        playerSearchInput.value = '';
        coachSearchInput.value = '';

        filterData();
    });

    const overlay = document.createElement('div');
    overlay.className = 'dropdown-overlay';
    document.body.appendChild(overlay);
    overlay.addEventListener('click', closeAllDropdowns);

    function setupDropdownToggle(buttonClass, dropdownClass) {
        document.querySelectorAll(buttonClass).forEach(button => {
            button.addEventListener('click', function (e) {
                e.stopPropagation();
                const dropdown = this.nextElementSibling;

                document.querySelectorAll(dropdownClass).forEach(el => {
                    if (el !== dropdown) el.classList.remove('active');
                });

                dropdown.classList.toggle('active');
                overlay.classList.toggle('active', dropdown.classList.contains('active'));
            });
        });
    }

    setupDropdownToggle('.payment-details-toggle', '.payment-details-dropdown.active');
    setupDropdownToggle('.refund-details-toggle', '.refund-details-dropdown.active');

    // Special handling for "Mark as Fully Paid" button
    document.querySelectorAll('.mark-paid-button').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const sessionId = this.getAttribute("data-session-id");
            const confirmationModal = document.getElementById('confirmation3');
            
            if (confirmationModal) {
                confirmationModal.style.display = 'flex';
                
                // Get the Yes button using the correct ID
                const confirmButton = document.getElementById('confirmYes3');
                
                if (confirmButton) {
                    confirmButton.setAttribute("data-id", sessionId);
                    
                    // Set up the onclick event for the Yes button
                    confirmButton.onclick = function() {
                        fetch(`/GPA-FrontEnd/managerSessions/markAsPaid/${sessionId}`, {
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
                                showModal("Session payment status updated to 'Fully Paid'");
                                location.reload();
                            } else {
                                showModal("Failed to update payment status. Please try again.");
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
                    
                    if (modalId === "confirmation") {
                        confirmId = "confirmYes";
                        noId = "confirmNo";
                    } else if (modalId === "confirmation2") {
                        confirmId = "confirmYes2";
                        noId = "confirmNo2";
                    }
                    
                    const confirmButton = document.getElementById(confirmId);
                    if (confirmButton) {
                        confirmButton.setAttribute("data-id", sessionId);

                        confirmButton.onclick = function () {
                            fetch(`${apiEndpoint}/${sessionId}`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ status: successMessage })
                            })
                            .then(res => res.json())
                            .then(data => {
                                // Close confirmation modal AND dropdown
                                modal.style.display = 'none';
                                closeAllDropdowns();
                                
                                if (data.success) {
                                    document.querySelector(`[data-session-id="${sessionId}"]`)?.closest('.table-row')?.remove();
                                    showModal(successMessage);
                                } else {
                                    showModal("Failed to update. Please try again.");
                                }
                            })
                            .catch(error => {
                                console.error("Error:", error);
                                modal.style.display = 'none';
                                closeAllDropdowns();
                                showModal("An error occurred.");
                            });
                        };
                    }
                    
                    // Add event handler for No button
                    const noButton = document.getElementById(noId);
                    if (noButton) {
                        noButton.onclick = function() {
                            modal.style.display = 'none';
                        };
                    }
                }
            });
        });
    }

    // Setup for other buttons
    setupConfirmation(".complete-button", "confirmation", "/GPA-FrontEnd/managerSessions/complete", "Session marked as 'Completed'");
    setupConfirmation(".cancel-button", "confirmation2", "/GPA-FrontEnd/managerSessions/cancel", "Session marked as 'Cancelled'");

    function showModal(message) {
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
            location.reload();
        };
    }

    console.log("All scripts initialized successfully!");
});