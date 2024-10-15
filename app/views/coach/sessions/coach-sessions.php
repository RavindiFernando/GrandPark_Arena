<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coach sessions</title>
    <link rel="stylesheet" href="../../../../public/css/coach/sessions/coach-sessions.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script>

    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="pending-button">Pending</button>
        </div>
        <div class="filter-section">
            <div class="filter-dropdown">
                <select name="date-filter" id="date-filter">
                    <option value="" disabled selected>Date</option>
                    <!-- Add more options as needed -->
                </select>
                </div>
            <div class="filter-dropdown">
                <select name="player-filter" id="player-filter">
                    <option value="" disabled selected>Player</option>
                    <!-- Add type options here -->
                </select>
            </div>
            <div class="filter-dropdown">
                <select name="payment-filter" id="payment-filter">
                    <option value="" disabled selected>Payment Status</option>
                    <!-- Add type options here -->
                </select>
            </div>
            <button class="clear-all">Clear All</button>
            </div>
        
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Payment Status</div>
                <div class="table-cell head"></div>
            </div>
        </div>
        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Session Focus</div>
            </div>
        </div>
        <div class="booking-table" id="pending-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
            </div>
        </div>
    </div>
    <script type="module" src="../../../../public/js/components/buttons.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const pendingSection = document.getElementById('pending-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');
            const pendingButton = document.getElementById('pending-button');

            // Function to fetch data from the JSON file
            function fetchBookingData() {
                fetch('sessions.json') // Adjust this path if needed
                    .then(response => response.json())
                    .then(data => {
                        updateTable('upcoming', data.upcoming, upcomingSection);
                        updateTable('completed', data.completed, completedSection);
                        updateTable('pending', data.pending, pendingSection);
                        // After updating the table
                        initializeButtons();

                    })
                    .catch(error => console.error('Error fetching data:', error));
            }

            // Function to update the table
            function updateTable(type, bookings, section) {
                // Clear existing rows (but keep the header)
                if (type === 'upcoming') {
                    section.innerHTML = `
                        <div class="table-row">
                            <div class="table-cell head">Date</div>
                            <div class="table-cell head">Time</div>
                            <div class="table-cell head">Venue</div>
                            <div class="table-cell head">Player</div>
                            <div class="table-cell head">Payment Status</div>
                            <div class="table-cell head"></div>
                        </div>
                    `;
                } else if(type === 'completed') {
                    section.innerHTML = `
                        <div class="table-row">
                            <div class="table-cell head">Date</div>
                            <div class="table-cell head">Time</div>
                            <div class="table-cell head">Venue</div>
                            <div class="table-cell head">Player</div>
                            <div class="table-cell head">Session Focus</div>
                        </div>
                    `;
                } else  {
                    section.innerHTML = `
                        <div class="table-row">
                            <div class="table-cell head">Date</div>
                            <div class="table-cell head">Time</div>
                            <div class="table-cell head">Venue</div>
                            <div class="table-cell head">Player</div>
                            <div class="table-cell head"></div>
                        </div>
                    `;
                }

                // Add rows dynamically from the data
                bookings.forEach(booking => {
                    let actions = ''; // Reset actions for each row

                    if (type === 'upcoming') {
                        actions = `
                            <div class="table-cell">
                                <div class="button-container">
                                    <div class="button-data" data-text="Cancel" data-variant="primary"></div>
                                </div>
                            </div>
                        `;
                    } else if (type === 'pending') {
                        actions = `
                            <div class="table-cell">
                                <div class="button-container">
                                    <div class="button-data" data-text="Accept" data-variant="primary"></div>
                                    <div class="button-data" data-text="Decline" data-variant="secondary"></div>
                                </div>
                            </div>
                        `;
                    }

                    const row = `
                        <div class="table-row">
                            <div class="table-cell date">${booking.date}</div>
                            <div class="table-cell time">${booking.time}</div>
                            <div class="table-cell venue">${booking.venue}</div>
                            <div class="table-cell player">${booking.player}</div>
                            ${booking.focus ? `<div class="table-cell focus">${booking.focus}</div>` : ''}
                            ${booking.payment ? `<div class="table-cell payment">${booking.payment}</div>` : ''}
                            ${actions}
                        </div>
                    `;
                    section.innerHTML += row;
                });
            }

            // Event listeners for the tabs
            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
                pendingButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                pendingSection.style.display = 'none';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
                pendingButton.classList.remove('active');
            });

            pendingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'block';
                pendingButton.classList.add('active');
                upcomingButton.classList.remove('active');
                completedButton.classList.remove('active');
            });


            // Fetch data on load
            fetchBookingData();
        });
    </script>
    <script src="../../../../public/js/components/buttons.js"></script>
</body>

</html>