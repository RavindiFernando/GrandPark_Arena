<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Match</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/scheduleMatch.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
</div>

    <div class="tournament-container">
        <div class="header">
            <div class="tournament-select">
                <label for="tournament">Tournament</label>
                <select id="tournament">
                    <option value="gpa-super-8s">GPA Super 8's</option>
                    <!-- Additional tournaments can be added here -->
                </select>
            </div>
        </div>

        <div class="stages">
            <!-- League Stage -->
            <div class="stage league-stage">
                <h3>League Stage</h3>
                <div class="match">
                    <label>Match 1</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 2</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 3</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 4</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 5</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
            </div>

            <!-- Semi Finals 
            <div class="stage semi-finals">
                <h3>Semi Finals</h3>
                <div class="match">
                    <label>Semi Final 1</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Semi Final 2</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
            </div>

             
            <div class="stage final">
                <h3>Final</h3>
                <div class="match">
                    <label>Final</label>
                    <select class="team-select"></select> vs
                    <select class="team-select"></select>
                </div>
            </div> -->
        </div>

        <button class="update-btn">Submit</button>
    </div>

    <script>
        // Fetch the data from the local JSON file
        async function loadTeams() {
            try {
                const response = await fetch('scheduleMatch.json');
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Error loading teams:', error);
            }
        }

        // Populate the team dropdowns based on the selected tournament
        async function populateTeams() {
            const data = await loadTeams();
            const tournamentSelect = document.getElementById('tournament');
            const selectedTournament = tournamentSelect.value;
            const teams = data.tournaments[selectedTournament];

            // Get all the team dropdowns
            const teamSelects = document.querySelectorAll('.team-select');
            teamSelects.forEach(select => {
                // Clear current options
                select.innerHTML = '';

                // Add new options from the teams array
                teams.forEach(team => {
                    const option = document.createElement('option');
                    option.value = team;
                    option.textContent = team;
                    select.appendChild(option);
                });
            });
        }

        // Initial load when the page loads
        window.onload = function() {
            populateTeams();

            // When the tournament is changed, repopulate the teams
            const tournamentSelect = document.getElementById('tournament');
            tournamentSelect.addEventListener('change', populateTeams);
        };
    </script>
    
</body>

</html>
