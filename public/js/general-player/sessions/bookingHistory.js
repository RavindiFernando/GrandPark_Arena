document.addEventListener('DOMContentLoaded', () => {
    // Get filter elements
    const startDateFilter = document.getElementById('start-date');
    const coachSearchFilter = document.getElementById('coach-search');
    const typeFilter = document.getElementById('type-filter');
    const clearFiltersButton = document.getElementById('clear-filters');

    // Get all table sections
    const sections = {
        upcoming: document.getElementById('upcoming-section'),
        completed: document.getElementById('completed-section'),
        cancelled: document.getElementById('cancelled-section')
    };

    // Function to filter rows
    function filterRows(section) {
        const rows = section.querySelectorAll('.table-row:not(.table-row .table-cell.head)');
        const headerRow = section.querySelector('.table-row .table-cell.head').closest('.table-row');
        let visibleRowsExist = false;

        rows.forEach(row => {
            if (row === headerRow) return;

            const dateCell = row.querySelector('.date');
            const coachCell = row.querySelector('.coach');
            const typeCell = row.querySelector('.type');

            const matchesDate = !startDateFilter.value || 
                (dateCell && dateCell.textContent.includes(startDateFilter.value));
            
            const matchesCoach = !coachSearchFilter.value || 
                (coachCell && coachCell.textContent.toLowerCase().includes(coachSearchFilter.value.toLowerCase()));
            
            const matchesType = !typeFilter.value || 
                (typeCell && typeCell.textContent === typeFilter.value);

            const isVisible = matchesDate && matchesCoach && matchesType;
            row.style.display = isVisible ? '' : 'none';

            // Track if any rows are visible
            if (isVisible) {
                visibleRowsExist = true;
            }
        });
        /* // Handle "No sessions found" row
        let noSessionsRow = section.querySelector('.no-sessions-row');
        if (!noSessionsRow) {
            noSessionsRow = document.createElement('div');
            noSessionsRow.classList.add('table-row', 'no-sessions-row');
            const noSessionsCell = document.createElement('div');
            noSessionsCell.classList.add('table-cell');
            noSessionsCell.setAttribute('colspan', '7');
            noSessionsCell.textContent = 'No sessions found';
            noSessionsRow.appendChild(noSessionsCell);
            section.appendChild(noSessionsRow);
        }

        // Show/hide "No sessions found" row
        noSessionsRow.style.display = visibleRowsExist ? 'none' : 'table-row'; */
    }

    // Add event listeners to filters
    [startDateFilter, coachSearchFilter, typeFilter].forEach(filter => {
        filter.addEventListener('input', () => {
            Object.values(sections).forEach(filterRows);
        });
    });

    // Clear filters functionality
    clearFiltersButton.addEventListener('click', () => {
        startDateFilter.value = '';
        coachSearchFilter.value = '';
        typeFilter.selectedIndex = 0;

        // Show all rows
        Object.values(sections).forEach(section => {
            const rows = section.querySelectorAll('.table-row:not(.table-row .table-cell.head)');
            rows.forEach(row => {
                row.style.display = '';
            });
        });
    });


    /* // Handle the 'cancel' button click
    document.getElementById('pending-section').addEventListener('click', (e) => {
        if (e.target && e.target.tagName === 'BUTTON' && e.target.id === 'cancel-pending-button') {
            const cancelModal = document.getElementById('cancelModal');

            // Show the confirmation modal
            cancelModal.style.display = 'flex';

            // Attach the session ID to the modal for further actions
            cancelModal.dataset.sessionId = e.target.dataset.id;
        }
    }); */

    // Handle the 'Yes' button in the confirmation modal
    document.getElementById('confirmYes').addEventListener('click', () => {
        const cancelModal = document.getElementById('cancelModal');
        const sessionId = cancelModal.dataset.sessionId; // Get session ID from modal

        // Hide the confirmation modal
        cancelModal.style.display = 'none';

        // Delete booking request from the database
        fetch(`/GPA-FrontEnd/playerSessions/cancelPending/${sessionId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const messageModal = document.getElementById('messageModal');
                    messageModal.style.display = 'flex'; // Show success message modal
                } else {
                    alert('Failed to delete the booking request.');
                }
            })
            .catch(error => console.error('Error:', error));
    });

    // Handle the 'No' button in the confirmation modal
    document.getElementById('confirmNo').addEventListener('click', () => {
        const cancelModal = document.getElementById('cancelModal');
        cancelModal.style.display = 'none'; // Close the confirmation modal
    });

    // Handle the 'OK' button in the message modal
    document.getElementById('cancelOkButton').addEventListener('click', () => {
        const messageModal = document.getElementById('messageModal');
        messageModal.style.display = 'none'; // Close the message modal
        // Reload the page
        location.reload();
    });

    const overlay = document.createElement('div');
    overlay.className = 'dropdown-overlay';
    document.body.appendChild(overlay);
    
    // Add click event listeners to payment toggle buttons
    const paymentToggleButtons = document.querySelectorAll('.payment-details-toggle');
    if (paymentToggleButtons.length > 0) {
        paymentToggleButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event from bubbling up
                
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
        overlay.classList.remove('active');
    });
        
    
});
