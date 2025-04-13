<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0?v=<?php echo time(); ?>">
    <meta name="theme-color" content="#9B0000">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://kit.fontawesome.com/1c1508aefb.js" crossorigin="anonymous"></script>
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

select[name="ageCategory"] {
    background-color: #000000;
    color: #000;
}

/* This ensures the dropdown options also have the same styling */
select[name="ageCategory"] option {
    background-color: #000000;
    color: #ffffff;
}

/* Maintain contrast on hover */
select[name="ageCategory"] option:hover,
select[name="ageCategory"] option:focus,
select[name="ageCategory"] option:active {
    background-color: #333333 !important;
    color: #ffffff !important;
}

/* For some browsers that use a different hover mechanism */
select[name="ageCategory"] option:checked {
    background-color: #333333 !important;
    color: #ffffff !important;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // For General Player Form
        const togglePassword1 = document.getElementById('togglePassword1');
        const password1 = document.getElementById('password1');
        const toggleConfirmPassword1 = document.getElementById('toggleConfirmPassword1');
        const confirmPassword1 = document.getElementById('confirmPassword1');

        // For Academy Player Form
        const togglePassword2 = document.getElementById('togglePassword2');
        const password2 = document.getElementById('password2');
        const toggleConfirmPassword2 = document.getElementById('toggleConfirmPassword2');
        const confirmPassword2 = document.getElementById('confirmPassword2');

        function togglePasswordVisibility(toggleButton, passwordField) {
            toggleButton.addEventListener('click', () => {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                toggleButton.classList.toggle('fa-eye-slash');
            });
        }

        // Setup toggle functionality for all password fields
        togglePasswordVisibility(togglePassword1, password1);
        togglePasswordVisibility(toggleConfirmPassword1, confirmPassword1);
        togglePasswordVisibility(togglePassword2, password2);
        togglePasswordVisibility(toggleConfirmPassword2, confirmPassword2);
    });
</script>


<body>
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
                        <input class="input-i" type="tel" name="contactNumber" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" required placeholder="Contact Number">
                        <i class="fas fa-phone"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ? $data['contactNumber_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" required placeholder="Enter email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['email_err']) ? $data['email_err'] : ''; ?></span>

                    <div class="input-icon">
                        <div class="password-container">
                            <input class="input-i" type="password" name="password" id="password1" value="<?php echo isset($data['password']) ? htmlspecialchars($data['password']) : ''; ?>" required placeholder="Enter password">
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
                        <strong>Note:</strong> Academy player registrations require admin approval. You will be notified after approval.
                    </div>
                    
                    <div class="input-icon">
                        <input class="input-i" type="text" name="firstName" required placeholder="First Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['firstName_err']) ? $data['firstName_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="text" name="lastName" required placeholder="Last Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['lastName_err']) ? $data['lastName_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="date" name="dateOfBirth" required>
                        <i class="fas fa-calendar"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['dateOfBirth_err']) ? $data['dateOfBirth_err'] : ''; ?></span>

                    <div class="input-icon">
                        <select class="input-i" name="gender" required>
                            <option value="" disabled selected>Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <i class="fas fa-venus-mars"></i>
                    </div>

                    <div class="input-icon">
                        <input class="input-i" type="tel" name="contactNumber" required placeholder="Contact Number">
                        <i class="fas fa-phone"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ? $data['contactNumber_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" required placeholder="Enter email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['email_err']) ? $data['email_err'] : ''; ?></span>

                    <div class="input-icon">
                        <input class="input-i" type="text" name="parentName" required placeholder="Parent Name">
                        <i class="fas fa-user-friends"></i>
                    </div>

                    <div class="input-icon">
                        <input class="input-i" type="text" name="medicalIssues" placeholder="Medical Issue (if any)">
                        <i class="fas fa-notes-medical"></i>
                    </div>

                    <div class="input-icon">
                        <select class="input-i" name="ageCategory" required>
                            <option value="" disabled selected>Select Age Category</option>
                            <option value="Under 10">Under 9</option>
                            <option value="Under 13">Under 13</option>
                            <option value="Under 15">Under 17</option>
                            <option value="Under 18">Under 21</option>
                            <option value="Under 18">Open Category(Above 21)</option>
                        </select>
                        <i class="fas fa-child"></i>
                    </div>

                    <div class="input-icon">
                        <div class="password-container">
                            <input class="input-i" type="password" name="password" id="password2" required placeholder="Enter password">
                            <i class="fas fa-lock"></i>
                            <i class="fas fa-eye toggle-password" id="togglePassword2"></i>
                        </div>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['password_err']) ? $data['password_err'] : ''; ?></span>

                    <div class="input-icon">
                        <div class="password-container">
                            <input class="input-i" type="password" name="confirmPassword" id="confirmPassword2" required placeholder="Confirm password">
                            <i class="fas fa-lock"></i>
                            <i class="fas fa-eye toggle-password" id="toggleConfirmPassword2"></i>
                        </div>
                    </div>
                    <span class="form-invalid"><?php echo isset($data['confirmPassword_err']) ? $data['confirmPassword_err'] : ''; ?></span>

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

            lgi.addEventListener('click', () => {
                loginForm.style.transform = 'translateX(0)';
                loginForm.style.opacity = '1';
                signupForm.style.transform = 'translateX(100%)';
                signupForm.style.opacity = '0';
                lgi.classList.add('active');
                sgi.classList.remove('active');
            });

            sgi.addEventListener('click', () => {
                signupForm.style.transform = 'translateX(0)';
                signupForm.style.opacity = '1';
                loginForm.style.transform = 'translateX(-100%)';
                loginForm.style.opacity = '0';
                sgi.classList.add('active');
                lgi.classList.remove('active');
            });
        });
    </script>
</body>

</html>
