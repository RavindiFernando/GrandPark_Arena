<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - GrandParkArena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/userlogin.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .asterisk {
            color: #ff4040;
            margin-right: 5px;
        }

        .input-icon {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border-radius: 5px;
            border: 1px solid #333;
            background-color: #222;
            color: white;
            font-size: 16px;
        }

        .input-icon i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffffff !important;
        }

        .toggle-password {
            position: absolute !important;
            right: 40px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            cursor: pointer !important;
            z-index: 10;
            color: #ffffff !important;
        }

        .fa-lock {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffffff !important;
        }

        .error-message {
            color: #ff4040;
            margin-bottom: 15px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 15px;
        }

        button:hover {
            background-color: #45a049;
        }
        
        a {
            color: #4CAF50;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<div class="container">
    <!-- Left Section with Image -->
    <div class="left-section">
        <img src="/GPA-FrontEnd/public/images/components/image.png" alt="Reset Password Illustration">
    </div>
    
    <!-- Right Section with Form -->
    <div class="right-section">
        <form method="POST" action="<?php echo URLROOT; ?>/users/resetPassword/<?php echo $data['token']; ?>">
            <h2>Reset Your Password</h2>
            <p>Please enter your new password</p>

            <div class="input-icon">
                <input type="password" name="password" id="password" placeholder="Enter new password">
                <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                <i class="fas fa-lock"></i>
            </div>

            <div class="input-icon">
                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm new password">
                <i class="fas fa-eye toggle-password" id="togglePassword2"></i>
                <i class="fas fa-lock"></i>
            </div>

            <div class="error-message">
                <?php if (isset($data['password_err']) && !empty($data['password_err'])): ?>
                    <p><span class="asterisk">*</span> <?php echo $data['password_err']; ?></p>
                <?php endif; ?>
                <?php if (isset($data['confirmPassword_err']) && !empty($data['confirmPassword_err'])): ?>
                    <p><span class="asterisk">*</span> <?php echo $data['confirmPassword_err']; ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Reset Password</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword1 = document.querySelector('#togglePassword1');
    const togglePassword2 = document.querySelector('#togglePassword2');
    const password = document.querySelector('#password');
    const confirmPassword = document.querySelector('#confirmPassword');
    
    togglePassword1.addEventListener('click', function() {
        // Toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle the eye icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
    
    togglePassword2.addEventListener('click', function() {
        // Toggle the type attribute
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);
        
        // Toggle the eye icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
});
</script>
</body>
</html>