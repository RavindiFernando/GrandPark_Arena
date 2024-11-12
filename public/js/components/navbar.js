// Function to load the navbar and set the user role
function loadNavbar() {
    // Get user role from localStorage
    const userRole = localStorage.getItem('userRole') || 'GuestUser';

    console.log('User Role:', userRole); // Debugging

    // Fetch the navbar HTML and inject it into the page
    fetch('../../../../../../app/views/components/navbar.html')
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

    /*i add this (kavindu) */
    if (userRole === 'manager'){
        navbarLinks.innerHTML = `
        <li><a href="/sessions">SESSIONS</a></li>
        <li><a href="/tournaments">TOURNAMENTS</a></li>
        <li><a href="/academy">ACADEMY</a></li>
        <li><a href="/events">EVENTS</a></li>
    `;

    navbarActions.innerHTML = `
        <a href="/"><i class="fas fa-home"></i></a>
        <a href="#" id="notification-icon2"><i class="fas fa-bell"></i></a>
        <a href="/logout"><i class="fas fa-sign-out-alt"></i></a>
    `;

    // Hide secondary links for manager or admin
    document.getElementById('secondary-navbar').style.display = 'none';
    document.getElementById('notification-icon2').addEventListener('click', DropDown1);
    

    }
    

    else if ( userRole === 'admin') {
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

    } else { // Registered users+coach
        navbarLinks.innerHTML = `
            <li><a href="/"><i class="fas fa-home"></i> HOME</a></li>
            <li><a href="/about"><i class="fas fa-info-circle"></i> ABOUT US</a></li>
            <li><a href="/contact"><i class="fas fa-phone"></i> CONTACT US</a></li>
            <li><a href="/faq"><i class="fas fa-question-circle"></i> FAQ</a></li>
            <li><a href="/gallery"><i class="fas fa-images"></i> GALLERY</a></li>
        `;

        navbarActions.innerHTML = `
            <a href="/profile"><i class="fas fa-user"></i></a>
            <a href="#" id="notification-icon"><i class="fa-solid fa-bell"></i></a>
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
    //i add this(kavindu)
    document.getElementById('notification-icon').addEventListener('click', toggleNotificationDropdown);
    
}

//i add this(kavindu)
function toggleNotificationDropdown(event) {
    event.preventDefault();
    const dropdown = document.getElementById('notification-dropdown');
    
   
        
    if (!dropdown) {
        const newDropdown = document.createElement('div');
        newDropdown.id = 'notification-dropdown';
        newDropdown.innerHTML = `
            <ul>
                
                <li><a href="../../../views/common/notify.php" style="text-decoration: none;">View all notifications</a></li>
            </ul>
        `;
        newDropdown.style.position = 'absolute';
        newDropdown.style.top = '50px';
        newDropdown.style.right = '10px';
        newDropdown.style.backgroundColor = '#fff';
        newDropdown.style.border = '1px solid #ddd';
        newDropdown.style.padding = '10px';
        newDropdown.style.boxShadow = '0px 4px 8px rgba(0, 0, 0, 0.1)';
        newDropdown.style.borderRadius='10px';
        newDropdown.style.backgroundColor='#e0f7fa';
        
        document.body.appendChild(newDropdown);
    } else {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
}

function DropDown1(event) {
    event.preventDefault();
    const dropdown = document.getElementById('notification-dropdown');
    
   
        
    if (!dropdown) {
        const newDropdown = document.createElement('div');
        newDropdown.id = 'notification-dropdown';
        newDropdown.innerHTML = `
            <ul>
                
                <li><a href="../../../views/manager/manager_post_create.php" style="text-decoration: none;">View all notifications</a></li>
            </ul>
        `;
        newDropdown.style.position = 'absolute';
        newDropdown.style.top = '50px';
        newDropdown.style.right = '10px';
        newDropdown.style.backgroundColor = '#fff';
        newDropdown.style.border = '1px solid #ddd';
        newDropdown.style.padding = '10px';
        newDropdown.style.boxShadow = '0px 4px 8px rgba(0, 0, 0, 0.1)';
        newDropdown.style.borderRadius='10px';
        newDropdown.style.backgroundColor='#e0f7fa';
        
        document.body.appendChild(newDropdown);
    } else {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
}



// Call the function to load the navbar when the document is ready
document.addEventListener('DOMContentLoaded', loadNavbar);
