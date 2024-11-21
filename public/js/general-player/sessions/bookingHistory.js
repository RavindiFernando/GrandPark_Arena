// Handle the 'cancel' button click
document.getElementById('pending-section').addEventListener('click', (e) => {
    if (e.target && e.target.tagName === 'BUTTON' && e.target.id === 'cancel-pending-button') {
        const cancelModal = document.getElementById('cancelModal');

        // Show the confirmation modal
        cancelModal.style.display = 'flex';

        // Attach the session ID to the modal for further actions
        cancelModal.dataset.sessionId = e.target.dataset.id;
    }
});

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
});
