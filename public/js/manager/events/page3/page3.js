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
    const activeTab = document.getElementById(`${tabId}-tab`);
    activeTab.classList.add('active');

    // Show the corresponding tab content
    const activeContent = document.getElementById(`${tabId}-content`);
    activeContent.classList.add('active-content');
}

function print(button) {
    // Find the closest row to the clicked button
    const row = button.closest('.table-row');

    // Get the input field within the row
    const inputField = row.querySelector('.amount-input');
    
    // Get the value from the input field
    const result = inputField.value;

    // Display the result in the output div
    const outputDiv = row.querySelector('.output1');
    outputDiv.innerHTML = result;

    // Hide the input field and the "Set" button
    inputField.style.display = 'none';
    button.style.display = 'none';
    
    // Show the "Edit" button
    const editButton = row.querySelector('.edit-button');
    editButton.style.display = 'inline-block';
}

function validateRow(button) {
    // Find the closest row
    var row = button.closest('.table-row');
    // Find the input within that row
    var input = row.querySelector('.amount-input');
    
    // Check if the input is filled out
    if (input.value.trim() === '') {
        alert('Please enter an amount.');
        return false;
    } else {
        // If validation passes, call the print function
        print(button);
    }
}

function editRow(button) {
    // Find the closest row to the clicked "Edit" button
    const row = button.closest('.table-row');

    // Get the input field and the "Set" button within the row
    const inputField = row.querySelector('.amount-input');
    const setButton = row.querySelector('.accept-button1');
    
    // Get the output div
    const outputDiv = row.querySelector('.output1');

    // Display the input field and the "Set" button
    inputField.style.display = 'inline-block';
    setButton.style.display = 'inline-block';
    
    // Clear the output div
    outputDiv.innerHTML = '';

    // Hide the "Edit" button
    button.style.display = 'none';
}
