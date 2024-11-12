document.addEventListener("DOMContentLoaded", function() {
    const request = document.getElementById("button-container1");
    request.addEventListener("click", function(event) {
        event.preventDefault();
        window.location.href = "../../../../../app/views/components/signup.html"; // Use the relative path to the home.html page
    });
});