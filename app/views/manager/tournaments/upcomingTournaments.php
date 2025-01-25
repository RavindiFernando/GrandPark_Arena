<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Tournaments</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/upcomingTournament.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
</head>

<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<div class="tournament-container">
    <div class="tab-header">
        <button class="tab-button active" id="upcoming-button">Upcoming</button>
        <button class="tab-button" id="completed-button">Completed</button>
    </div>

    <div class="tournament-table" id="upcoming-section">
        <div class="table-row">
            <div class="table-cell head">Start Date</div>
            <div class="table-cell head">End Date</div>
            <div class="table-cell head">Tournament Name</div>
            <div class="table-cell head">Category</div>
            <div class="table-cell head">No of Teams</div>
        </div>

        <!-- Loop through dynamic data -->
        <?php if(isset($data['upcoming_tournaments']) && !empty($data['upcoming_tournaments'])) : ?>
            <?php foreach ($data['upcoming_tournaments'] as $tournament) : ?>
                <div class="table-row">
                    <div class="table-cell"><?php echo $tournament->startDate; ?></div>
                    <div class="table-cell"><?php echo $tournament->endDate; ?></div>
                    <div class="table-cell"><?php echo $tournament->tournamentName; ?></div>
                    <div class="table-cell"><?php echo $tournament->category; ?></div>
                    <div class="table-cell"><?php echo $tournament->no_of_teams; ?></div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>    <div class="table-row">
        <div class="table-cell" colspan="5">No upcoming tournaments found</div>
    </div>
<?php endif; ?>

    </div>

    <div class="tournament-table" id="completed-section" style="display: none;">
        <div class="table-row">
            <div class="table-cell head">Start Date</div>
            <div class="table-cell head">End Date</div>
            <div class="table-cell head">Tournament Name</div>
            <div class="table-cell head">Category</div>
            <div class="table-cell head">No of Teams</div>
        </div>

        <!-- Hardcoded completed tournaments -->
        <div class="table-row">
            <div class="table-cell">2023-11-20</div>
            <div class="table-cell">2023-11-25</div>
            <div class="table-cell">Festive Bowl</div>
            <div class="table-cell"><?php echo isset($tournament->category) ? $tournament->category : 'N/A'; ?></div>
            <div class="table-cell"><?php echo isset($tournament->no_of_teams) ? $tournament->no_of_teams : 'N/A'; ?></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const upcomingSection = document.getElementById('upcoming-section');
        const completedSection = document.getElementById('completed-section');
        const upcomingButton = document.getElementById('upcoming-button');
        const completedButton = document.getElementById('completed-button');

        upcomingButton.addEventListener('click', () => {
            upcomingSection.style.display = 'block';
            completedSection.style.display = 'none';
            upcomingButton.classList.add('active');
            completedButton.classList.remove('active');
        });

        completedButton.addEventListener('click', () => {
            completedSection.style.display = 'block';
            upcomingSection.style.display = 'none';
            completedButton.classList.add('active');
            upcomingButton.classList.remove('active');
        });
    });
</script>
</body>
</html>
