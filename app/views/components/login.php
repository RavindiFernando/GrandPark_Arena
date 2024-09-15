<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/1c1508aefb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <title>GrandParkArena</title>
    <link href="../../../public/css/components/login.css" rel="stylesheet">
</head>

<body>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['signup'])) 
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);
            $confirm_password = htmlspecialchars($_POST['confirm_password']);

            if ($password === $confirm_password) {
                // Code to handle successful signup (store user in DB)
                echo "<script>alert('Sign-up successful!');</script>";
            } else {
                echo "<script>alert('Passwords do not match!');</script>";
            }
        } elseif (isset($_POST['login'])) {
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);

            // Code to handle login (validate user)
            echo "<script>alert('Login attempt!');</script>";
        }
    
    ?>
    
    <div class="lg-container">
        <div class="left-c">
            <div class="header">GrandParkArena</div>
            <div class="lg-link">
                <span class="lg-i active" id="sgi">Sign up</span>
                <span class="lg-i" id="lgi">Login</span>
            </div>
            <div class="content">
                <form class="signup-container" id="sign_up" method="POST" action="">
                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" required placeholder="Enter email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="password" name="password" required placeholder="Enter password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="password" name="confirm_password" required placeholder="Confirm password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <button type="submit" name="signup" style="color: white;">Sign up</button>
                    <span class="sg-b" style="color: white;">Already have an account ? <a href="" id="lga">Login</a></span>
                </form>

                <form class="login-container" id="login" method="POST" action="">
                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" required placeholder="Enter email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="password" name="password" required placeholder="Enter password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <span style="color: white;">Forgot your password?</span>
                    <button type="submit" name="login" style="color: white;">Login</button>
                    <span style="color: white;">Don't have an account? <a href="" id="sga">Sign up</a></span>
                </form>
            </div>
        </div>
        <div class="right-c">
           <div class="content active" id="sign-up">
             <h1>Already have an account ?</h1>
             <button class="right-btn" id="sgbt1">Login your account</button>
           </div>
           <div class="content" id="sign-in">
            <h1>Don't you have an account</h1>
            <button class="right-btn" id="lgbt1">Create account</button>
          </div>
        </div>
    </div>

    <script src="../../../public/js/components/login.js"></script>
