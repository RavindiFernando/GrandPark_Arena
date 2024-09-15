<html>
    <head>
        <title><?php echo SITENAME;?></title>
    </head>
    <body>
    <div class="form-contaier">
        <div class="form-header">
            <center><h1>User Login</h1></center>
                <p><b>Please fill the correct credentials to login .< /b></p>
        </div>
        <form action="" method="POST">
            <!-- email -->
            <div class="form-input-title">Email</div>
            <input type="text" name="email" id="email" class="email" value="<?php echo $data['email']; ?>">
            <span class="form-invalid">value="<?php echo $data['email_err']; ?>"</span>

            <!-- password -->
            <div class="form-input-title">Password</div>
            <input type="password" name="password" id="password" class="password" value="<?php echo $data['password' ]; ?>">
            <span class="form-invalid"> value="<?php echo $data['password_err']; ?>"</span>

            <br>
            <input type="submit" value="Login" class="form-btn">
        </form>
    </div>
    </body>
</html> 