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
                </select>
                <button class="clear-all">Clear All</button>
            </div>
        </div>
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Start Date</div>
                <div class="table-cell head">End Date</div>
                <div class="table-cell head">Tournament Name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">No of Teams</div>
                <div class="table-cell head"></div> <!-- Buttons column -->
            </div>
        </div>
        <div class="tournament-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Start Date</div>
                <div class="table-cell head">End Date</div>
                <div class="table-cell head">Tournament Name</div>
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

            // Hardcoded data for tournaments
            const upcomingTournaments = [
                { startDate: '2024-01-10', endDate: '2024-01-15', name: 'Winter Cup', category: 'Open', teams: 12 },
                { startDate: '2024-03-05', endDate: '2024-03-10', name: 'Spring League', category: 'College', teams: 10 },
                { startDate: '2024-05-20', endDate: '2024-05-25', name: 'Summer Blast', category: 'Corporate', teams: 8 },
                { startDate: '2024-07-15', endDate: '2024-07-20', name: 'Monsoon Trophy', category: 'Senior', teams: 6 },
                { startDate: '2024-09-01', endDate: '2024-09-05', name: 'Autumn Shield', category: 'Junior', teams: 16 },
            ];

            const completedTournaments = [
                { startDate: '2023-11-20', endDate: '2023-11-25', name: 'Festive Bowl', category: 'Community', teams: 8 },
                { startDate: '2023-10-10', endDate: '2023-10-15', name: 'Champions League', category: 'Elite', teams: 12 },
                { startDate: '2023-08-05', endDate: '2023-08-10', name: 'Regional Cup', category: 'Youth', teams: 10 },
                { startDate: '2023-07-01', endDate: '2023-07-05', name: 'State Challenge', category: 'Open', teams: 14 },
            ];

            // Function to update the table
            function updateTable(type, tournaments, section) {
                section.innerHTML = `
                    <div class="table-row">
                        <div class="table-cell head">Start Date</div>
                        <div class="table-cell head">End Date</div>
                        <div class="table-cell head">Tournament Name</div>
                        <div class="table-cell head">Category</div>
                        <div class="table-cell head">No of Teams</div>
                        ${type === 'upcoming' ? '<div class="table-cell head"></div>' : ''} <!-- Buttons column -->
                    </div>
                `;

                tournaments.forEach(tournament => {
                    const row = `
                        <div class="table-row">
                            <div class="table-cell">${tournament.startDate}</div>
                            <div class="table-cell">${tournament.endDate}</div>
                            <div class="table-cell">${tournament.name}</div>
                            <div class="table-cell">${tournament.category}</div>
                            <div class="table-cell">${tournament.teams}</div>
                            ${
                                type === 'upcoming'
                                    ? `<div class="table-cell">
                                        <button class="register-button" onclick="location.href='/Gpa-frontend/pages/addTeams'">Add Teams</button>
                                        <button class="update-button" onclick="location.href='/Gpa-frontend/pages/updateTournament'">Update</button>
                                       </div>`
                                    : ''
                            }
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

            // Populate tables with hardcoded data
            updateTable('upcoming', upcomingTournaments, upcomingSection);
            updateTable('completed', completedTournaments, completedSection);
        });
    </script>

    <style>
        .register-button,
        .update-button {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 4px;
        }

        .register-button {
            background-color: #28a745;
            color: white;
        }

        .register-button:hover {
            background-color: #218838;
        }

        .update-button {
            background-color: #333;
            color: white;
        }

        .update-button:hover {
            background-color: #83807f;
        }
    </style>

</body>

</html>
