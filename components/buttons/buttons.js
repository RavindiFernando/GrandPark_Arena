// button.js

/**
 * Creates a button element with the specified text and variant.
 * 
 * @param {string} text - The text to display on the button.
 * @param {string} variant - The variant of the button (e.g., 'primary', 'secondary', 'alt').
 * @returns {HTMLButtonElement} - The created button element.
 */console.log('buttons.js loaded');
function createButton(text, variant) {
    // Create a new button element
    const button = document.createElement('button');

    // Set the button's text
    button.textContent = text;

    // Add the base class and the variant class
    button.classList.add('custom-button', `button-${variant}`);

    return button;
}

// Export the createButton function to be used in other scripts
export { createButton };
