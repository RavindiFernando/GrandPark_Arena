<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accepted Teams Page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/teamApproval.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .add-team-btn {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }

        .add-team-btn:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <!-- Include Navbar Here -->
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>

    <!-- Accepted Teams Section -->
    <div class="team-approval-container">
        <div class="tabs">
            <button class="tab active" id="completed-tab">Accepted Teams</button>
        </div>

        <div class="content" id="completed-content">
            <table class="completed-tournament-table">
                <thead>
                    <tr>
                        <th>Team Name</th>
                        <th>Tournament Name</th>
                        <th>Manager Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Hardcoded Rows -->
                    <tr>
                        <td>Team Alpha</td>
                        <td>Tournament A</td>
                        <td>Manager John Doe</td>
                        <td><button class="add-team-btn">Add Team</button></td>
                    </tr>
                    <tr>
                        <td>Team Bravo</td>
                        <td>Tournament B</td>
                        <td>Manager Jane Smith</td>
                        <td><button class="add-team-btn">Add Team</button></td>
                    </tr>
                    <tr>
                        <td>Team Charlie</td>
                        <td>Tournament C</td>
                        <td>Manager Mark Taylor</td>
                        <td><button class="add-team-btn">Add Team</button></td>
                    </tr>
                    <tr>
                        <td>Team Delta</td>
                        <td>Tournament D</td>
                        <td>Manager Sarah Johnson</td>
                        <td><button class="add-team-btn">Add Team</button></td>
                    </tr>
                    <tr>
                        <td>Team Echo</td>
                        <td>Tournament E</td>
                        <td>Manager Emma Wilson</td>
                        <td><button class="add-team-btn">Add Team</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Handle Add Team Button Clicks
            const addTeamButtons = document.querySelectorAll(".add-team-btn");
            addTeamButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const teamRow = button.closest("tr");
                    const teamName = teamRow.children[0].textContent;
                    const tournamentName = teamRow.children[1].textContent;
                    alert(`Team "${teamName}" from "${tournamentName}" is being added!`);
                    // Additional logic to handle adding the team can be placed here.
                });
            });
        });
    </script>
</body>

</html>
