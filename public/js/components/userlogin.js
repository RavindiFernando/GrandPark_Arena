// Ensure the DOM is fully loaded before running the script
document.addEventListener("DOMContentLoaded", function() {
    
    // Get the login form
    const loginForm = document.querySelector('form');
    
    // Handle form submission
    loginForm.addEventListener('submit', function(event) {
        // Prevent the default form submission
        event.preventDefault();
        
        // Get the input values
        const email = document.querySelector('input[name="email"]').value.trim();
        const password = document.querySelector('input[name="password"]').value.trim();

        // Validate the input fields
        if (!email || !password) {
            alert("Please enter both email and password.");
            return;
        }

        // Create FormData object to send form data to the server via AJAX
        const formData = new FormData(loginForm);
        
        // Create an XMLHttpRequest object
        const xhr = new XMLHttpRequest();
        
        // Open a POST request
        xhr.open('POST', '', true);  // Leave the action empty to post to the current page
        
        // Handle the response from the server
        xhr.onload = function() {
            if (xhr.status === 200) {
                // Check if login is successful based on server response
                if (xhr.responseText.includes('Access Granted')) {
                    // Show success message
                    alert('Access Granted');
                    // Redirect to dashboard after 2 seconds
                    setTimeout(function() {
                        window.location.href = '/GPA-FrontEnd/dashboard'; // Redirect to dashboard
                    }, 2000);
                } else {
                    // If the login failed, display the error message
                    alert(xhr.responseText); // The server should send back an error message
                }
            } else {
                // Handle error from server
                alert('Something went wrong. Please try again later.');
            }
        };
        
        // Send the request with the form data
        xhr.send(formData);
    });
});
