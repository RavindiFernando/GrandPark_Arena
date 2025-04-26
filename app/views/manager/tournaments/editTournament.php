<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tournament</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/createTournament.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
    <style>
        /* Dark Theme Popup Styles */
        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #2d2d2d;
            color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            display: none;
            text-align: center;
            min-width: 300px;
        }
        
        .popup-content {
            margin-bottom: 20px;
        }
        
        .popup-content h3 {
            margin-top: 0;
            color: #4CAF50;
        }
        
        .popup-button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 25px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .popup-button:hover {
            background-color: #45a049;
        }
        
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 999;
            display: none;
        }
        
        .error-message {
            color: red;
            margin-top: 5px;
            display: block;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'admin');
    </script>
</div> 

<br/><br/><br/>
    <div class="booking-form-container">
        <div class="box">
            <div class="rectangle">
                <form class="team-registration-form" action="<?php echo URLROOT; ?>/TournamentController/update/<?php echo $data['tournament']->tournamentID; ?>" method="POST" id="tournamentForm">
                    <div class="form-group">
                        <label for="tournamentName">Tournament Name</label>
                        <input type="text" id="tournamentName" name="tournamentName" value="<?php echo $data['tournament']->tournamentName; ?>" required>
                        <?php if (!empty($data['name_err'])) : ?>
                            <span class="error-message"><?php echo $data['name_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" id="category" name="category" value="<?php echo $data['tournament']->category; ?>" required>
                        <?php if (!empty($data['category_err'])) : ?>
                            <span class="error-message"><?php echo $data['category_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="noOfTeams">No of Teams</label>
                        <input type="number" id="noOfTeams" name="noOfTeams" value="<?php echo $data['tournament']->noOfTeams; ?>" required>
                        <?php if (!empty($data['teams_err'])) : ?>
                            <span class="error-message"><?php echo $data['teams_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="startDate">Start Date</label>
                        <input type="date" id="startDate" name="startDate" value="<?php echo $data['tournament']->startDate; ?>" required>
                        <?php if (!empty($data['startDate_err'])) : ?>
                            <span class="error-message"><?php echo $data['startDate_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="endDate">End Date</label>
                        <input type="date" id="endDate" name="endDate" value="<?php echo $data['tournament']->endDate; ?>" required>
                        <span id="dateError" class="error-message" style="display: none;">End date must be after start date</span>
                        <?php if (!empty($data['endDate_err'])) : ?>
                            <span class="error-message"><?php echo $data['endDate_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="form-submitbutton">Update Tournament</button>
                </form>
            </div>
        </div>
    </div>   

    <!-- Popup and Overlay -->
    <div class="overlay" id="overlay"></div>
    <div class="popup" id="successPopup">
        <div class="popup-content">
            <h3>Success!</h3>
            <p>Tournament Updated Successfully</p>
        </div>
        <button class="popup-button" id="closePopup">OK</button>
    </div>

    <script>
        const tournamentId = <?php echo $data['tournament']->tournamentID; ?>;
        const originalName = "<?php echo $data['tournament']->tournamentName;