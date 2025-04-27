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
            <span class="brand-name">Grand Park Arena</span>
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
        var userRole = "<?php echo isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'guest'; ?>";

        function setNavbar(userRole) {
            const navbarActions = document.getElementById('navbar-actions');
            const navbarLinks = document.getElementById('navbar-links');
            const navbarSecondaryLinks = document.getElementById('navbar-secondary-links');
            const sideNavbar = document.getElementById('side-navbar');

            navbarActions.innerHTML = '';
            navbarLinks.innerHTML = '';
            navbarSecondaryLinks.innerHTML = '';

            if (userRole === 'Manager') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/pages/managerdashboard"><i class="fas fa-th-large"></i></a>
                    <a href="/Gpa-frontend/pages/managenotifications"><i class="fas fa-flag"></i></a>
                    <a href="/Gpa-frontend/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `

                    

                    <li>
                        <a>
                            <i class="fas fa-graduation-cap"></i>
                            <span class="navbar-text">Academy</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/inventory"> <span class="navbar-text">→Academy Inventory</span></a></li>
                            <li><a href="/Gpa-frontend/pages/manageracschedule"> <span class="navbar-text">→Academy Schedule</span></a></li>
                            <li><a href="/Gpa-frontend/pages/paymenthistory"> <span class="navbar-text">→Payments</span></a></li>
                            <li><a href="/Gpa-frontend/pages/managerorderhistory"> <span class="navbar-text">→Order History</span></a></li>
                           <li><a href="/GPA-FrontEnd/coachAllocation"> <span class="navbar-text">→Coach Allocation</span></a></li>

                        </ul>
                    </li>
                    <li>
                        <a >
                            <i class="fas fa-baseball-ball"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/managerSessions"> <span class="navbar-text">→ View Sessions</span></a></li>
                            <li><a href="/Gpa-frontend/coaches"> <span class="navbar-text">→ Manage Coaches</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a>
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/pages/createTournament"><span class="navbar-text">→ Create Tournaments</span></a></li>
                            <li><a href="/Gpa-frontend/pages/Table_scheduleMatch"><span class="navbar-text">→ Manage Tournaments</span></a></li>
                            <li><a href="/Gpa-frontend/ManagerTeam"> <span class="navbar-text">→ Manage Team Requests</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a >
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Outdoor Reservations</span>
                        </a>
                        <ul>
                            <li><a href="/GPA-frontEnd/ManagerEvent"></i> <span class="navbar-text">→View Reservation</span></a></li>
                            <li><a href="/GPA-frontEnd/ManagerEvent/managingvent"></i> <span class="navbar-text">→Refund</span></a></li>
                            <li><a href="/GPA-frontEnd/ManagerEvent/manualPayment"></i> <span class="navbar-text">→Manual Payment</span></a></li>
                        </ul>
                    </li>
                    
                    <li>
                        <a href="/GPA-frontEnd/Pages/reportGeneration">
                            <i class="fas fa-chart-line"></i>
                            <span class="navbar-text">Reports</span>
                        </a>
                    </li>
                    <li>
                        <a href="/GPA-frontEnd/ManageSchedule">
                            <i class="fas fa-calendar-alt"></i>
                            <span class="navbar-text">Manage Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Gpa-frontend/Pages/manageUsersManager">
                            <i class="fas fa-address-book"></i>
                            <span class="navbar-text">View Users</span>
                        </a>
                    </li>
                `;
            } else if (userRole === 'Admin') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/Pages/admindashboard"><i class="fas fa-th-large"></i></a>
                    <a href="/Gpa-frontend/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
            
                    
                    <li>
                        <a href="/Gpa-frontend/Admin/approveAcademyPlayers">
                            <i class="fas fa-users-cog"></i>
                            <span class="navbar-text">Player Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Gpa-frontend/Pages/manageUsers">
                            <i class="fas fa-address-book"></i>
                            <span class="navbar-text">Manage Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Gpa-frontend/Admin/addManagers">
                            <i class="fas fa-user-plus"></i>
                            <span class="navbar-text">Manager Creation</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Gpa-frontend/venueManagement">
                            <i class="fas fa-building"></i>
                            <span class="navbar-text">Venue Management</span>
                        </a>
                    </li>

                                        <li>
                        <a href="/Gpa-frontend/pages/HourlyRateManagement">
                            <i class="fas fa-building"></i>
                            <span class="navbar-text">Outdoor Booking Rate</span>
                        </a>
                    </li>
                `;
            } else if (userRole === 'Academy-Player') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/pages/academyplayerdashboard"><i class="fas fa-th-large"></i></a>
                    <a href="<?php echo URLROOT; ?>/Academyplayers/profile"><i class="fas fa-user"></i></a>
                    <a href="/Gpa-frontend/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
                    <li>
                        <a>
                            <i class="fas fa-graduation-cap"></i>
                            <span class="navbar-text">Academy</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/pages/academyschedule"> <span class="navbar-text">→Academy Schedule</span></a></li>
                            <li><a href="/Gpa-frontend/pages/payfee"> <span class="navbar-text">→Pay Fees</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a>
                            <i class="fas fa-baseball-ball"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/netBooking"><span class="navbar-text">→ Book a Net</span></a></li>
                            <li><a href="/Gpa-frontend/privateCoaching"> <span class="navbar-text">→ Book a Coach</span></a></li>
                            <li><a href="/Gpa-frontend/coaches"> <span class="navbar-text">→ View Coaches</span></a></li>
                            <li><a href="/Gpa-frontend/playerSessions"><span class="navbar-text">→ View Sessions</span></a></li>
                            
                        </ul>
                    </li>
                    <li>
                        <a>
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/team"><span class="navbar-text">→ Register a Team</span></a></li>
                            <li><a href="/Gpa-frontend/pages/pastTournamentsAndMatches"><span class="navbar-text">→ View Past Tournaments</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a>
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Outdoor Reservation</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/EventController/bookingevent"><span class="navbar-text">→ Make a Booking</span></a></li>
                            <li><a href="/Gpa-frontend/EventController/Bookinghistory"><span class="navbar-text">→View Bookings </span></a></li>
                        </ul>
                    </li>

                   <li><a><i class="fas fa-store"></i> <span class="navbar-text">GPA Store</span></a>
                    <ul>
                            <li><a href="/Gpa-frontend/pages/academystore"><span class="navbar-text">→ View Store</span></a></li>
                            <li><a href="/Gpa-frontend/Cart"> <span class="navbar-text">→ View Cart</span></a></li>
                            <li><a href="/Gpa-frontend/orderhistory"> <span class="navbar-text">→ Order History</span></a></li>
                    </ul>
                    </li>
                
                    <li><a href="/Gpa-frontend/chat"> <i class="fas fa-comments"></i><span class="navbar-text"> Chat with Coach</span></a></li>
                `;
            } else if (userRole === 'General-Player') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/pages/generalplayerdashboard"><i class="fas fa-th-large"></i></a>
                    <a href="<?php echo URLROOT; ?>/players/profile"><i class="fas fa-user"></i></a>
                    <a href="/Gpa-frontend/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>
                `;
                navbarSecondaryLinks.innerHTML = `
               
                    <li>
                        <a>
                            <i class="fas fa-baseball-ball"></i>
                            <span class="navbar-text">Private Sessions</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/netBooking"><span class="navbar-text">→ Book a Net</span></a></li>
                            <li><a href="/Gpa-frontend/privateCoaching"> <span class="navbar-text">→ Book a Coach</span></a></li>
                            <li><a href="/Gpa-frontend/coaches"> <span class="navbar-text">→ View Coaches</span></a></li>
                            <li><a href="/Gpa-frontend/playerSessions"><span class="navbar-text">→ View Sessions</span></a></li>
                            <li><a href="/Gpa-frontend/chat"><span class="navbar-text">→ Chat with Coach</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a >
                            <i class="fas fa-trophy"></i>
                            <span class="navbar-text">Tournaments</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/team"><span class="navbar-text">→ Register a Team</span></a></li>
                            <li><a href="/Gpa-frontend/pages/pastTournamentsAndMatches"><span class="navbar-text">→ View Past Tournaments</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a>
                            <i class="fas fa-calendar"></i>
                            <span class="navbar-text">Outdoor Reservation</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/EventController/bookingevent"><span class="navbar-text">→ Make a Booking</span></a></li>
                            <li><a href="/Gpa-frontend/EventController/Bookinghistory"><span class="navbar-text">→View Bookings</span></a></li>
                        </ul>
                    </li>
                     <li>
                        <a>
                            <i class="fas fa-store"></i>
                            <span class="navbar-text">GPA store</span>
                        </a>
                        <ul>
                            <li><a href="/Gpa-frontend/pages/academystore"><span class="navbar-text">→View Store</span></a></li>
                            <li><a href="/Gpa-frontend/orderhistory"> <span class="navbar-text">→ Order History</span></a></li>
                        </ul>
                    </li>
                `;
            } else if (userRole === 'guest') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/users"><i class="fas fa-user-plus"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-in-alt"></i></a>`;
                navbarLinks.innerHTML = `
                    <a href="/GPA-FrontEnd"><i class="fas fa-home"></i> Home</a>
                    <a href="/GPA-FrontEnd/pages/aboutus"><i class="fas fa-info-circle"></i> About Us</a>
                    <a href="/GPA-FrontEnd/pages/contactus"><i class="fas fa-phone"></i> Contact Us</a>
                    `;

                sideNavbar.style.display = 'none';

            } else if (userRole === 'Coach') {
                navbarActions.innerHTML = `
                    <a href="/Gpa-frontend/pages/coachdashboard"><i class="fas fa-th-large"></i></a>

                     <a href="<?php echo URLROOT; ?>/Coaching/profile"><i class="fas fa-user"></i></a>
                    <a href="/GPA-FrontEnd/pages/notifications"><i class="fas fa-bell"></i></a>
                    <a href="/Gpa-frontend/users/logout"><i class="fas fa-sign-out-alt"></i></a>`;

                navbarSecondaryLinks.innerHTML = `
                    
                    
                    <li>
                        <a href="/Gpa-frontend/coachSessions">
                            <i class="fas fa-users-cog"></i>
                            <span class="navbar-text">Manage Sessions</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Gpa-frontend/coachAvailability">
                            <i class="fas fa-calendar-check"></i>
                            <span class="navbar-text">Update Availability</span>
                        </a>
                    </li>
                    <li><a href="/Gpa-frontend/chat"><i class="fas fa-comments"></i><span class="navbar-text">Chat with Player</span></a></li>
                    <li><a href="/Gpa-frontend/pages/agecategory"><i class="fas fa-user-friends"></i><span class="navbar-text">Academy sessions</span></a></li>
                `;

                /* sideNavbar.style.display = 'none'; */
            }
        }
        //Call the function to set the navbar when the document is ready
        document.addEventListener('DOMContentLoaded', function() {
            setNavbar(userRole); // Set navbar based on the role
        });

        /* document.addEventListener('DOMContentLoaded', function() {
    // Get the current page URL
    const currentPage = window.location.pathname;
    
    // Select all navigation links
    const navLinks = document.querySelectorAll('.navbar__links a');
    
    // Loop through each link and check if its href matches the current page
    navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        
        // If the link path matches the current page or
        // if we're on the homepage and the link is to the homepage
        if (linkPath === currentPage || 
            (currentPage === '/' && linkPath.endsWith('index.html'))) {
            link.classList.add('active');
        }
    });
    
    // Do the same for sidebar links
    const sidebarLinks = document.querySelectorAll('.side-navbar a');
    sidebarLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (linkPath === currentPage || 
            (currentPage === '/' && linkPath.endsWith('index.html'))) {
            link.classList.add('active');
        }
    });
    
    // Now also check for action icons in the navbar__actions section
    const actionLinks = document.querySelectorAll('.navbar__actions a');
    actionLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (linkPath === currentPage || 
            (currentPage === '/' && linkPath.endsWith('index.html'))) {
            link.classList.add('active');
        }
    });
}); */
    </script>

</body>

</html>