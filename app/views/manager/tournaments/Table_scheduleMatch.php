<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table_scheduleMatch page</title>
    <link rel="stylesheet" href="../../../../public/css/manager/tournaments/Table_scheduleMatch.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'manager'); 
    </script>

    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming Tournaments</button>
        </div>
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">Number of teams</div>
                <div class="table-cell head"> </div>
            </div>

            <!-- Example of the table rows -->
            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">10</div>
                <div class="table-cell">
                    <button class="update-button">Schedule Matches</button>
                </div>
            </div>

            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">10</div>
                <div class="table-cell">
                    <button class="update-button">Schedule Matches</button>
                </div>
            </div>

            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">10</div>
                <div class="table-cell">
                    <button class="update-button">Schedule Matches</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../../../../public/js/components/table.js"></script>
</body>

</html>
