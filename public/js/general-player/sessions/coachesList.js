// File: coachesList.js

// Function to fetch coach data (from JSON for now)
async function fetchCoaches() {
    try {
        const response = await fetch('/GPA-FrontEnd/coaches/index');
        const coaches = await response.json();
        return coaches;
    } catch (error) {
        console.error("Error fetching coaches data:", error);
    }
}

// Function to render the coaches
function renderCoaches(coaches) {
    if (!coaches) {
        console.error("No coaches data received");
        return;
    }
    
    const container = document.getElementById('coaches-container');
    container.innerHTML = ''; // Clear the container before adding new data

    coaches.forEach(coach => {
        const card = `
            <div class="card">
                <div class="card-header">
                    <h2>${coach.name}</h2>
                </div>
                <div class="card-body">
                    <div class="image-section">
                        <img src="${coach.image}" alt="Coach Image">
                        <p class="section">${coach.quote}</p>
                    </div>
                    <div class="details-section">
                        <h3>Coaching Specialities:</h3>
                        <p>${coach.specialities.map(s => `🏏 ${s}`).join('&nbsp;&nbsp;')}</p>
                        <h3>Coaching Credentials:</h3>
                        <ul>${coach.credentials.map(c => `<li>${c}</li>`).join('')}</ul>
                        <div class="charges">
                            <p>Charges per hour:</p>
                            <p class="charging">Rs. ${coach.charges.toFixed(2)}</p>
                        </div>
                        <div class="button-container">
                            <div class="button-data" data-text="Book Now" data-variant="secondary"></div>
                            <div class="button-data" data-text="Enquire Now" data-variant="secondary"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="#">View Reviews</a>
                </div>
            </div>
        `;
        container.innerHTML += card;
    });

    // Call initializeButtons after a short delay to ensure DOM is updated
    setTimeout(initializeButtons, 0);
}

// Main execution
document.addEventListener('DOMContentLoaded', () => {
    fetchCoaches().then(coaches => {
        renderCoaches(coaches);
    });
});