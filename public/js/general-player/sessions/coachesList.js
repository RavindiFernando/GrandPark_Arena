document.addEventListener('DOMContentLoaded', () => {
    // Get filter elements
    const startDateFilter = document.getElementById('start-date');
    const coachSearchFilter = document.getElementById('coach-search');
    const typeFilter = document.getElementById('type-filter');
    const clearFiltersButton = document.getElementById('clear-filters');


    // Function to filter rows
    function filterRows(section) {
        const rows = section.querySelectorAll('.table-row:not(.table-row .table-cell.head)');
        const headerRow = section.querySelector('.table-row .table-cell.head').closest('.table-row');
        let visibleRowsExist = false;

        rows.forEach(row => {
            if (row === headerRow) return;

            const coachCell = row.querySelector('.coach');
            const typeCell = row.querySelector('.speciality');

            
            const matchesCoach = !coachSearchFilter.value || 
                (coachCell && coachCell.textContent.toLowerCase().includes(coachSearchFilter.value.toLowerCase()));
            
            const matchesType = !typeFilter.value || 
                (typeCell && typeCell.textContent === typeFilter.value);

            const isVisible =  matchesCoach && matchesType;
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

});
