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

    const toggleForm = (showAcademy) => {
        if (showAcademy) {
            elements.signinSection.classList.remove("active");
            elements.signupSection.classList.add("active");
            elements.academyTab.classList.add("active");
            elements.generalTab.classList.remove("active");
            
            elements.signupForm.style.transform = "translateX(0)";
            elements.signupForm.style.opacity = "1";
            elements.loginForm.style.transform = "translateX(-100%)";
            elements.loginForm.style.opacity = "0";
        } else {
            elements.signinSection.classList.add("active");
            elements.signupSection.classList.remove("active");
            elements.academyTab.classList.remove("active");
            elements.generalTab.classList.add("active");
            
            elements.loginForm.style.transform = "translateX(0)";
            elements.loginForm.style.opacity = "1";
            elements.signupForm.style.transform = "translateX(100%)";
            elements.signupForm.style.opacity = "0";
        }
    };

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
    
    // Add age category calculation
    const dobInputs = document.querySelectorAll('input[name="dateOfBirth"]');
    const ageCategoryInput = document.getElementById('ageCategory');
    const ageCategoryDisplay = document.getElementById('ageCategoryDisplay');
    
    dobInputs.forEach(dobInput => {
        dobInput.addEventListener('change', function() {
            calculateAgeCategory(this.value);
        });
    });
    
    function calculateAgeCategory(dob) {
        if (!dob) return;
        
        const birthDate = new Date(dob);
        const today = new Date();
        
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        
        let category = '';
        if (age < 10) {
            category = 'Under 10';
        } else if (age < 13) {
            category = 'Under 13';
        } else if (age < 15) {
            category = 'Under 15';    
        } else if (age < 17) {
            category = 'Under 17';
        } else if (age < 19) {
            category = 'Under 19';
        } else {
            category = 'Open Category(Above 19)';
        }
        
        if (ageCategoryInput) ageCategoryInput.value = category;
        if (ageCategoryDisplay) ageCategoryDisplay.value = category;
    }
});
