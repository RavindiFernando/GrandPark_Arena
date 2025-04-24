
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0?v=<?php echo time(); ?>">
    <meta name="theme-color" content="#9B0000">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://kit.fontawesome.com/1c1508aefb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap?v=<?php echo time(); ?>">
    <title>GPA-Registration</title>
    <link href="/GPA-FrontEnd/public/css/components/playerregistration.css" rel="stylesheet">
</head>

<style>
.password-container {
    position: relative;
    width: 100%;
}

.toggle-password {
    position: absolute !important;
    right: 35px !important;  /* Moved the eye icon more to the left */
    top: 50% !important;
    transform: translateY(-50%) !important;
    cursor: pointer !important;
    z-index: 10;
}

.fa-lock {
    right: 10px;  /* Changed from left to right positioning */
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
}

.academy-notice {
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 5px;
    color: #fff;
    font-size: 0.9rem;
    text-align: left;
    margin-top: -50px; /* Add negative margin to move it upwards */
    margin-bottom: 15px; /* Add some bottom margin for spacing */
    padding: 8px; /* Add some padding for better appearance */
}

.academy-notice strong {
    color: #ff9800;
}


</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility for general player form
    const togglePassword1 = document.getElementById('togglePassword1');
    const password1 = document.getElementById('password1');
    
    const toggleConfirmPassword1 = document.getElementById('toggleConfirmPassword1');
    const confirmPassword1 = document.getElementById('confirmPassword1');
    
    // Toggle password visibility for academy player form
    const togglePassword2 = document.getElementById('togglePassword2');
    const password2 = document.getElementById('password2');
    
    const toggleConfirmPassword2 = document.getElementById('toggleConfirmPassword2');
    const confirmPassword2 = document.getElementById('confirmPassword2');
    
    // Add event listeners for general player form
    if(togglePassword1 && password1) {
        togglePassword1.addEventListener('click', function() {
            togglePasswordVisibility(password1, togglePassword1);
        });
    }
    
    if(toggleConfirmPassword1 && confirmPassword1) {
        toggleConfirmPassword1.addEventListener('click', function() {
            togglePasswordVisibility(confirmPassword1, toggleConfirmPassword1);
        });
    }
    
    // Add event listeners for academy player form
    if(togglePassword2 && password2) {
        togglePassword2.addEventListener('click', function() {
            togglePasswordVisibility(password2, togglePassword2);
        });
    }
    
    if(toggleConfirmPassword2 && confirmPassword2) {
        toggleConfirmPassword2.addEventListener('click', function() {
            togglePasswordVisibility(confirmPassword2, toggleConfirmPassword2);
        });
    }
    
    // Function to toggle password visibility
    function togglePasswordVisibility(passwordField, toggleIcon) {
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
});


</script>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <div class="lg-container">
        <div class="left-c">
            <div class="header">GPA PLAYER REGISTRATION</div>
            <div class="lg-link">
                <span class="lg-i active" id="lgi">General Player</span>
                <span class="lg-i" id="sgi">Academy Player</span>
            </div>
            <div class="content">
                <!-- General Player Form -->
                <form class="login-container" id="login" method="POST" action="/GPA-FrontEnd/users/registerGeneralPlayer">
                    <div class="input-icon">
                        <input class="input-i" type="text" name="firstName" value="<?php echo isset($data['firstName']) ? htmlspecialchars($data['firstName']) : ''; ?>" required placeholder="First Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['firstName_err']) ? $data['firstName_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="text" name="lastName" value="<?php echo isset($data['lastName']) ? htmlspecialchars($data['lastName']) : ''; ?>" required placeholder="Last Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['lastName_err']) ? $data['lastName_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="date" name="dateOfBirth" value="<?php echo isset($data['dateOfBirth']) ? htmlspecialchars($data['dateOfBirth']) : ''; ?>" required>
                        <i class="fas fa-calendar"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['dateOfBirth_err']) ? $data['dateOfBirth_err'] : ''; ?></span>

                    <div class="input-icon">
                        <select class="input-i" name="gender" required>
                            <option value="" disabled selected>Select Gender</option>
                            <option value="Male" <?php echo isset($data['gender']) && $data['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo isset($data['gender']) && $data['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['gender_err']) ? $data['gender_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="tel" name="contactNumber" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" required placeholder="Contact Number Eg:XXXXXXXXXX">
                        <i class="fas fa-phone"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ? $data['contactNumber_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" required placeholder="Email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['email_err']) ? $data['email_err'] : ''; ?></span>

                    <div class="input-icon">
                        <div class="password-container">
                            <input class="input-i" type="password" name="password" id="password1" value="<?php echo isset($data['password']) ? htmlspecialchars($data['password']) : ''; ?>" required placeholder="Password">
                            <i class="fas fa-lock"></i>
                            <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                        </div>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['password_err']) ? $data['password_err'] : ''; ?></span>

                    <div class="input-icon">
                        <div class="password-container">
                            <input class="input-i" type="password" name="confirmPassword" id="confirmPassword1" value="<?php echo isset($data['confirmPassword']) ? htmlspecialchars($data['confirmPassword']) : ''; ?>" required placeholder="Confirm password">
                            <i class="fas fa-lock"></i>
                            <i class="fas fa-eye toggle-password" id="toggleConfirmPassword1"></i>
                        </div>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['confirmPassword_err']) ? $data['confirmPassword_err'] : ''; ?></span>

                    <div class="form-register">
                        <center><input class="button" type="submit" value="Register"></center>
                    </div>
                    <span style="color: white; margin-left:160px;">Already have an account? <a href="/GPA-FrontEnd/users/login">Login</a></span>
                </form>

                <!-- Academy Player Form -->
<form class="signup-container" id="sign_up" method="POST" action="/GPA-FrontEnd/users/registerAcademyRequest">
    <div class="academy-notice">
        <strong>Note:</strong> Academy player registrations require admin approval. You will be notified after approval through your mail.
    </div>
    
    <div class="input-icon">
        <input class="input-i" type="text" name="firstName" value="<?php echo isset($data['academyData']['firstName']) ? htmlspecialchars($data['academyData']['firstName']) : ''; ?>" required placeholder="First Name">
        <i class="fas fa-user"></i>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['firstName_err']) ? $data['academyData']['firstName_err'] : ''; ?></span>

    <div class="input-icon">
        <input class="input-i" type="text" name="lastName" value="<?php echo isset($data['academyData']['lastName']) ? htmlspecialchars($data['academyData']['lastName']) : ''; ?>" required placeholder="Last Name">
        <i class="fas fa-user"></i>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['lastName_err']) ? $data['academyData']['lastName_err'] : ''; ?></span>

    <div class="input-icon">
        <input class="input-i" type="date" name="dateOfBirth" value="<?php echo isset($data['academyData']['dateOfBirth']) ? htmlspecialchars($data['academyData']['dateOfBirth']) : ''; ?>" required>
        <i class="fas fa-calendar"></i>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['dateOfBirth_err']) ? $data['academyData']['dateOfBirth_err'] : ''; ?></span>

    <div class="input-icon">
        <select class="input-i" name="gender" required>
            <option value="" disabled selected>Select Gender</option>
            <option value="Male" <?php echo isset($data['academyData']['gender']) && $data['academyData']['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo isset($data['academyData']['gender']) && $data['academyData']['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
        </select>
        <i class="fas fa-venus-mars"></i>
    </div>

    <div class="input-icon">
        <input class="input-i" type="tel" name="contactNumber" value="<?php echo isset($data['academyData']['contactNumber']) ? htmlspecialchars($data['academyData']['contactNumber']) : ''; ?>" required placeholder="Contact Number Eg:XXXXXXXXXX">
        <i class="fas fa-phone"></i>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['contactNumber_err']) ? $data['academyData']['contactNumber_err'] : ''; ?></span>

    <div class="input-icon">
        <input class="input-i" type="email" name="email" value="<?php echo isset($data['academyData']['email']) ? htmlspecialchars($data['academyData']['email']) : ''; ?>" required placeholder="email">
        <i class="fas fa-envelope"></i>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['email_err']) ? $data['academyData']['email_err'] : ''; ?></span>

    <div class="input-icon">
        <input class="input-i" type="text" name="parentName" value="<?php echo isset($data['academyData']['parentName']) ? htmlspecialchars($data['academyData']['parentName']) : ''; ?>" required placeholder="Parent Name">
        <i class="fas fa-user-friends"></i>
    </div>

    <div class="input-icon">
        <input class="input-i" type="text" name="medicalIssues" value="<?php echo isset($data['academyData']['medicalIssues']) ? htmlspecialchars($data['academyData']['medicalIssues']) : ''; ?>" placeholder="Medical Issue (if any).Use maximum 30 words">
        <i class="fas fa-notes-medical"></i>
    </div>

    <div class="input-icon">
        <div class="password-container">
            <input class="input-i" type="password" name="password" id="password2" value="<?php echo isset($data['academyData']['password']) ? htmlspecialchars($data['academyData']['password']) : ''; ?>" required placeholder="password">
            <i class="fas fa-lock"></i>
            <i class="fas fa-eye toggle-password" id="togglePassword2"></i>
        </div>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['password_err']) ? $data['academyData']['password_err'] : ''; ?></span>

    <div class="input-icon">
        <div class="password-container">
            <input class="input-i" type="password" name="confirmPassword" id="confirmPassword2" value="<?php echo isset($data['academyData']['confirmPassword']) ? htmlspecialchars($data['academyData']['confirmPassword']) : ''; ?>" required placeholder="Confirm password">
            <i class="fas fa-lock"></i>
            <i class="fas fa-eye toggle-password" id="toggleConfirmPassword2"></i>
        </div>
    </div>
    <span class="form-invalid"><?php echo isset($data['academyData']['confirmPassword_err']) ? $data['academyData']['confirmPassword_err'] : ''; ?></span>

    <div class="form-register">
        <center><input class="button" type="submit" value="Submit"></center>
    </div>
    <span style="color: white;margin-left:160px;">Already have an account? <a href="/GPA-FrontEnd/users/login">Login</a></span>
</form>

            </div>
        </div>
        <div class="right-c"></div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const lgi = document.getElementById('lgi');
        const sgi = document.getElementById('sgi');
        const loginForm = document.querySelector('.login-container');
        const signupForm = document.querySelector('.signup-container');

        // Function to switch to general player tab
        function switchToGeneralPlayer() {
            loginForm.style.transform = 'translateX(0)';
            loginForm.style.opacity = '1';
            signupForm.style.transform = 'translateX(100%)';
            signupForm.style.opacity = '0';
            lgi.classList.add('active');
            sgi.classList.remove('active');
        }

        // Function to switch to academy player tab
        function switchToAcademyPlayer() {
            signupForm.style.transform = 'translateX(0)';
            signupForm.style.opacity = '1';
            loginForm.style.transform = 'translateX(-100%)';
            loginForm.style.opacity = '0';
            sgi.classList.add('active');
            lgi.classList.remove('active');
        }

        // Add click event listeners
        lgi.addEventListener('click', switchToGeneralPlayer);
        sgi.addEventListener('click', switchToAcademyPlayer);

        // Check if we need to activate a specific tab based on server data
        <?php if(isset($data['activeTab']) && $data['activeTab'] === 'academy'): ?>
            // Switch to academy tab
            switchToAcademyPlayer();
        <?php else: ?>
            // Default to general player tab
            switchToGeneralPlayer();
        <?php endif; ?>
    });


    document.addEventListener('DOMContentLoaded', function() {
    // Get all date of birth inputs (one for each form)
    const dobInputs = document.querySelectorAll('input[name="dateOfBirth"]');
    
    // Add validation to each date input
    dobInputs.forEach(function(dobInput) {
        dobInput.addEventListener('change', function() {
            validateDateOfBirth(this);
        });
    });
    
    // Function to validate date of birth
    function validateDateOfBirth(input) {
        const selectedDate = new Date(input.value);
        const today = new Date();
        
        // Calculate minimum valid date (8 years ago)
        const minValidDate = new Date();
        minValidDate.setFullYear(today.getFullYear() - 8);
        
        // Check if date is in the future
        if (selectedDate > today) {
            input.setCustomValidity("Date of birth cannot be in the future");
            showDateError(input, "Date of birth cannot be in the future");
            return false;
        }
        
        // Check if player is at least 8 years old
        if (selectedDate > minValidDate) {
            input.setCustomValidity("Player must be at least 8 years old");
            showDateError(input, "Player must be at least 8 years old");
            return false;
        }
        
        // Valid date
        input.setCustomValidity("");
        clearDateError(input);
        return true;
    }
    
    // Function to show error message
    function showDateError(input, message) {
        // Find the error span that follows this input's parent div
        const errorSpan = input.parentElement.nextElementSibling;
        if (errorSpan && errorSpan.classList.contains('form-invalid')) {
            errorSpan.textContent = message;
            errorSpan.style.display = 'block';
        }
    }
    
    // Function to clear error message
    function clearDateError(input) {
        const errorSpan = input.parentElement.nextElementSibling;
        if (errorSpan && errorSpan.classList.contains('form-invalid')) {
            errorSpan.textContent = '';
            errorSpan.style.display = 'none';
        }
    }
    
    // Add form submission validation
    const generalPlayerForm = document.getElementById('login');
    const academyPlayerForm = document.getElementById('sign_up');
    
    if (generalPlayerForm) {
        generalPlayerForm.addEventListener('submit', function(e) {
            const dobInput = this.querySelector('input[name="dateOfBirth"]');
            if (!validateDateOfBirth(dobInput)) {
                e.preventDefault();
            }
        });
    }
    
    if (academyPlayerForm) {
        academyPlayerForm.addEventListener('submit', function(e) {
            const dobInput = this.querySelector('input[name="dateOfBirth"]');
            if (!validateDateOfBirth(dobInput)) {
                e.preventDefault();
            }
        });
    }
});

</script>

    

</body>

</html>
