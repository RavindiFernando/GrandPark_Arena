document.addEventListener('DOMContentLoaded', function() {
    const promoImage = document.getElementById('promo-image');

    // Function to set the image source
    function setImage(src) {
        promoImage.src = src;
    }

    // Example usage: Set image source
    setImage('path_to_your_image.jpg');
});
