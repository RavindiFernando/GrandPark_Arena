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
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/upcomingTournament.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'guest');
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
            </div>
            <!-- Hardcoded upcoming tournaments -->
            <div class="table-row">
                <div class="table-cell period">Jan 2024</div>
                <div class="table-cell name">Winter Championship</div>
                <div class="table-cell category">Open</div>
                <div class="table-cell teams">12</div>
                <!-- <div class="table-cell"><button class="register-button">Register a Team</button></div> -->
            </div>
            <div class="table-row">
                <div class="table-cell period">Feb 2024</div>
                <div class="table-cell name">Spring Smash</div>
                <div class="table-cell category">Under-19</div>
                <div class="table-cell teams">8</div>
                <!-- <div class="table-cell"><button class="register-button">Register a Team</button></div> -->
            </div>
            <div class="table-row">
                <div class="table-cell period">Mar 2024</div>
                <div class="table-cell name">March Mayhem</div>
                <div class="table-cell category">College</div>
                <div class="table-cell teams">16</div>
                <!-- <div class="table-cell"><button class="register-button">Register a Team</button></div> -->
            </div>
            <div class="table-row">
                <div class="table-cell period">Apr 2024</div>
                <div class="table-cell name">Summer Open</div>
                <div class="table-cell category">Open</div>
                <div class="table-cell teams">10</div>
                <!-- <div class="table-cell"><button class="register-button">Register a Team</button></div> -->
            </div>
        </div>
        <div class="tournament-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Period</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">No of Teams</div>
            </div>
            <!-- Hardcoded completed tournaments -->
            <div class="table-row">
                <div class="table-cell period">Nov 2023</div>
                <div class="table-cell name">Autumn League</div>
                <div class="table-cell category">Under-19</div>
                <div class="table-cell teams">8</div>
            </div>
            <div class="table-row">
                <div class="table-cell period">Oct 2023</div>
                <div class="table-cell name">October Fest</div>
                <div class="table-cell category">College</div>
                <div class="table-cell teams">12</div>
            </div>
            <div class="table-row">
                <div class="table-cell period">Sep 2023</div>
                <div class="table-cell name">Monsoon Cup</div>
                <div class="table-cell category">Open</div>
                <div class="table-cell teams">10</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');

            // Commented out fetching part
            // function fetchTournamentData() {
            //     fetch('upcominTournament.json') 
            //         .then(response => response.json())
            //         .then(data => {
            //             updateTable('upcoming', data.upcoming, upcomingSection);
            //             updateTable('completed', data.completed, completedSection);
            //         })
            //         .catch(error => console.error('Error fetching data:', error));
            // }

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
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
