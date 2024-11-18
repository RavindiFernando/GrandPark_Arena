// Function to create a button element with the specified text and variant
function createButton(text, variant, link, type = 'button',onClickHandler = null) {
    const button = document.createElement('button');
    button.textContent = text;
    button.classList.add('custom-button', `button-${variant}`);
    button.type = type;
    
     // Add click event listener to redirect to the specified link
     button.addEventListener('click', (event) => {
        if (onClickHandler) {
            event.preventDefault(); // Prevent default behavior if a custom handler is provided
            onClickHandler(event, button);
        } else if (link) {
            console.log('Navigating to:', link); // Log the link
            setTimeout(() => {
                window.location.href = link; // Redirect after a short delay
            }, 100);
        } else {
            console.log('No action specified for this button.');
        }
    });
    
    return button;
}

// Function to initialize the buttons
function initializeButtons() {
    console.log('initializeButtons function is running');
    const containers = document.querySelectorAll('.button-container');

    // Iterate over each container
    containers.forEach(container => {
        const buttonDataElements = container.querySelectorAll('.button-data');

        // Iterate over each element with the class "button-data"
        buttonDataElements.forEach(buttonData => {
            const text = buttonData.getAttribute('data-text');
            const variant = buttonData.getAttribute('data-variant');  // Get the variant
            const link = buttonData.getAttribute('data-link') || '';  // Get the link from the data-link attribute, if available
            const type = buttonData.getAttribute('data-type') || 'button';
            console.log(`Creating button with text: ${text}, variant: ${variant}, link: ${link}`);
            
            const onClickHandler = buttonData.getAttribute('data-handler') === 'continue' 
                ? handleContinueClick 
                : null;

            const button = createButton(text, variant, link,type,onClickHandler);
            
            container.appendChild(button);
            buttonData.remove();
        });
    });
}

// Initialize buttons when the document is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Document loaded');
    initializeButtons();
});

