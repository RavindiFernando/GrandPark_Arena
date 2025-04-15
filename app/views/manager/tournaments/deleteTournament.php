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
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/deleteTournament.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <style>
        .delete-container {
            max-width: 600px;
            margin: 0px auto;
            padding: 40px;
            background-color: #1a1a1a;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            border: 1px solid #2a2a2a;
            position: relative;
            overflow: hidden;
        }

        .delete-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #c01d3e, #9b0000);
        }

        .delete-container h2 {
            color: #c01d3e;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .tournament-info {
            margin: 25px 0;
            padding: 20px;
            background-color: #252525;
            border-radius: 8px;
            text-align: left;
            border-left: 4px solid #c01d3e;
        }

        .tournament-info p {
            margin: 12px 0;
            color: #e0e0e0;
            font-size: 16px;
        }

        .tournament-info strong {
            color: #fff;
            font-weight: 600;
        }

        .warning-text {
            color: #c01d3e;
            font-weight: 600;
            margin: 25px 0;
            font-size: 18px;
            padding: 15px;
            background-color: rgba(192, 29, 62, 0.1);
            border-radius: 8px;
            border: 1px dashed #c01d3e;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 35px;
        }

        .cancel-button,
        .delete-button {
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .cancel-button {
            background-color: #333;
            color: white;
            border: none;
            text-decoration: none;
        }

        .delete-button {
            background-color: #c01d3e;
            color: white;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .delete-button::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .cancel-button:hover {
            background-color: #444;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
        }

        .delete-button:hover {
            background-color: #9b0000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(192, 29, 62, 0.3);
        }

        .delete-button:hover::after {
            left: 100%;
        }

        /* Animation for emphasis */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        .delete-container {
            animation: pulse 0.5s ease-in-out;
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