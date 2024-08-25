document.addEventListener("DOMContentLoaded", function() {
    const request = document.getElementById("booking1");
    request.addEventListener("click", function(event) {
        event.preventDefault();
        window.location.href = "home.html"; // Use the relative path to the home.html page
    });
});
