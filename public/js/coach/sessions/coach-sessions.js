document.addEventListener("DOMContentLoaded", function() {
    // Handle accept button click
    const acceptButtons = document.querySelectorAll(".accept-button");
    acceptButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            const sessionId = button.getAttribute("data-session-id");
            console.log("Session ID:", sessionId);
        // Show the confirmation modal or take other actions using sessionId
            // Show the confirmation modal for accepting
            document.getElementById('confirmation').style.display = 'flex';
            // Store the session ID in the confirmYes button for later use
            document.getElementById('confirmYes').setAttribute("data-id", sessionId);
        });
    });

    // Handle Yes and No buttons in the accept confirmation modal
    document.getElementById('confirmYes').addEventListener('click', function() {
        const sessionId = this.getAttribute("data-id");
        
        // AJAX request to update session status in the backend
        fetch('/GPA-FrontEnd/coachSession/accept', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: 'Unpaid' })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update the UI to show the session as accepted
                document.querySelector(`.session-row[data-id="${sessionId}"]`).classList.add("accepted");
                alert("Session accepted successfully!");
            } else {
                alert("Failed to accept session. Please try again.");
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

    // Handle Yes and No buttons in the decline confirmation modal
    document.getElementById('confirmYes2').addEventListener('click', function() {
        const sessionId = this.getAttribute("data-id");

        fetch('/GPA-FrontEnd/coachSession/decline', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ privateSessionId: sessionId, status: 'declined' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.session-row[data-id="${sessionId}"]`).classList.add("declined");
                alert("Session declined successfully!");
            } else {
                alert("Failed to decline session. Please try again.");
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
        // Close the modal without any action
        document.getElementById('confirmation2').style.display = 'none';
    });
});
