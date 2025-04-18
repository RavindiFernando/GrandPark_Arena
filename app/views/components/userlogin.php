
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
            right: -20px !important;
            top: 54% !important;
            transform: translateY(-50%) !important;
            cursor: pointer !important;
            z-index: 10;
            color:rgb(169, 169, 169) !important; /* Changed to white for visibility on dark background */
        }

        .fa-lock {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color:rgb(187, 187, 187) !important; /* Changed to white for visibility on dark background */
        }

        .fa-envelope {
            color:rgb(169, 169, 169) !important; /* Changed to white for visibility on dark background */
            right: -20px !important;
        }

        /* Ensure all icons in input fields are visible */
        .input-icon i {
            color:rgb(187, 187, 187) !important; /* Changed to white for visibility on dark background */
        }

        /* Optional: Add a subtle glow effect to make icons stand out more */
        .input-icon i:hover {
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }

        /* Flash Message Popup */
.flash-popup {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6);
    animation: fadeIn 0.3s;
}

.flash-popup-content {
    background-color: #121212;
    color: #fff;
    margin: 15% auto;
    font-size: 18px;
    padding: 25px;
    border: 1px solid #999;
    width: 50%;
    max-width: 500px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(120, 120, 120, 0.3);
    position: relative;
    animation: slideIn 0.4s;
}

.close-popup {
    color: #999;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 15px;
}

.close-popup:hover {
    color: #fff;
}

#popup-message #msg-flash {
    background: none;
    border: none;
    padding: 10px 0;
    font-size: 16px;
    margin: 0;
}

/* Animations */
@keyframes fadeIn {
    from {opacity: 0}
    to {opacity: 1}
}

@keyframes slideIn {
    from {transform: translateY(-30px); opacity: 0;}
    to {transform: translateY(0); opacity: 1;}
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


        <div class="left-section">
            <img src="/GPA-FrontEnd/public/images/components/image.png" alt="Login Illustration">
        </div>
        <div class="right-section">
        
            <form method="POST" action="">
            <h2>Welcome to </br> Grand Park Arena</h2>
            <p>Please enter your credentials to access your account</p>

                <div class="input-icon">
                    <input type="email" name="email" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>" placeholder="Enter email">
                     <i class="fas fa-envelope"></i> 
                </div>

                <div class="input-icon">
                    <input type="password" name="password" placeholder="Enter password">
                    <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                    <!-- <i class="fas fa-lock"></i> -->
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
                <p class="forgotPassword"> Forgot Password? <a href="/GPA-FrontEnd/users/forgotPassword">Reset Password</a></p>
            </form>
        </div>
    </div>
    <!-- Flash Message Popup -->
    <div id="flash-popup" class="flash-popup">
        <div class="flash-popup-content">
            <span class="close-popup">&times;</span>
            <div id="popup-message">
                <?php flash('password_message'); ?>
            </div>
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
    var popup = document.getElementById('flash-popup');
    var closeBtn = document.getElementsByClassName('close-popup')[0];
    var popupMessage = document.getElementById('popup-message');
    
    // If there's a flash message, show the popup
    if (popupMessage.innerHTML.trim() !== '') {
        popup.style.display = 'block';
        
        // Auto close after 5 seconds
        setTimeout(function() {
            popup.style.display = 'none';
        }, 5000);
    }
    
    // Close on clicking X
    closeBtn.onclick = function() {
        popup.style.display = 'none';
    }
    
    // Close when clicking outside the popup
    window.onclick = function(event) {
        if (event.target == popup) {
            popup.style.display = 'none';
        }
    }
});


    </script>
    <script src="/GPA-FrontEnd/public/js/components/userlogin.js"></script>
</body>
</html>
