// Function to open the modal
function openModal() {

    document.getElementById('clicking').addEventListener('click', function () {
        document.getElementById('cancelModal').style.display = 'flex';
    });
    document.getElementById('cancelModal').style.display = 'flex';
    console.log("Modal is open");
}

// Function to close the modal
function closeModal() {
    document.getElementById('cancelModal').style.display = 'none';
    console.log("Modal is closed");
}

// Event listener for closing the modal when clicking outside the content
window.onclick = function(event) {
    const modal = document.getElementById('clicking');
    if (event.target == modal) {
        closeModal();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const request = document.getElementById("button-container2");
    request.addEventListener("click", function(event) {
        event.preventDefault();
        window.history.back(); // This will take the user back to the previous page
    });
});

/*
document.addEventListener("DOMContentLoaded", function() {
    const request = document.getElementById("button-container3");
    request.addEventListener("click", function(event) {
        event.preventDefault();

         
    
   
        window.location.href = "../../../../../app/views/general-player/events/page3.php"; 
    });
});
*/
/*
document.addEventListener('DOMContentLoaded', () => {
    // Function to get the query parameter from the URL
    function getQueryParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    // Get the 'eventId' from the URL
    const eventId = getQueryParameter('eventId');

    if (eventId) {
        // Set the 'eventId' to the hidden input field
        const hiddenInput = document.querySelector('input[name="eventId"]');
        if (hiddenInput) {
            hiddenInput.value = eventId;  // Set the value of the hidden input
        }
    } else {
        console.error('eventId not found in the URL.');
    }
});
*/