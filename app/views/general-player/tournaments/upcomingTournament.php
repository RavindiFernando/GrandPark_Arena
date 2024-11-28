<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Tournament Page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/upcomingTournament.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'general-player');
 </script> -->
</div>

    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
        </div>
        <div class="header">
            <div class="category-filter">
                <select name="category" id="category">
                    <option value="" disabled selected>Category</option>
                    <!-- Add more options as needed -->
                </select>
                <button class="clear-all">Clear All</button>
            </div>
        </div>
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Period</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">No of Teams</div>
                <div class="table-cell head"></div> <!-- Empty cell for the Register button -->
            </div>
        </div>
        <div class="tournament-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Period</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">No of Teams</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');

            // Function to fetch data from the JSON file
            function fetchTournamentData() {
                fetch('upcominTournament.json') // Adjust this path if needed
                    .then(response => response.json())
                    .then(data => {
                        updateTable('upcoming', data.upcoming, upcomingSection);
                        updateTable('completed', data.completed, completedSection);
                    })
                    .catch(error => console.error('Error fetching data:', error));
            }

            // Function to update the table
            function updateTable(type, tournaments, section) {
                // Clear existing rows (but keep the header)
                section.innerHTML = `
                    <div class="table-row">
                        <div class="table-cell head">Team Id</div>
                        <div class="table-cell head">Period</div>
                        <div class="table-cell head">Tournament name</div>
                        <div class="table-cell head">Category</div>
                        <div class="table-cell head">No of Teams</div>
                        ${type === 'upcoming' ? '<div class="table-cell head"></div>' : ''} <!-- Empty cell for the Register button only in upcoming -->
                    </div>
                `;

                // Add rows dynamically from the data
                tournaments.forEach(tournament => {
                    const row = `
                        <div class="table-row">
                         <div class="table-cell period">${tournament.id}</div>
                            <div class="table-cell period">${tournament.period}</div>
                            <div class="table-cell name">${tournament.name}</div>
                            <div class="table-cell category">${tournament.category}</div>
                            <div class="table-cell teams">${tournament.teams}</div>
                            ${type === 'upcoming' ? '<div class="table-cell"><button class="register-button">Register a Team</button></div>' : ''}
                        </div>
                    `;
                    section.innerHTML += row;
                });
            }

            // Event listeners for the tabs
            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
            });

            // Fetch data on load
            fetchTournamentData();
        });
    </script>

    <style>
        /* Styling for the Register button */
        .register-button {
            padding: 8px 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .register-button:hover {
            background-color: #218838;
        }
    </style>

</body>

</html>
