// Wait for the DOM to fully load before attaching event listeners
document.addEventListener("DOMContentLoaded", function() {
    // Get the button element by its ID
    const requestButton = document.getElementById("button-container");
  
    // Add a click event listener to the button
    requestButton.addEventListener("click", function(event) {
        // Prevent the form from submitting the default way
        event.preventDefault();
        
        // Navigate to home.html
        window.location.href = "../../../../components/navbar/home.html";
    });
});
