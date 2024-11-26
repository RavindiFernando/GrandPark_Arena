<!-- <?php
// Assuming you want to handle user roles dynamically
/* $userRole = isset($_SESSION['userRole']) ? $_SESSION['userRole'] : 'guest'; */
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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

    <!-- Sidebar Navigation -->
    <div id="side-navbar" class="side-navbar">
        <ul id="navbar-secondary-links">
            <!-- Links for specific user roles will go here -->
        </ul>
    </div>

    <script>
        const userRole = localStorage.getItem('userRole') || 'guest'; // Default to 'guest' if not set
        function setNavbar(userRole) {
            const navbarActions = document.getElementById('navbar-actions');
            const navbarLinks = document.getElementById('navbar-links');
            const navbarSecondaryLinks = document.getElementById('navbar-secondary-links');
            const sideNavbar = document.getElementById('side-navbar');

            navbarActions.innerHTML = '';
            navbarLinks.innerHTML = '';
            navbarSecondaryLinks.innerHTML = '';

            if (userRole === 'manager') {
                navbarActions.innerHTML = `
                    <a href="<?php echo URLROOT; ?>/pages/managerdashboard"><i class="fas fa-th-large"></i></a>
                    <a href="<?php echo URLROOT; ?>/pages/managenotifications"><i class="fas fa-flag"></i></a>
                    <a href="<?php echo URLROOT; ?>/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a href="/academy">
                            <i class="fas fa-graduation-cap"></i>
                            <span class="navbar-text">Academy</span>
                        </a>
                        <ul>
                            <li><a href="<?php echo URLROOT; ?>/inventory"><i class="fas fa-store"></i> <span class="navbar-text">Academy Store</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/pages/manageracschedule"><i class="fas fa-calendar-alt"></i> <span class="navbar-text">Academy Schedule</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/pages/paymenthistory"><i class="fas fa-money-bill-wave"></i> <span class="navbar-text">Payments</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/sessions">
                            <i class="fas fa-cogs"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/viewSessions"><i class="fas fa-eye"></i> <span class="navbar-text">View Sessions</span></a></li>
                            <li><a href="/payments"><i class="fas fa-credit-card"></i> <span class="navbar-text">Payments</span></a></li>
                            <li><a href="/coaches"><i class="fas fa-chalkboard-teacher"></i> <span class="navbar-text">Coaches</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/tournaments">
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="<?php echo URLROOT; ?>/pages/scheduleMatch"><i class="fas fa-calendar-check"></i> <span class="navbar-text">Schedule Matches</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/pages/updateTournamentAndMatchInfo"><i class="fas fa-cogs"></i> <span class="navbar-text">Manage Tournaments</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/ManagerTeam"><i class="fas fa-users-cog"></i> <span class="navbar-text">Manage Team Requests</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/events">
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Events</span>
                        </a>
                        <ul>
                            <li><a href=<?php echo URLROOT; ?>/ManagerEvent><i class="fas fa-eye"></i> <span class="navbar-text">View Events</span></a></li>
                            <li><a href=<?php echo URLROOT; ?>/ManagerEvent/ManageEvent><i class="fas fa-cogs"></i> <span class="navbar-text">Manage Requests</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/calendar">
                            <i class="fas fa-calendar-day"></i>
                            <span class="navbar-text">Calendar</span>
                        </a>
                    </li>
                    <li>
                        <a href="/reports">
                            <i class="fas fa-chart-line"></i>
                            <span class="navbar-text">Reports</span>
                        </a>
                    </li>
                `;
            } else if (userRole === 'admin') {
                navbarActions.innerHTML = `
                    <a href="/"><i class="fas fa-th-large"></i></a>
                    <a href="<?php echo URLROOT; ?>/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a href="/dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="navbar-text">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/manage-users">
                            <i class="fas fa-users-cog"></i>
                            <span class="navbar-text">Player Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="/reports">
                            <i class="fas fa-chart-line"></i>
                            <span class="navbar-text">Manage Gallery</span>
                        </a>
                    </li>
                `;
            } else if (userRole === 'academy-player') {
                navbarActions.innerHTML = `
                    <a href="<?php echo URLROOT; ?>pages/academyprofile"><i class="fas fa-user"></i></a>
                    <a href="<?php echo URLROOT; ?>/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a href="/academy">
                            <i class="fas fa-graduation-cap"></i>
                            <span class="navbar-text">Academy</span>
                        </a>
                        <ul>
                            <li><a href="<?php echo URLROOT; ?>/pages/academystore"><i class="fas fa-store"></i> <span class="navbar-text">Academy Store</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/pages/academyschedule"><i class="fas fa-calendar-alt"></i> <span class="navbar-text">Academy Schedule</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/pages/payfee"><i class="fas fa-money-bill-wave"></i> <span class="navbar-text">Pay Fees</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/sessions">
                            <i class="fas fa-cogs"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/pages/netBooking"><i class="fas fa-futbol"></i> <span class="navbar-text">Book a Net</span></a></li>
                            <li><a href="/Gpa-frontend/coaches"><i class="fas fa-chalkboard-teacher"></i> <span class="navbar-text">Book a Coach</span></a></li>
                            <li><a href="/Gpa-frontend/playerSessions"><i class="fas fa-eye"></i> <span class="navbar-text">View Sessions</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/tournaments">
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="/registerTeam"><i class="fas fa-users"></i> <span class="navbar-text">Register a Team</span></a></li>
                            <li><a href="/viewPastTournaments"><i class="fas fa-history"></i> <span class="navbar-text">View Past Tournaments</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/events">
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Events</span>
                        </a>
                        <ul>
                            <li><a href="<?php echo URLROOT; ?>/EventController/gonext1"><i class="fas fa-calendar-check"></i> <span class="navbar-text">Make a Booking</span></a></li>
                            <li><a href=<?php echo URLROOT; ?>/EventController/v1_index><i class="fas fa-history"></i> <span class="navbar-text">Booking History</span></a></li>
                        </ul>
                    </li>
                `;
            } else if (userRole === 'general-player') {
                navbarActions.innerHTML = `
                    <a href="<?php echo URLROOT; ?>pages/generalprofile"><i class="fas fa-user"></i></a>
                    <a href="<?php echo URLROOT; ?>/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a href="/sessions">
                            <i class="fas fa-cogs"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/pages/netBooking"><i class="fas fa-futbol"></i> <span class="navbar-text">Book a Net</span></a></li>
                            <li><a href="/Gpa-frontend/coaches"><i class="fas fa-chalkboard-teacher"></i> <span class="navbar-text">Book a Coach</span></a></li>
                            <li><a href="/Gpa-frontend/playerSessions"><i class="fas fa-eye"></i> <span class="navbar-text">View Sessions</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/tournaments">
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="/viewTournaments"><i class="fas fa-users"></i> <span class="navbar-text">Register a Team</span></a></li>
                            <li><a href="/viewTournaments"><i class="fas fa-history"></i> <span class="navbar-text">View Past Tournaments</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="/events">
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Events</span>
                        </a>
                        <ul>
                            <li><a href="<?php echo URLROOT; ?>/EventController/gonext1"><i class="fas fa-calendar-check"></i> <span class="navbar-text">Make a Booking</span></a></li>
                            <li><a href="<?php echo URLROOT; ?>/EventController/v1_index"><i class="fas fa-history"></i> <span class="navbar-text">Booking History</span></a></li>
                        </ul>
                    </li>
                `;
            } else if (userRole === 'guest') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/users"><i class="fas fa-user-plus"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-in-alt"></i></a>`;
                navbarLinks.innerHTML = `
                    <a href="/"><i class="fas fa-home"></i> Home</a>
                    <a href="<?php echo URLROOT; ?>pages/aboutus"><i class="fas fa-info-circle"></i> About Us</a>
                    <a href="<?php echo URLROOT; ?>pages/contactus"><i class="fas fa-phone"></i> Contact Us</a>
                    <a href="<?php echo URLROOT; ?>pages/gallery"><i class="fas fa-images"></i> Gallery</a>`;
                
                sideNavbar.style.display = 'none';

            } else if (userRole === 'coach') {
                navbarActions.innerHTML = `
                    <a href="/"><i class="fas fa-th-large"></i></a>

                    <a href="<?php echo URLROOT; ?>pages/coachprofile"><i class="fas fa-user"></i></a>
                    <a href="<?php echo URLROOT; ?>pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>`;

                    navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a href="/dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="navbar-text">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/manage-users">
                            <i class="fas fa-users-cog"></i>
                            <span class="navbar-text">Session Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="/manage-users">
                            <i class="fas fa-users-cog"></i>
                            <span class="navbar-text">View Sessions</span>
                        </a>
                    </li>
                    <li>
                        <a href="/reports">
                            <i class="fas fa-chart-line"></i>
                            <span class="navbar-text">Update Availability</span>
                        </a>
                    </li>
                `;
                
                sideNavbar.style.display = 'none';
    }
        }
    //Call the function to set the navbar when the document is ready
    document.addEventListener('DOMContentLoaded', function() {
        setNavbar(userRole); // Set navbar based on the role
    });

    </script>

</body>
</html>
    