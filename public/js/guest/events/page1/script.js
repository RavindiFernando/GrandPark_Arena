

document.addEventListener("DOMContentLoaded", function() {
    const request = document.getElementById("button-container");
    request.addEventListener("click", function(event) {
        event.preventDefault();
        window.location.href = "../../../../components/navbar/home.html"; // Use the relative path to the home.html page
    });
});