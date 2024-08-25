// Wait for the DOM to fully load before attaching event listeners
document.addEventListener("DOMContentLoaded", function() {
    // Get the button element by its ID
    const requestButton = document.getElementById("submit-button");
  
    // Add a click event listener to the button
    requestButton.addEventListener("click", function(event) {
        // Prevent the form from submitting the default way
        event.preventDefault();
        
        // Navigate to home.html
        window.location.href = "../../../../components/navbar/home.html";
    });
});

let currentSlide = 0;

function changeSlide(direction) {
    const slides = document.querySelector('.slides');
    const totalSlides = slides.children.length;
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}

