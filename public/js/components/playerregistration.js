document.addEventListener("DOMContentLoaded", () => {
    const elements = {
        signupButton: document.getElementById("sgbt1"),
        loginButton: document.getElementById("lgbt1"),
        signinSection: document.getElementById("sign-in"),
        signupSection: document.getElementById("sign-up"),
        academyTab: document.getElementById("sgi"),
        generalTab: document.getElementById("lgi"),
        signupForm: document.getElementById("sign_up"),
        loginForm: document.getElementById("login"),
        loginLink: document.getElementById("lga"),
        signupLink: document.getElementById("sga"),
    };

    // Helper function to toggle forms
    const toggleForm = (showAcademy) => {
        if (showAcademy) {
            elements.signinSection.classList.remove("active");
            elements.signupSection.classList.add("active");
            elements.academyTab.classList.add("active");
            elements.generalTab.classList.remove("active");
            elements.loginForm.style.transform = "translatex(-110%)";
            elements.loginForm.style.opacity = "0";
            elements.signupForm.style.opacity = "1";
            elements.signupForm.style.transform = "translatex(0%)";
        } else {
            elements.signinSection.classList.add("active");
            elements.signupSection.classList.remove("active");
            elements.academyTab.classList.remove("active");
            elements.generalTab.classList.add("active");
            elements.signupForm.style.transform = "translatex(-110%)";
            elements.signupForm.style.opacity = "0";
            elements.loginForm.style.opacity = "1";
            elements.loginForm.style.transform = "translatex(0%)";
        }
    };

    // Form submission handlers
/*     elements.loginForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        
        try {
            const formData = new FormData(elements.loginForm);
            
            // Add loading state to button
            const submitButton = elements.loginForm.querySelector('button[type="submit"]');
            submitButton.textContent = 'Registering...';
            submitButton.disabled = true;

            const response = await fetch('/GPA-FrontEnd/users/registerGeneralPlayer', {
                method: 'POST',
                body: formData
            });

            // Log the response for debugging
            console.log('Response status:', response.status);
            const responseText = await response.text();
            console.log('Response text:', responseText);

            if (response.ok) {
                // Check if redirected to login page
                if (response.url.includes('login')) {
                    window.location.href = response.url;
                } else {
                    // Show success message
                    alert('Registration successful!');
                    window.location.href = '/GPA-FrontEnd/users/login';
                }
            } else {
                throw new Error(`Registration failed: ${response.statusText}`);
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('Registration failed. Please try again.');
        } finally {
            // Reset button state
            const submitButton = elements.loginForm.querySelector('button[type="submit"]');
            submitButton.textContent = 'Register';
            submitButton.disabled = false;
        }
    });
 */
    /* elements.signupForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        
        try {
            const formData = new FormData(elements.signupForm);
            
            // Add loading state to button
            const submitButton = elements.signupForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;
            submitButton.textContent = 'Registering...';
            submitButton.disabled = true;

            const response = await fetch('/GPA-FrontEnd/users/registerAcademyPlayer', {
                method: 'POST',
                body: formData
            });

            // Log the response for debugging
            console.log('Response status:', response.status);
            const responseText = await response.text();
            console.log('Response text:', responseText);

            if (response.ok) {
                // Show success message
                alert('Academy player registration successful!');
                window.location.href = '/GPA-FrontEnd/users/login';
            } else {
                throw new Error(`Registration failed: ${response.statusText}`);
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('Registration failed. Please try again.');
        } finally {
            // Reset button state
            const submitButton = elements.signupForm.querySelector('button[type="submit"]');
            submitButton.textContent = 'Register';
            submitButton.disabled = false;
        }
    }); */

    // Event listeners
    elements.signupButton.addEventListener("click", () => toggleForm(true));
    elements.loginButton.addEventListener("click", () => toggleForm(false));
    elements.loginLink.addEventListener("click", (event) => {
        event.preventDefault();
        toggleForm(false);
    });
    elements.signupLink.addEventListener("click", (event) => {
        event.preventDefault();
        toggleForm(true);
    });
    elements.academyTab.addEventListener("click", () => toggleForm(true));
    elements.generalTab.addEventListener("click", () => toggleForm(false));
});