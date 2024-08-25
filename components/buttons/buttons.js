// Function to create a button element with the specified text and variant
function createButton(text, variant) {
    const button = document.createElement('button');
    button.textContent = text;
    button.classList.add('custom-button', `button-${variant}`);
    return button;
}

// Function to initialize the buttons
function initializeButtons() {
    const container = document.getElementById('button-container');
    const buttonDataElements = container.getElementsByClassName('button-data');

    // Iterate over each element with the class "button-data"
    Array.from(buttonDataElements).forEach(buttonData => {
        const text = buttonData.getAttribute('data-text');
        const variant = buttonData.getAttribute('data-variant');
        const button = createButton(text, variant);
        container.appendChild(button);
        buttonData.remove(); // Remove the data placeholder element after creating the button
    });
}

// Initialize buttons when the document is fully loaded
document.addEventListener('DOMContentLoaded', initializeButtons);
