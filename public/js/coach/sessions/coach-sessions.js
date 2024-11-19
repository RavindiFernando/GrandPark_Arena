document.addEventListener("DOMContentLoaded", function() { 
    // Handle accept button click
    const acceptButtons = document.querySelectorAll(".accept-button");
    acceptButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            // Show the confirmation modal or take other actions using sessionId
            document.getElementById('confirmation').style.display = 'flex';
            // Store the session ID in the confirmYes button for later use
            document.getElementById('confirmYes').setAttribute("data-id", sessionId);
        });
    });

    // Handle Yes and No buttons in the accept confirmation modal
    document.getElementById('confirmYes').addEventListener('click', function() {
        const sessionId = this.getAttribute("data-id");
/*         console.log("Confirm Yes Button Clicked. Session ID:", sessionId);  // Debugging        // AJAX request to update session status in the backend
        console.log("Sending fetch request to update session status..."); */
        
        fetch(`/GPA-FrontEnd/coachSessions/accept/${sessionId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: 'Unpaid' })
            
        })

        .then(response => {
            console.log("Request URL:", `/GPA-FrontEnd/coachSessions/accept/${sessionId}`);
            console.log("Response status:", response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json(); // Directly parse as JSON
        })
        .then(data => {
            console.log("Parsed Response Data:", data);
            if (data.success) {
                const sessionRow = document.querySelector(`[data-session-id="${sessionId}"]`).closest('.table-row');
                if (sessionRow) {
                    sessionRow.remove();
                }                
                showModal("Session accepted successfully!");
            } else {
                showModal("Failed to accept session. Please try again.");
            }
            // Close the modal
            document.getElementById('confirmation').style.display = 'none';
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred. Please try again.");
            document.getElementById('confirmation').style.display = 'none';
        });
        
    });

    document.getElementById('confirmNo').addEventListener('click', function() {
        // Close the modal without any action
        console.log("Confirm No Button Clicked.");
        document.getElementById('confirmation').style.display = 'none';
    });

    // Handle decline button click
    const declineButtons = document.querySelectorAll(".decline-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
            // Show the confirmation modal or take other actions using sessionId
            document.getElementById('confirmation2').style.display = 'flex';
            // Store the session ID in the confirmYes button for later use
            document.getElementById('confirmYes2').setAttribute("data-id", sessionId);
        });
    });


    document.getElementById('confirmYes2').addEventListener('click', function() {
        const sessionId = this.getAttribute("data-id");

        fetch(`/GPA-FrontEnd/coachSessions/decline/${sessionId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: 'Declined' })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json(); // Directly parse as JSON
        })
        .then(data => {
            console.log("Decline Response Data:", data);
            if (data.success) {
                const sessionRow = document.querySelector(`[data-session-id="${sessionId}"]`).closest('.table-row');
                if (sessionRow) {
                    sessionRow.remove();
                }                 
                showModal("Session declined successfully!");
            } else {
                showModal("Failed to decline session. Please try again.");
            }
            document.getElementById('confirmation2').style.display = 'none';
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred. Please try again.");
            document.getElementById('confirmation2').style.display = 'none';
        });
    });

    document.getElementById('confirmNo2').addEventListener('click', function() {
        document.getElementById('confirmation2').style.display = 'none';
    });
});

// Function to show the modal with a custom message
function showModal(message) {
    const modal = document.getElementById('messageModal');
    const modalMessage = document.getElementById('modalMessage');
    modalMessage.textContent = message;
    modal.style.display = 'flex';

    // Close the modal when OK is clicked
    document.getElementById('modalOkButton').addEventListener('click', () => {
        modal.style.display = 'none';
    });
}
