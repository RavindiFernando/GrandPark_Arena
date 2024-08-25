// Function to load the navbar and set the user role
function loadNavbar() {
    // Get user role from localStorage
    const userRole = localStorage.getItem('userRole') || 'GuestUser';

    console.log('User Role:', userRole); // Debugging

    // Fetch the navbar HTML and inject it into the page
    fetch('../../../components/navbar/navbar.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('navbar-container').innerHTML = data;
            setNavbar(userRole); // Set the navbar based on the user role
        })
        .catch(error => console.error('Error loading navbar:', error));
}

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
            <li>SESSIONS</li>
            <li>TOURNAMENTS</li>
            <li>ACADEMY</li>
            <li>EVENTS</li>
        `;

        navbarActions.innerHTML = `
            <i class="fas fa-home"></i>
            <i class="fas fa-bell"></i>
            <i class="fas fa-sign-out-alt"></i>
        `;

        // Hide secondary links for manager or admin
        document.getElementById('secondary-navbar').style.display = 'none';
        
    } else if (userRole === 'guest') {
        navbarLinks.innerHTML = `
            <li><i class="fas fa-home"></i> HOME</li>
            <li><i class="fas fa-info-circle"></i> ABOUT US</li>
            <li><i class="fas fa-phone"></i> CONTACT US</li>
            <li><i class="fas fa-question-circle"></i> FAQ</li>
            <li><i class="fas fa-images"></i> GALLERY</li>
        `;

        navbarActions.innerHTML = `
            <i class="fas fa-user-plus"></i>
            <i class="fas fa-sign-in-alt"></i>
        `;

        // Hide secondary links for guest
        document.getElementById('secondary-navbar').style.display = 'none';

    } else { // Registered users
        navbarLinks.innerHTML = `
            <li><i class="fas fa-home"></i> HOME</li>
            <li><i class="fas fa-info-circle"></i> ABOUT US</li>
            <li><i class="fas fa-phone"></i> CONTACT US</li>
            <li><i class="fas fa-question-circle"></i> FAQ</li>
            <li><i class="fas fa-images"></i> GALLERY</li>
        `;

        navbarActions.innerHTML = `
            <i class="fas fa-user"></i>
            <i class="fas fa-sign-out-alt"></i>
        `;

        navbarSecondaryLinks.innerHTML = `
            <li>SESSIONS</li>
            <li>TOURNAMENTS</li>
            <li>ACADEMY</li>
            <li>EVENTS</li>
        `;

        // Show secondary links for registered users
        document.getElementById('secondary-navbar').style.display = 'block';
    }
}


// Call the function to load the navbar when the document is ready
document.addEventListener('DOMContentLoaded', loadNavbar);
