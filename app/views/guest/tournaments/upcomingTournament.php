<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>upcomingTournament page</title>
    <link rel="stylesheet" href="../../../../public/css/guest/tournaments/upcomingTournament.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'guest'); 
    </script>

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

            <!-- Repeat this block for each row in the Upcoming table -->
            <div class="table-row">
                <div class="table-cell period">26 Jul 2024 - 28 Jul 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U15</div>
                <div class="table-cell teams">10</div>
            </div>

            <div class="table-row">
                <div class="table-cell period">26 Jul 2024 - 28 Jul 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U15</div>
                <div class="table-cell teams">10</div>
            </div>

            <div class="table-row">
                <div class="table-cell period">26 Jul 2024 - 28 Jul 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U15</div>
                <div class="table-cell teams">10</div>
            </div>
            <!-- End of repeat -->
        </div>
        <div class="tournament-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Period</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">No of Teams</div>
            </div>
            
            <!-- Repeat this block for each row in the Completed table -->
            <div class="table-row">
                <div class="table-cell period">15 Jun 2024 - 17 Jun 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U17</div>
                <div class="table-cell teams">12</div>
            </div>

            <div class="table-row">
                <div class="table-cell period">15 Jun 2024 - 17 Jun 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U17</div>
                <div class="table-cell teams">12</div>
            </div>

            <div class="table-row">
                <div class="table-cell period">15 Jun 2024 - 17 Jun 2024</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell category">U17</div>
                <div class="table-cell teams">12</div>
            </div>
            <!-- End of repeat -->
        </div>
    </div>
    </div>

    <script src="../../../../public/js/components/table.js"></script>
</body>

</html>
