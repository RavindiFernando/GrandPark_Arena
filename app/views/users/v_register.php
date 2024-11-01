<html >
<head>

    <title>register form</title>
</head>
<body>


<div class="form-contaier">
        <div class="form-header">
            <center><h1>User Sign Up</h1></center>
                <p><b>Please fill the correct credentials to Signup .</b></p>
        </div>
        <form action="<?php echo URLROOT?>/Users/register" method="POST">

        <div class="form-input-title">Name</div>
            <input type="text" name="name" id="name" class="name" value=" <?php echo $data['name']; ?>">
            <span class="form-invalid"><?php echo $data['name_err']; ?></span>
           
            <div class="form-input-title">Email</div>
            <input type="text" name="email" id="email" class="email" value=" <?php echo $data['email']; ?>">
            <span class="form-invalid"><?php echo $data['email_err']; ?></span>

           
            <div class="form-input-title">Password</div>
            <input type="password" name="password" id="password" class="password" value="<?php echo $data['password' ]; ?>">
            <span class="form-invalid"><?php echo $data['password_err']; ?></span>

            <div class="form-input-title">Confirm Password</div>
            <input type="password" name="confirm_password" id="confirm_password" class="confirm_password" value="<?php echo $data['confirm_password' ]; ?>">
            <span class="form-invalid"><?php echo $data['confirm_password_err']; ?></span>
            <br>
            <input type="submit" value="Register" class="form-btn">
        </form>
    </div>
</body>
</html>