// Wait for the DOM to fully load before attaching event listeners
/*document.addEventListener("DOMContentLoaded", function() {
    // Get the button element by its ID
    const requestButton = document.getElementById("button-container");
  
    // Add a click event listener to the button
    requestButton.addEventListener("click", function(event) {
        // Prevent the form from submitting the default way
        event.preventDefault();
        
        // Navigate to home.html
        window.location.href = "../../../../components/navbar/home.php";
    });
});
*/

document.addEventListener("DOMContentLoaded", function() {
    const bookingForm = document.getElementById("booking-form");
    const timeFromSelect = document.getElementById("time-from");
    const timeToSelect = document.getElementById("time-to");
    const errorMessageDiv = document.querySelector('.error-message');

    bookingForm.addEventListener("submit", function(event) {
        const timeFrom = timeFromSelect.value;
        const timeTo = timeToSelect.value;

        if (timeFrom && timeTo) {
            const fromTime = convertToMinutes(timeFrom);
            const toTime = convertToMinutes(timeTo);

            if (fromTime >= toTime) {
                event.preventDefault();
                errorMessageDiv.innerHTML = '<p>The start time cannot be greater than or equal to end time</p>';
                errorMessageDiv.style.display = 'block';
            } else {
                errorMessageDiv.style.display = 'none';
            }
        }
    });

    function convertToMinutes(time) {
        const [hours, minutes] = time.split(":");
        return parseInt(hours) * 60 + parseInt(minutes);
    }
});


