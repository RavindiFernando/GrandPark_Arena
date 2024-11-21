<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/1c1508aefb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <title>GrandParkArena</title>
    <link href="/GPA-FrontEnd/public/css/components/playerregistration.css" rel="stylesheet">
</head>

<body>
    <div class="lg-container">
        <div class="left-c">
            <div class="header">GrandParkArena</div>
            <div class="lg-link">
                <span class="lg-i active" id="sgi">Academy Player</span>
                <span class="lg-i" id="lgi">General Player</span>
            </div>
            <div class="content">
                <!-- Academy Player Form -->
                <form class="signup-container" id="sign_up" method="POST" action="/PlayerController/registerAcademyPlayer">
                    <div class="input-icon">
                        <input class="input-i" type="text" name="first_name" required placeholder="First Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="last_name" required placeholder="Last Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="date" name="date_of_birth" required placeholder="Date of Birth">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="gender" required placeholder="Gender">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="tel" name="contact_number" required placeholder="Contact Number">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="email" name="email" required placeholder="Enter email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="parent_name" required placeholder="Parent Name">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="medical_issue" placeholder="Medical Issue (if any)">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="age_category" required placeholder="Age Category">
                        <i class="fas fa-child"></i>
                    </div>
                    <button type="submit" name="signup" style="color: white;">Register</button>
                    <span class="sg-b" style="color: white;">Already have an account? <a href="" id="lga">LogIn</a></span>
                </form>

                <!-- General Player Form -->
                <form class="login-container" id="login" method="POST" action="/PlayerController/registerGeneralPlayer">
                    <div class="input-icon">
                        <input class="input-i" type="text" name="first_name" required placeholder="First Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="last_name" required placeholder="Last Name">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="date" name="date_of_birth" required placeholder="Date of Birth">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="text" name="gender" required placeholder="Gender">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="input-icon">
                        <input class="input-i" type="tel" name="contact_number" required placeholder="Contact Number">
                        <i class="fas fa-phone"></i>
                    </div>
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
                    <button type="submit" name="login" style="color: white;">Register</button>
                    <span style="color: white;">Already have an account? <a href="" id="sga">LogIn</a></span>
                </form>
            </div>
        </div>
        <div class="right-c">
            <div class="content active" id="sign-up">
                <h1>Want to book your own nets and play sessions with your mates?</h1>
                <button class="right-btn" id="sgbt1">Click Here</button>
            </div>
            <div class="content" id="sign-in">
                <h1>Want to be a part of our academy and learn something new?</h1>
                <button class="right-btn" id="lgbt1">Click Here</button>
            </div>
        </div>
    </div>

    <script src="/GPA-FrontEnd/public/js/components/playerregistration.js"></script>
</body>

</html>
