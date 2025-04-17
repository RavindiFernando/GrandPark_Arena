<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tournaments</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/Table_scheduleMatch.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<br/><br/><br/><br/>

<div class="tournament-container">
    <div class="tab-header">
        <button class="tab-button active" id="upcoming-button">Upcoming Tournaments</button>
    </div>

    <div class="tournament-table" id="upcoming-section">
        <!-- Table header with column titles -->
        <div class="table-header">
            <div class="table-cell">Date</div>
            <div class="table-cell name">Tournament Name</div>
            <div class="table-cell">Category</div>
            <div class="table-cell">No of Teams</div>
            <div class="table-cell">Actions</div>
        </div>
        
        <?php if(!empty($data['tournaments'])): ?>
            <?php foreach($data['tournaments'] as $tournament): ?>
                <div class="table-row">
                    <div class="table-cell"><?php echo $tournament->startDate; ?></div>
                    <div class="table-cell name"><?php echo $tournament->tournamentName; ?></div>
                    <div class="table-cell"><?php echo $tournament->category; ?></div>
                    <div class="table-cell"><?php echo $tournament->noOfTeams; ?></div>
                    <div class="table-cell actions">
                        <a href="<?php echo URLROOT; ?>/TournamentController/edit/<?php echo $tournament->tournamentID; ?>" class="update-button"><i class="fas fa-edit"></i> Update</a>
                        <a href="<?php echo URLROOT; ?>/TournamentController/delete/<?php echo $tournament->tournamentID; ?>" class="delete-button"><i class="fas fa-trash-alt"></i> Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-tournaments">No tournaments found.</p>
        <?php endif; ?>
    </div>
</div>

<script src="/GPA-FrontEnd/../public/js/components/navbar.js"></script>
</body>
</html>