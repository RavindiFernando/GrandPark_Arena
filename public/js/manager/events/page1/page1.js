function showContent(tabId) {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.remove('active-content'));

    document.getElementById(`${tabId}-tab`).classList.add('active');
    document.getElementById(`${tabId}-content`).classList.add('active-content');
}
/*  old method1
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
*/
//old method2 
/*document.addEventListener("DOMContentLoaded", function() {
    // Get all decline buttons and attach event listeners
    const declineButtons = document.querySelectorAll(".decline-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();

            // Get the eventId from the data attribute of the decline button
            const eventId = this.getAttribute('data-eventId');

            // Show the confirmation modal for declining
            document.getElementById('confirmationModal2').style.display = 'flex';

            // Handle the Yes button click in the decline modal
            document.getElementById('confirmYes2').addEventListener('click', function() {
                // Send AJAX request to decline the event
                fetch('EventConroller/declineEvent', {  // Make sure the URL points to your controller handling the post
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=decline&eventId=${eventId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Successfully deleted from the database, now remove the row
                        const row = button.closest('.table-row');  // Adjust based on your table row class
                        if (row) row.remove();  // Remove the row from the table
                        alert("Booking has been declined successfully!");
                    } else {
                        alert("Failed to decline booking: " + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));

                // Close the modal
                document.getElementById('confirmationModal2').style.display = 'none';
            });

            // Handle No button click in the decline modal
            document.getElementById('confirmNo2').addEventListener('click', function() {
                document.getElementById('confirmationModal2').style.display = 'none';
            });
        });
    });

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
});
*/
//new
/*
document.addEventListener("DOMContentLoaded", function () {

    //for accept button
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
       // window.location.href = "../../../../../app/views/manager/events/page3/page3.php";
        document.getElementById('confirmationModal').style.display = 'none';
    });
    document.getElementById('confirmNo').addEventListener('click', function() {
        document.getElementById('confirmationModal').style.display = 'none';
    });

    // Handle Decline Buttons
    const declineButtons = document.querySelectorAll(".decline-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function (event) {
            event.preventDefault();

            // Get eventId from the decline button's data attribute
            const eventId = this.getAttribute('data-id');
            console.log( eventId );
            // Show the confirmation modal
            const modal = document.getElementById('confirmationModal2');
            modal.style.display = 'flex';

            // Pass the eventId to the modal's display span
            document.getElementById('event-id').textContent = eventId;

            // Handle Yes button click
            document.getElementById('confirmYes2').addEventListener('click', function () {
                // Construct the absolute URL
               // const url = `${window.location.origin}/GPA-FrontEnd/ManagerEvent/deleteEvent`;

                // Send an AJAX request to the server
                fetch('http://localhost/GPA-FrontEnd/ManagerEvent/declineEvent',  {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `eventId=${eventId}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Remove the booking row
                            const row = button.closest('.table-row');
                            if (row) row.remove();
                            alert("Booking declined successfully.");
                        } else {
                            //alert("Failed to decline booking: " + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));

                // Hide the modal
                modal.style.display = 'none';
            });

            // Handle No button click
            document.getElementById('confirmNo2').addEventListener('click', function () {
                modal.style.display = 'none';
            });
        });
    });
});
*/


// Close the modal when clicking outside of it
window.addEventListener("click", function (event) {
    if (event.target === confirmationModal) {
        confirmationModal.style.display = "none";
    }
});


/*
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
}*/
/*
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
}*/
/*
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
}*/

//for cannot clickable Accept button  if user didnt set the amount
/*
document.addEventListener('DOMContentLoaded', () => {
    // Get all input groups with accept buttons
    const inputGroups = document.querySelectorAll('.input-group');

    inputGroups.forEach(group => {
        const amountInput = group.querySelector('.amount-input');
        const acceptButton = group.closest('.table-row').querySelector('.accept-button');

        // Initially disable the Accept button
        acceptButton.classList.add('disabled');
        acceptButton.style.pointerEvents = 'none';

        // Add event listener to input field
        amountInput.addEventListener('input', () => {
            if (amountInput.value.trim() !== '' && amountInput.value > 0) {
                // Enable the Accept button if input is valid
                acceptButton.classList.remove('disabled');
                acceptButton.style.pointerEvents = 'auto';
            } else {
                // Disable the Accept button if input is invalid
                acceptButton.classList.add('disabled');
                acceptButton.style.pointerEvents = 'none';
            }
        });
    });
});*/
