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
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/Table_scheduleMatch.css">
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
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming Tournaments</button>
        </div>

        <div class="tournament-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Tournament Name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">Number of Teams</div>
                <div class="table-cell head"> </div>
            </div>
        </div>
    </div>

    <script>
        // Function to fetch tournament data and populate the table
        async function fetchTournaments() {
            try {
                const response = await fetch('Table_scheduleMatch.json');  // Replace with your backend API if needed
                const data = await response.json();

                const upcomingSection = document.getElementById('upcoming-section');

                // Populate the table with the fetched data
                data.tournaments.forEach(tournament => {
                    const row = document.createElement('div');
                    row.classList.add('table-row');

                    row.innerHTML = `
                        <div class="table-cell">${tournament.date}</div>
                        <div class="table-cell name">${tournament.name}</div>
                        <div class="table-cell">${tournament.category}</div>
                        <div class="table-cell">${tournament.teams}</div>
                        <div class="table-cell">
                            <button class="update-button">Schedule Matches</button>
                        </div>
                    `;

                    upcomingSection.appendChild(row);
                });
            } catch (error) {
                console.error('Error fetching the tournaments data:', error);
            }
        }
        
        // Call the function to fetch and display tournaments when the page loads
        window.onload = fetchTournaments;
    </script>
    <script src="/GPA-FrontEnd/../public/js/components/navbar.js"></script>
</body>

</html>
