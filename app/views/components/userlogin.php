
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GrandParkArena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/userlogin.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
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
        <!-- Right Section with Form -->
        <div class="right-section">
            <form method="POST" action="">
                <h2>Hello Again!</h2>
                <p>Welcome back, you've been missed!</p>
                
                <div class="input-icon">
                    <input type="email" name="email" required placeholder="Enter email">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="input-icon">
                    <input type="password" name="password" required placeholder="Enter password">
                    <i class="fas fa-lock"></i>
                </div>
                
                <button type="submit" name="login">Log In</button>
                
                <?php if (isset($data['error'])): ?>
                    <p class="error"><?php echo $data['error']; ?></p>
                <?php endif; ?>
                
                <p class="register">Don't have an account? <a href="playerRegistration.php">Register</a></p>
            </form>
        </div>
    </div>
    <script src="/GPA-FrontEnd/public/js/userlogin.js"></script>
</body>
</html>
