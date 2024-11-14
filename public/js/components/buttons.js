// Function to create a button element with the specified text and variant
function createButton(text, variant, link) {
    const button = document.createElement('button');
    button.textContent = text;
    button.classList.add('custom-button', `button-${variant}`);
    
     // Add click event listener to redirect to the specified link
     button.addEventListener('click', () => {
        console.log('Button clicked, navigating to:', link);
        if (link) {
            window.location.href = link;  // Navigate to the link when clicked
        }
    });
    
    return button;
}

// Function to initialize the buttons
function initializeButtons() {
    console.log('initializeButtons function is running');
    // Select all containers with the class 'button-container'
    const containers = document.querySelectorAll('.button-container');

    // Iterate over each container
    containers.forEach(container => {
        // Get the button-data elements inside the container
        const buttonDataElements = container.querySelectorAll('.button-data');

        // Iterate over each element with the class "button-data"
        buttonDataElements.forEach(buttonData => {
            const text = buttonData.getAttribute('data-text');
            const variant = buttonData.getAttribute('data-variant');  // Get the variant
            const link = buttonData.getAttribute('data-link') || '';  // Get the link from the data-link attribute, if available
            console.log(`Creating button with text: ${text}, variant: ${variant}, link: ${link}`);
            const button = createButton(text, variant, link);
            
            // Append the created button to the container
            container.appendChild(button);
            
            // Remove the placeholder data element after creating the button
            buttonData.remove();
        });
    });
}

initializeButtons();

// Initialize buttons when the document is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Document loaded');
    
});

