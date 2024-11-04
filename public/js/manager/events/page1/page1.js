function showContent(tabId) {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.remove('active-content'));

    document.getElementById(`${tabId}-tab`).classList.add('active');
    document.getElementById(`${tabId}-content`).classList.add('active-content');
}

document.addEventListener("DOMContentLoaded", function() {
    // Get all accept buttons and attach event listeners
    const acceptButtons = document.querySelectorAll(".accept-button");
    acceptButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            // Show the confirmation modal for accepting
            document.getElementById('confirmationModal').style.display = 'flex';
        });
    });

    // Handle Yes and No buttons in the accept confirmation modal
    document.getElementById('confirmYes').addEventListener('click', function() {
        window.location.href = "../../../../../app/views/manager/events/page3/page3.php";
        document.getElementById('confirmationModal').style.display = 'none';
    });
    document.getElementById('confirmNo').addEventListener('click', function() {
        document.getElementById('confirmationModal').style.display = 'none';
    });

    // Get all decline buttons and attach event listeners
    const declineButtons = document.querySelectorAll(".decline-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            // Show the confirmation modal for declining
            document.getElementById('confirmationModal2').style.display = 'flex';
        });
    });

    // Handle Yes and No buttons in the decline confirmation modal
    document.getElementById('confirmYes2').addEventListener('click', function() {
        window.location.href = "../../../../../app/views/manager/events/page1/page1.php";
        document.getElementById('confirmationModal2').style.display = 'none';
    });
    document.getElementById('confirmNo2').addEventListener('click', function() {
        document.getElementById('confirmationModal2').style.display = 'none';
    });
});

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