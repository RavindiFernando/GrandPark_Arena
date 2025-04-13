<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager']);
    
    // Load the Tournament model
    require_once APPROOT . '/models/Tournament.php';
    $tournamentModel = new Tournament();
    $tournaments = $tournamentModel->getCurrentTournaments();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Match</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #000;
            margin: 0;
            padding: 0;
        }

        .navbar {
            width: 100%;
            margin-bottom: 20px;
            position: fixed;
            top: 0;
            background-color: #000; /* Ensure the navbar has a background color */
            z-index: 1000; /* Ensure the navbar is above other content */
        }

        .tournament-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 30px;
            background-color: #9e9d9d;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .tournament-select label {
            font-size: 18px;
            font-weight: bold;
            margin-right: 15px;
        }

        .tournament-select select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            color: #333;
            background-color: #f9f9f9;
        }

        .stages {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .stage {
            background-color: #f8f8f8;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #ddd;
            transition: transform 0.2s;
        }

        .stage:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }

        .stage h3 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .match {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .match label {
            flex: 1;
            text-align: center;
            font-weight: bold;
            color: #555;
        }

        .match select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            width: 350px;
            font-size: 14px;
            color: #333;
            background-color: #fff;
        }

        .update-btn {
            display: block;
            margin: 30px auto;
            padding: 15px 40px;
            background-color: #4CAF50;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .update-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
</div>

    <br/><br/><br/>
    <div class="tournament-container">
        <div class="header">
            <div class="tournament-select">
                <label for="tournament">Select Tournament:</label>
                <select id="tournament">
                    <?php foreach($tournaments as $tournament): ?>
                        <option value="<?php echo $tournament->tournamentName; ?>"><?php echo $tournament->tournamentName; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="stages">
            <div class="stage league-stage">
                <h3>League Stage</h3>
                <div class="match">
                    <label>Match 1</label>
                    <select class="team-select"></select> &nbsp;&nbsp;vs&nbsp;&nbsp;
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 2</label>
                    <select class="team-select"></select> &nbsp;&nbsp;vs&nbsp;&nbsp;
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 3</label>
                    <select class="team-select"></select> &nbsp;&nbsp;vs&nbsp;&nbsp;
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 4</label>
                    <select class="team-select"></select> &nbsp;&nbsp;vs&nbsp;&nbsp;
                    <select class="team-select"></select>
                </div>
                <div class="match">
                    <label>Match 5</label>
                    <select class="team-select"></select> &nbsp;&nbsp;vs&nbsp;&nbsp;
                    <select class="team-select"></select>
                </div>
            </div>
        </div>

        <button class="update-btn">Submit Matches</button>
    </div>

    <script>
        // Tournament data from PHP
        const jsonData = <?php
            $data = [
                "tournaments" => []
            ];
            
            // Add each tournament and its teams to the data array
            foreach($tournaments as $tournament) {
                // Get teams for this tournament from the database
                $teams = $tournamentModel->getTeamsByTournament($tournament->tournamentId);
                $teamNames = [];
                
                foreach($teams as $team) {
                    $teamNames[] = $team->teamName;
                }
                
                $data["tournaments"][$tournament->tournamentName] = $teamNames;
            }
            echo json_encode($data);
        ?>;

        // Populate the team dropdowns
        function populateTeams() {
            const tournamentSelect = document.getElementById('tournament');
            const selectedTournament = tournamentSelect.value;
            const teams = jsonData.tournaments[selectedTournament];

            const teamSelects = document.querySelectorAll('.team-select');
            teamSelects.forEach(select => {
                select.innerHTML = '';
                teams.forEach(team => {
                    const option = document.createElement('option');
                    option.value = team;
                    option.textContent = team;
                    select.appendChild(option);
                });
            });
        }

        window.onload = function () {
            populateTeams();
            document.getElementById('tournament').addEventListener('change', populateTeams);
        };
    </script>
</body>

</html>
