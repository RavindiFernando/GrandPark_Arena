<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - GrandParkArena</title>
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

        .error-message {
            color: #ff4040;
            margin-bottom: 15px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color:rgb(148, 0, 0);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 15px;
        }

        button:hover {
            background-color:rgb(192, 4, 4);
        }

        .btn-light {
            background-color: #444;
            color: white;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            padding: 12px;
            border-radius: 5px;
            width: 100%;
        }

        .btn-light:hover {
            background-color: #555;
        }

        .row {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .col {
            flex: 1;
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
        <img src="/GPA-FrontEnd/public/images/components/image.png" alt="Forgot Password Illustration">
    </div>
    
    <!-- Right Section with Form -->
    <div class="right-section">
        <form method="POST" action="<?php echo URLROOT; ?>/users/forgotPassword">
            <h2>Forgot Your Password?</h2>
            <p>Please enter your email address to reset your password</p>

            <div class="input-icon">
                <input type="email" name="email" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>" placeholder="Enter your email">
                <i class="fas fa-envelope"></i>
            </div>

            <div class="error-message">
                <?php if (isset($data['email_err']) && !empty($data['email_err'])): ?>
                    <p><span class="asterisk">*</span> <?php echo $data['email_err']; ?></p>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col">
                    <button type="submit">Send Reset Link</button>
                </div>
                <div class="col">
                    <a href="<?php echo URLROOT; ?>/users/login" class="btn-light">Back to Login</a>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>