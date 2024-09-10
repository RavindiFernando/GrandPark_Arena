// Function to load the navbar and set the user role
function loadNavbar() {
    // Get user role from localStorage
    const userRole = localStorage.getItem('userRole') || 'GuestUser';

    console.log('User Role:', userRole); // Debugging

    // Fetch the navbar HTML and inject it into the page
    fetch('../../../../../../app/views/components/navbar/navbar.html')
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
            <li><a href="/sessions">SESSIONS</a></li>
            <li><a href="/tournaments">TOURNAMENTS</a></li>
            <li><a href="/academy">ACADEMY</a></li>
            <li><a href="/events">EVENTS</a></li>
        `;

        navbarActions.innerHTML = `
            <a href="/"><i class="fas fa-home"></i></a>
            <a href="/notifications"><i class="fas fa-bell"></i></a>
            <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>
        `;

        // Hide secondary links for manager or admin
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

        // Hide secondary links for guest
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
            <a href="/notifications"><i class="fa-solid fa-bell"></i></a>
            <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>
        `;

        navbarSecondaryLinks.innerHTML = `
            <li><a href="/sessions">SESSIONS</a></li>
            <li><a href="/tournaments">TOURNAMENTS</a></li>
            <li><a href="/academy">ACADEMY</a></li>
            <li><a href="/events">EVENTS</a></li>
        `;

        // Show secondary links for registered users
        document.getElementById('secondary-navbar').style.display = 'block';
    }
}

// Call the function to load the navbar when the document is ready
document.addEventListener('DOMContentLoaded', loadNavbar);
