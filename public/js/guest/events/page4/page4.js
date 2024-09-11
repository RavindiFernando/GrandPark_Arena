
    // Wait for the DOM to load completely
    document.addEventListener("DOMContentLoaded", function() {
        // Select all 'Remove' links
        const removeLinks = document.querySelectorAll('.remove a');

        // Loop through each 'Remove' link and add a click event listener
        removeLinks.forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent default link behavior

                // Find the parent '.booking-item' and remove it
                const bookingItem = this.closest('.booking-item');
                bookingItem.remove(); // Remove the booking item row
            });
        });
    });

