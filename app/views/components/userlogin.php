<?php
    require_once APPROOT . '/helpers/flash_helper.php';
?>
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


        .flash-message-container {
        position: fixed;
        top: 70px; /* Adjust based on your navbar height */
        right: 20px;
        width: 300px; /* Smaller width */
        max-width: 90%;
        z-index: 1000;
    }
    
    .alert {
        padding: 12px 15px;
        margin: 0;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        position: relative;
        animation: slideIn 0.5s ease-out forwards;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .alert-success {
        background-color: #1e3932;
        color: #ffffff;
        border-left: 5px solid #4CAF50;
    }
    
    .alert-success::before {
        content: '✓';
        font-size: 16px;
        margin-right: 10px;
        color: #4CAF50;
    }
    
    @keyframes slideIn {
        0% {
            transform: translateX(100%);
            opacity: 0;
        }
        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    /* Close button for flash message */
    .close-flash {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #ffffff;
        font-size: 18px;
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    
    .close-flash:hover {
        opacity: 1;
    }

    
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
    background-color:rgb(25, 25, 25);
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
.error-message {
        color: #ff0000;
    }
    
    .error-message p {
        color: #ff0000;
        font-weight: 500;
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
</style>
</head>

<body>



<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
</div>     
<div class="flash-message-container" style="<?php echo !isset($_SESSION['flash_messages']['register_success']) ? 'display: none;' : ''; ?>">
    <?php flash('register_success'); ?>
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

                <div class="error-message" style="color: #ff0000;">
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

    const loginForm = document.querySelector('form');
    loginForm.addEventListener('submit', function(event) {
        const email = document.querySelector('input[name="email"]').value.trim();
        const password = document.querySelector('input[name="password"]').value.trim();

        if (!email || !password) {
            event.preventDefault();
            // Instead of alert, show our custom popup
            const popupMsg = document.getElementById('popup-message');
            popupMsg.innerHTML = '<div id="msg-flash" style="color:#ff0000; font-weight: 500;">Please enter both email and password.</div>';
            
            // Display the popup
            document.getElementById('flash-popup').style.display = 'block';
            
            // Auto close after 5 seconds
            setTimeout(function() {
                document.getElementById('flash-popup').style.display = 'none';
            }, 5000);
        }
    });
});


// Flash message handling
document.addEventListener('DOMContentLoaded', function() {
    const flashMessageContainer = document.querySelector('.flash-message-container');
    const flashMessage = document.querySelector('.alert');
    
    // Only process if a flash message exists
    if (flashMessage) {
        // Show the container
        flashMessageContainer.style.display = 'block';
        
        // Add close button to flash message
        const closeButton = document.createElement('span');
        closeButton.innerHTML = '&times;';
        closeButton.className = 'close-flash';
        flashMessage.appendChild(closeButton);
        
        // Auto-dismiss after 5 seconds
        const autoDismissTimeout = setTimeout(function() {
            dismissFlashMessage(flashMessage);
        }, 15000);
        
        // Manual dismiss on click
        closeButton.addEventListener('click', function() {
            clearTimeout(autoDismissTimeout);
            dismissFlashMessage(flashMessage);
        });
    }
    
    function dismissFlashMessage(element) {
        element.style.opacity = '0';
        element.style.transform = 'translateY(-20px)';
        element.style.transition = 'opacity 0.5s, transform 0.5s';
        
        setTimeout(function() {
            if (element.parentNode) {
                element.parentNode.removeChild(element);
                // Hide the container after removing the message
                flashMessageContainer.style.display = 'none';
            }
        }, 500);
    }
});


    </script>
    <!-- <script src="/GPA-FrontEnd/public/js/components/userlogin.js"></script> -->
</body>
</html>