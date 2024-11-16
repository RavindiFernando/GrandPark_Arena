// Function to create a button element with the specified text and variant
function createButton(text, variant, link, type = 'button') {
    const button = document.createElement('button');
    button.textContent = text;
    button.classList.add('custom-button', `button-${variant}`);
    button.type = type;
    
     // Add click event listener to redirect to the specified link
     button.addEventListener('click', () => {
        console.log('Button clicked with link:', link);  // Log the link directly

        // Check if the link is defined
        if (link) {
            setTimeout(() => {
                console.log('Navigating to:', link);  // Additional log for confirmation
                window.location.href = link;  // Navigate to the link after a short delay
            }, 100);  // Delay navigation slightly to allow logs to appear
        } else {
            console.log('No link provided for this button.');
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
            const type = buttonData.getAttribute('data-type') || 'button';
            console.log(`Creating button with text: ${text}, variant: ${variant}, link: ${link}`);
            const button = createButton(text, variant, link,type);
            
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

