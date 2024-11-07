<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GrandParkArena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/userlogin.css">
    <script src="https://kit.fontawesome.com/1c1508aefb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
</head>
<body>
    <div class="lg-container">
        <form method="POST" action="">
            <div class="input-icon">
                <input class="input-i" type="email" name="email" required placeholder="Enter email">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-icon">
                <input class="input-i" type="password" name="password" required placeholder="Enter password">
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit" name="login">Login</button>
            <?php if (isset($data['error'])): ?>
                <p class="error"><?php echo $data['error']; ?></p>
            <?php endif; ?>
            <span>Don't have an account? <a href="signup.php">Sign up</a></span>
        </form>
    </div>
    <script src="/GPA-FrontEnd/public/js/userlogin.js"></script>
</body>
</html>
