<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Tournament</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/createTournament.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <style>
        .delete-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .delete-container h2 {
            color: #dc3545;
            margin-bottom: 20px;
        }
        
        .tournament-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: left;
        }
        
        .tournament-info p {
            margin: 10px 0;
        }
        
        .warning-text {
            color: #dc3545;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .button-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .cancel-button {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .delete-button {
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            cursor: pointer;
        }
        
        .cancel-button:hover {
            background-color: #5a6268;
        }
        
        .delete-button:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<br><br><br>
<div class="delete-container">
    <h2>Delete Tournament</h2>
    
    <div class="tournament-info">
        <p><strong>Tournament Name:</strong> <?php echo $data['tournament']->tournamentName; ?></p>
        <p><strong>Category:</strong> <?php echo $data['tournament']->category; ?></p>
        <p><strong>Number of Teams:</strong> <?php echo $data['tournament']->noOfTeams; ?></p>
        <p><strong>Start Date:</strong> <?php echo $data['tournament']->startDate; ?></p>
        <p><strong>End Date:</strong> <?php echo $data['tournament']->endDate; ?></p>
    </div>
    
    <p class="warning-text">Are you sure you want to delete this tournament? This action cannot be undone.</p>
    
    <div class="button-group">
        <a href="<?php echo URLROOT; ?>/tournaments/upcoming" class="cancel-button">Cancel</a>
        <form action="<?php echo URLROOT; ?>/TournamentController/delete/<?php echo $data['tournament']->tournamentID; ?>" method="POST">
            <button type="submit" class="delete-button">Delete Tournament</button>
        </form>
    </div>
</div>

</body>
</html>