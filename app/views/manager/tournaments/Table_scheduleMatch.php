<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table_scheduleMatch Page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/Table_scheduleMatch.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
</div>
<br/><br/><br/><br/>
    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming Tournaments</button>
        </div>

        <div class="tournament-table" id="upcoming-section">
            <?php if(!empty($data['tournaments'])): ?>
                <?php foreach($data['tournaments'] as $tournament): ?>
                    <div class="table-row">
                        <div class="table-cell"><?php echo $tournament->startDate; ?></div>
                        <div class="table-cell name"><?php echo $tournament->tournamentName; ?></div>
                        <div class="table-cell"><?php echo $tournament->category; ?></div>
                        <div class="table-cell"><?php echo $tournament->noOfTeams; ?></div>
                        <div class="table-cell">
                            <a href="/GPA-FrontEnd/pages/scheduleMatch" class="update-button">Schedule Matches</a>
                            <a href="/GPA-FrontEnd/pages/addTeams" class="register-button">Add teams</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>  


    </div>

    <script>
        // Hardcoded tournament data from PHP
        // const tournamentsData = <?php
        //     $tournaments = [
        //         [
        //             "date" => "26/07 (Mon)",
        //             "name" => "GPA Super 8's",
        //             "category" => "U15",
        //             "teams" => 10
        //         ],
        //         [
        //             "date" => "28/07 (Wed)",
        //             "name" => "Summer Blast",
        //             "category" => "U18",
        //             "teams" => 8
        //         ],
        //         [
        //             "date" => "30/07 (Fri)",
        //             "name" => "Junior League",
        //             "category" => "U12",
        //             "teams" => 6
        //         ],
        //         [
        //             "date" => "30/07 (Fri)",
        //             "name" => "Junior League",
        //             "category" => "U12",
        //             "teams" => 6
        //         ]
        //     ];

        //     // Convert PHP array to JSON
        //     echo json_encode(["tournaments" => $tournaments]);
        // ?>;

        // Populate the table with tournament data
        function populateTournamentTable() {
            const upcomingSection = document.getElementById('upcoming-section');
            const tournaments = tournamentsData.tournaments;

            // Populate the table with the hardcoded data
            tournaments.forEach(tournament => {
                const row = document.createElement('div');
                row.classList.add('table-row');

                row.innerHTML = `
                    <div class="table-cell">${tournament.date}</div>
                    <div class="table-cell name">${tournament.name}</div>
                    <div class="table-cell">${tournament.category}</div>
                    <div class="table-cell">${tournament.teams}</div>
                    <div class="table-cell">
                        <a href="/GPA-FrontEnd/pages/scheduleMatch" class="update-button">Schedule Matches</a>
                        <a href="/GPA-FrontEnd/pages/addTeams" class="register-button">Add teams</a>
                    </div>
                `;

                upcomingSection.appendChild(row);
            });
        }

        // Call the function to populate the table when the page loads
        window.onload = populateTournamentTable;
    </script>
    <script src="/GPA-FrontEnd/../public/js/components/navbar.js"></script>
</body>

</html>
