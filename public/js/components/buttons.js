// Function to create a button element with the specified text and variant
function createButton(text, variant, link) {
    const button = document.createElement('button');
    button.textContent = text;
    button.classList.add('custom-button', `button-${variant}`);
    
     // Add click event listener to redirect to the specified link
     button.addEventListener('click', () => {
        if (link) {
            window.location.href = link;  // Navigate to the link when clicked
        }
    });
    
    return button;
}

// Function to initialize the buttons
function initializeButtons() {
    // Select all containers with the class 'button-container'
    const containers = document.querySelectorAll('.button-container');

    // Iterate over each container
    containers.forEach(container => {
        // Get the button-data elements inside the container
        const buttonDataElements = container.querySelectorAll('.button-data');

        // Iterate over each element with the class "button-data"
        buttonDataElements.forEach(buttonData => {
            const text = buttonData.getAttribute('data-text');
            const variant = buttonData.getAttribute('data-variant');
            const button = createButton(text, variant);
            
            // Append the created button to the container
            container.appendChild(button);
            
            // Remove the placeholder data element after creating the button
            buttonData.remove();
        });
    });
}

// Initialize buttons when the document is fully loaded
document.addEventListener('DOMContentLoaded', initializeButtons);
