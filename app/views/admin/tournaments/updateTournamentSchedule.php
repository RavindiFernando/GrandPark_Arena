<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>updateTournamentSchedule page</title>
    <link rel="stylesheet" href="../../../../public/css/admin/tournaments/updateTournamentSchedule.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'admin'); 
    </script>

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
                <h3>League Stage</h3>
                <div class="match">
                    <label>Match 1</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
                <div class="match">
                    <label>Match 2</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
                <div class="match">
                    <label>Match 3</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
                <div class="match">
                    <label>Match 4</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
                <div class="match">
                    <label>Match 5</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
            </div>

            <!-- Semi Finals -->
            <div class="stage semi-finals">
                <h3>Semi Finals</h3>
                <div class="match">
                    <label>Semi Final 1</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
                <div class="match">
                    <label>Semi Final 2</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
            </div>

            <!-- Final -->
            <div class="stage final">
                <h3>Final</h3>
                <div class="match">
                    <label>Final</label>
                    <select><option>Team 1</option></select> vs
                    <select><option>Team 1</option></select>
                </div>
            </div>
        </div>

        <button class="update-btn">Update</button>
    </div>
    </div>
</body>

</html>
