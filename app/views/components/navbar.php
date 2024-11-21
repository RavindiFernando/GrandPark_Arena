<?php
// Start the session at the very beginning
//session_start();
// Assuming you want to handle user roles dynamically
$userRole = isset($_SESSION['userRole']) ? $_SESSION['userRole'] : 'registered-user';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>

    <!-- External CSS -->
    <style>
        /* Navbar Styles */
        #navbar {
            background-color: #000000;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 50px;
            max-width: 100%;
            margin: 0 auto;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #d32f2f;
            font-family: 'Poppins', sans-serif;
        }

        .navbar__logo img {
            max-width: 130px;
            margin-left: 20px;
            margin-top: 15px;
        }

        .navbar__links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 40px;
            font-size: 14px;
        }

        .navbar__links li {
            margin: 0 15px;
            font-weight: 520;
            position: relative;
        }

        .navbar__links a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .navbar__links a:hover {
            color: #ffffff;
        }

        .navbar__links li::after {
            content: '';
            display: block;
            width: 0;
            height: 2px;
            background: #d32f2f;
            transition: width 0.3s;
            position: absolute;
            bottom: -5px;
            left: 0;
        }

        .navbar__links li:hover::after {
            width: 100%;
        }

        .navbar__actions {
            display: flex;
            align-items: center;
            margin-right: 60px;
            gap: 20px;
        }

        .navbar__actions i {    /*change */
            font-size: 18px;
            color: #fff ;
            /* Forces white color on icons */
            cursor: pointer;
            transition: color 0.3s;
        }

        .navbar_actions i,
        .navbar_actions button {
            font-size: 18px;
            color: #fff;
            cursor: pointer;
            transition: color 0.3s;
        }

        .navbar_actions i:hover,
        .navbar_actions button:hover {
            color: #d32f2f;
        }

        .secondary-navbar {
            background-color: #0000009a;
            padding: 10px 0;
            height: 12px;
        }

        #navbar-secondary-links {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 0;
            padding: 0;
            font-size: 13px;
            gap: 220px;
        }

        #navbar-secondary-links li {
            margin: 0 20px;
            color: #fffdfd;
            font-weight: 500;
            cursor: pointer;
        }

        #navbar-secondary-links a {
            color: #fffdfd;
            text-decoration: none;
            transition: color 0.3s;
        }

        #navbar-secondary-links a:hover {
            color: #d32f2f;
        }
    </style>
</head>

<body>

    <!-- Navbar HTML -->
    <nav id="navbar">
        <div class="navbar__logo">
            <img src="/GPA-FrontEnd/public/images/logo.png" alt="GPA Cricket Logo">
        </div>
        <ul id="navbar-links" class="navbar__links">
            <!-- Links will be inserted here based on the user role -->
        </ul>
        <div id="navbar-actions" class="navbar__actions">
            <!-- Actions will be inserted here based on the user role -->
        </div>
    </nav>

    <!-- New section for secondary navigation links -->
    <div id="secondary-navbar" class="secondary-navbar">
        <ul id="navbar-secondary-links" class="navbar__secondary-links">
            <!-- Secondary Links for registered users -->
        </ul>
    </div>

    <!-- Inline JavaScript -->
    <script>
        // Retrieve user role from localStorage
        const userRole = localStorage.getItem('userRole') || 'guest'; // Default to 'guest' if not set

        // Function to set the navbar links based on the user role
        function setNavbar(userRole) {
            const navbarLinks = document.getElementById('navbar-links');
            const navbarActions = document.getElementById('navbar-actions');
            const navbarSecondaryLinks = document.getElementById('navbar-secondary-links');

            navbarLinks.innerHTML = '';
            navbarActions.innerHTML = '';
            navbarSecondaryLinks.innerHTML = '';

            if (userRole === 'manager' || userRole === 'admin') {
                navbarLinks.innerHTML = `
                <li><a href="/sessions">SESSIONS</a></li>
                <li><a href="/tournaments">TOURNAMENTS</a></li>
                <li><a href="<?php echo URLROOT; ?>/pages/managerhome">ACADEMY</a></li>
                <li><a href="/events">EVENTS</a></li>
            `;

                navbarActions.innerHTML = `
                <a href="/"><i class="fas fa-home"></i></a>
                <a href="/notifications"><i class="fas fa-bell"></i></a>
                <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>
            `;

                document.getElementById('secondary-navbar').style.display = 'none';

            } else if (userRole === 'guest') {
                navbarLinks.innerHTML = `
                <li><a href="/"><i class="fas fa-home"></i> HOME</a></li>
                <li><a href="/about"><i class="fas fa-info-circle"></i> ABOUT US</a></li>
                <li><a href="/contact"><i class="fas fa-phone"></i> CONTACT US</a></li>
                <li><a href="/faq"><i class="fas fa-question-circle"></i> FAQ</a></li>
                <li><a href="/gallery"><i class="fas fa-images"></i> GALLERY</a></li>
            `;

                navbarActions.innerHTML = `
                <a href="/register"><i class="fas fa-user-plus"></i></a>
                <a href="/login"><i class="fas fa-sign-in-alt"></i></a>
            `;

                document.getElementById('secondary-navbar').style.display = 'none';

            } else { // Registered users
                navbarLinks.innerHTML = `
                <li><a href="/"><i class="fas fa-home"></i> HOME</a></li>
                <li><a href="/about"><i class="fas fa-info-circle"></i> ABOUT US</a></li>
                <li><a href="/contact"><i class="fas fa-phone"></i> CONTACT US</a></li>
                <li><a href="/faq"><i class="fas fa-question-circle"></i> FAQ</a></li>
                <li><a href="/gallery"><i class="fas fa-images"></i> GALLERY</a></li>
            `;

                navbarActions.innerHTML = `
                <a href="/profile"><i class="fas fa-user"></i></a>
                <a href="/notifications"><i class="fas fa-bell"></i></a>
                <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>
            `;

                navbarSecondaryLinks.innerHTML = `
                <li><a href="/sessions">SESSIONS</a></li>
                <li><a href="/tournaments">TOURNAMENTS</a></li>
                <li><a href="/academy">ACADEMY</a></li>
                <li><a href="/events">EVENTS</a></li>
            `;

                document.getElementById('secondary-navbar').style.display = 'block';
            }
        }

        // Call the function to set the navbar when the document is ready
        document.addEventListener('DOMContentLoaded', function() {
            setNavbar(userRole); // Set navbar based on the role
        });
    </script>


</body>

</html>