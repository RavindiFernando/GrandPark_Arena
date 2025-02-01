
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GrandParkArena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/userlogin.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        .asterisk {
    color: #ff4040;
    margin-right: 5px;
}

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
</style>
</head>
<body>



<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'coach');
 </script> -->
</div>     
<div class="container">
        <!-- Left Section with Image -->

        <div class="left-section">
            <img src="/GPA-FrontEnd/public/images/components/image.png" alt="Login Illustration">
        </div>
        <div class="right-section">
            <form method="POST" action="">
                <h2>Hello Again!</h2>
                <p>Welcome back, you've been missed!</p>
                
                <div class="input-icon">
                    <input type="email" name="email" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>" placeholder="Enter email">
                    <i class="fas fa-envelope"></i>
                </div>

                <div class="input-icon">
                    <input type="password" name="password" placeholder="Enter password">
                    <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                    <i class="fas fa-lock"></i>
                </div>

                <div class="error-message">
    <?php if (isset($data['email_err']) && !empty($data['email_err'])): ?>
        <p><span class="asterisk">*</span> <?php echo $data['email_err']; ?></p>
    <?php endif; ?>
    <?php if (isset($data['password_err']) && !empty($data['password_err'])): ?>
        <p><span class="asterisk">*</span> <?php echo $data['password_err']; ?></p>
    <?php endif; ?>
</div>

                
                <button type="submit" name="login">Log In</button>
                
                <p class="register">Don't have an account? <a href="playerRegistration.php">Register</a></p>
            </form>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('#togglePassword1');
    const password = document.querySelector('input[name="password"]');
    
    togglePassword.addEventListener('click', function() {
        // Toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle the eye icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
});

    </script>
    <script src="/GPA-FrontEnd/public/js/components/userlogin.js"></script>
</body>
</html>
