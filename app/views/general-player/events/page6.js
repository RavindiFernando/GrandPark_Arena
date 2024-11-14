function filterByDate() {
    // Get the selected date from the date input in YYYY-MM-DD format
    const selectedDate = document.getElementById('category').value;
    console.log("Selected Date (Raw):", selectedDate);
    
    // Convert selected date from mm/dd/yyyy to yyyy-mm-dd
    const [month, day, year] = selectedDate.split('/');
    const formattedSelectedDate = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;

    // If no date is selected, show all rows and return
    if (!selectedDate) {
        showAllRows();
        return;
    }

    // Get all rows in the "upcoming" section table, excluding the header row
    const rows = document.querySelectorAll('#upcoming-section .table-row');

    rows.forEach(row => {
        // Select the date cell in the current row (assuming it's in the second cell position)
        const dateCell = row.querySelector('.table-cell:nth-child(2)');
        
        // If there is no date cell in this row, skip it
        if (!dateCell) return;

        // Get the date text from the cell and trim any whitespace
        const rowDate = dateCell.textContent.trim();

        // Convert the row date format (e.g., "07/26/2024") to YYYY-MM-DD
        const [rowMonth, rowDay, rowYear] = rowDate.split('/');
        const formattedRowDate = `${rowYear}-${rowMonth.padStart(2, '0')}-${rowDay.padStart(2, '0')}`;

        // Show or hide the row based on whether the dates match
        row.style.display = (formattedSelectedDate === formattedRowDate) ? 'flex' : 'none';
    });
}

// Function to show all rows (used for clearing filters)
function showAllRows() {
    const rows = document.querySelectorAll('#upcoming-section .table-row');
    rows.forEach(row => {
        row.style.display = 'flex';
    });
}

// Attach the filter function to the date input's change event
document.getElementById('category').addEventListener('change', filterByDate);

// Attach a click event to the "Clear All" button to reset the date filter
document.querySelector('.clear-all').addEventListener('click', () => {
    document.getElementById('category').value = ''; // Clear the date input
    showAllRows(); // Show all rows
});
