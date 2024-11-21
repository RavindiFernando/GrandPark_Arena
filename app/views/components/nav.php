<?php
// Start the session at the very beginning
//session_start();
// Assuming you want to handle user roles dynamically
//$userRole = isset($_SESSION['userRole']) ? $_SESSION['userRole'] : 'guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- External CSS -->
    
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
    <div id="side-navbar" class="side-navbar">
        <ul id="navbar-secondary-links" class="navbar__secondary-links">
            <!-- Links for specific user roles will go here -->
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
            const secondaryNavbar = document.getElementById('secondary-navbar');

            navbarLinks.innerHTML = '';
            navbarActions.innerHTML = '';
            navbarSecondaryLinks.innerHTML = '';

            // Navbar content for roles
            if (userRole === 'manager') {
                navbarActions.innerHTML = `
                    <a href="/"><i class="fas fa-th-large"></i></a>
                    <a href="/notices"><i class="fas fa-flag"></i></a>
                    <a href="/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>`;
                navbarSecondaryLinks.innerHTML = `
                <ul>
                    <li><a href="/academy">Academy</a></li>
                    <ul>
                        <li><a href="/academyStore">Academy Store</a></li>
                        <li><a href="/academyStore">Academy Schedule</a></li>
                        <li><a href="/sessions">Pay Fees</a></li>
                    </ul>
                    <li><a href="/sessions">Private Sessions</a></li>
                    <ul>
                        <li><a href="/academyStore">View Sessions</a></li>
                        <li><a href="/academyStore">Payments</a></li>
                        <li><a href="/sessions">Coaches</a></li>
                    </ul>
                    <li><a href="/tournaments">Tournaments</a></li>
                    <ul>
                        <li><a href="/academyStore">Schedule Matches</a></li>
                        <li><a href="/academyStore">Manage Tournaments</a></li>
                        <li><a href="/sessions">Manage Team Requests</a></li>
                    </ul>
                    <li><a href="/events">Events</a></li>
                    <ul>
                        <li><a href="/academyStore">Manage Requests</a></li>
                        <li><a href="/academyStore">View Events</a></li>
                    </ul>
                    <li><a href="/calendar">Calendar</a></li>
                    <li><a href="/reports">Reports</a></li>
                </ul>
                `;
                
                secondaryNavbar.style.display = 'block';

            } else if (userRole === 'admin') {
                navbarActions.innerHTML = `
                    <a href="/"><i class="fas fa-th-large"></i></a>
                    <a href="/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>`;
                    sidebar.innerHTML += `
            <li><a href="/GPA-FrontEnd/dashboard"><i class="fas fa-chart-line"></i><span class="nav-text">Dashboard</span></a></li>
            <li><a href="/GPA-FrontEnd/manage-users"><i class="fas fa-users"></i><span class="nav-text">Manage Users</span></a></li>
            <li><a href="/GPA-FrontEnd/reports"><i class="fas fa-file-alt"></i><span class="nav-text">Reports</span></a></li>
        `;

            } else if (userRole === 'guest') {
                navbarLinks.innerHTML = `
                    <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="/about"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="/contact"><i class="fas fa-phone"></i> Contact Us</a></li>
                    <li><a href="/gallery"><i class="fas fa-images"></i> Gallery</a></li>`;
                navbarActions.innerHTML = `
                    <a href="/register"><i class="fas fa-user-plus"></i></a>
                    <a href="/login"><i class="fas fa-sign-in-alt"></i></a>`;
                secondaryNavbar.style.display = 'none';

            } else if (userRole === 'academy-player') {
                navbarActions.innerHTML = `
                    <a href="/profile"><i class="fas fa-user"></i></a>
                    <a href="/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>`;
                navbarSecondaryLinks.innerHTML = `
                    <ul>
                    <li><a href="/academy">Academy</a></li>
                    <ul>
                        <li><a href="/academyStore">Academy Store</a></li>
                        <li><a href="/academyStore">Academy Schedule</a></li>
                        <li><a href="/sessions">Pay Fees</a></li>
                    </ul>
                    <li><a href="/sessions">Private Sessions</a></li>
                    <ul>
                        <li><a href="/academyStore">Book a net</a></li>
                        <li><a href="/academyStore">Book a coach</a></li>
                        <li><a href="/sessions">View Sessions</a></li>
                    </ul>
                    <li><a href="/tournaments">Tournaments</a></li>
                    <ul>
                        <li><a href="/academyStore">Register a team</a></li>
                        <li><a href="/academyStore">View Past Tournaments</a></li>
                    </ul>
                    <li><a href="/events">Events</a></li>
                    <ul>
                        <li><a href="/academyStore">Make a booking</a></li>
                        <li><a href="/academyStore">Booking History</a></li>
                    </ul>
                </ul>`;
                secondaryNavbar.style.display = 'block';
            }
            } else if (userRole === 'general-player') {
                navbarActions.innerHTML = `
                    <a href="/profile"><i class="fas fa-user"></i></a>
                    <a href="/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>`;
                    navbarSecondaryLinks.innerHTML = `
                    <ul>
                    <li><a href="/sessions">Private Sessions</a></li>
                    <ul>
                        <li><a href="/academyStore">Book a net</a></li>
                        <li><a href="/academyStore">Book a coach</a></li>
                        <li><a href="/sessions">View Sessions</a></li>
                    </ul>
                    <li><a href="/tournaments">Tournaments</a></li>
                    <ul>
                        <li><a href="/academyStore">Register a team</a></li>
                        <li><a href="/academyStore">View Past Tournaments</a></li>
                    </ul>
                    <li><a href="/events">Events</a></li>
                    <ul>
                        <li><a href="/academyStore">Make a booking</a></li>
                        <li><a href="/academyStore">Booking History</a></li>
                    </ul>
                </ul>`;
                secondaryNavbar.style.display = 'block';
            }
        
        

        // Call the function to set the navbar when the document is ready
        document.addEventListener('DOMContentLoaded', function() {
            setNavbar(userRole); // Set navbar based on the role
        });
    </script>

</body>
</html>