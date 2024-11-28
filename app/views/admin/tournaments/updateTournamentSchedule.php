<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Tournament Schedule</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/admin/tournaments/updateTournamentSchedule.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->
</div> 

    <div class="tournament-container">
        <div class="header">
            <button class="upcoming-btn">Upcoming</button>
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
                <h3>Match Schedule</h3>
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

        <button class="update-btn">Update</button>
    </div>

    <script>
        // Function to fetch teams data from a file
        async function fetchTeams() {
            try {
                const response = await fetch('updateTournamentSchedule.json');  // Fetching the teams from a JSON file
                const data = await response.json();

                // Populate all team dropdowns with the team data
                const teamSelects = document.querySelectorAll('.team-select');
                teamSelects.forEach(select => {
                    select.innerHTML = '';  // Clear any existing options
                    data.teams.forEach(team => {
                        const option = document.createElement('option');
                        option.value = team;
                        option.textContent = team;
                        select.appendChild(option);
                    });
                });
            } catch (error) {
                console.error('Error fetching the team data:', error);
            }
        }

        // Call the function on page load to populate the dropdowns
        window.onload = fetchTeams;
    </script>
</body>

</html>
