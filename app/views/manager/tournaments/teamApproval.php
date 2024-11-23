<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teamApproval page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/teamApproval.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'manager');
    </script>
</div>

    <div class="team-approval-container">
        <div class="tabs">
            <button class="tab active" id="teams-tab">Teams</button>
            <button class="tab" id="completed-tab">Completed</button>
        </div>

        <!-- Pending Teams Section -->
        <div class="content" id="teams-content">
            <div class="filters">
                <select class="filter" id="date-filter">
                    <option>Date</option>
                </select>
                <select class="filter" id="tournament-filter">
                    <option>Tournament name</option>
                </select>
            </div>

            <div class="team-list" id="pending-teams-list">
                <!-- Dynamic team entries will be added here -->
            </div>

            <div class="bulk-actions">
                <button class="accept-all-btn">Accept All</button>
                <button class="decline-all-btn">Decline All</button>
            </div>
        </div>

        <!-- Completed Tournaments Section -->
        <div class="content" id="completed-content" style="display: none;">
            <table class="completed-tournament-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tournament Name</th>
                        <th>Winner</th>
                    </tr>
                </thead>
                <tbody id="completed-tournament-list">
                    <!-- Dynamic completed tournament entries will be added here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- JavaScript for fetching and updating the page content -->
    <script>
        // Fetch the data from a local JSON file
        async function fetchData() {
            try {
                const response = await fetch('teamApproval.json');  // URL to your JSON file
                const data = await response.json();

                updatePendingTeams(data.pendingTeams);
                updateCompletedTournaments(data.completedTournaments);
            } catch (error) {
                console.error('Error fetching the data:', error);
            }
        }

        // Function to update the pending teams section
        function updatePendingTeams(teams) {
            const teamList = document.getElementById('pending-teams-list');
            teamList.innerHTML = ''; // Clear any existing content

            teams.forEach(team => {
                const teamEntry = document.createElement('div');
                teamEntry.classList.add('team-entry');
                teamEntry.innerHTML = `
                    <div class="team-info">
                        <div class="date">${team.date}</div>
                        <div class="tournament-name">${team.tournamentName}</div>
                        <div class="team-name">${team.teamName}</div>
                    </div>
                    <button class="view-info-btn">View info</button>
                    <div class="action-buttons">
                        <button class="accept-btn">Accept</button>
                        <button class="decline-btn">Decline</button>
                    </div>
                `;
                teamList.appendChild(teamEntry);
            });
        }

        // Function to update the completed tournaments section
        function updateCompletedTournaments(tournaments) {
            const completedList = document.getElementById('completed-tournament-list');
            completedList.innerHTML = ''; // Clear any existing content

            tournaments.forEach(tournament => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${tournament.date}</td>
                    <td>${tournament.tournamentName}</td>
                    <td>${tournament.winner}</td>
                `;
                completedList.appendChild(row);
            });
        }

        // Function to handle tab switching between Teams and Completed sections
        function setupTabs() {
            const teamsTab = document.getElementById('teams-tab');
            const completedTab = document.getElementById('completed-tab');
            const teamsContent = document.getElementById('teams-content');
            const completedContent = document.getElementById('completed-content');

            teamsTab.addEventListener('click', function () {
                teamsTab.classList.add('active');
                completedTab.classList.remove('active');
                teamsContent.style.display = 'block';
                completedContent.style.display = 'none';
            });

            completedTab.addEventListener('click', function () {
                completedTab.classList.add('active');
                teamsTab.classList.remove('active');
                teamsContent.style.display = 'none';
                completedContent.style.display = 'block';
            });
        }

        // Call fetchData and setupTabs when the page loads
        window.onload = function () {
            fetchData();
            setupTabs();
        };
    </script>
</body>

</html>
