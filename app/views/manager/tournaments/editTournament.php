<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Tournament</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/createTournament.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
</head>

<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>

<br><br><br>
<div class="booking-form-container">
    <div class="box">
        <div class="rectangle">
            <form class="team-registration-form" action="<?php echo URLROOT; ?>/TournamentController/update/<?php echo $data['tournament']->tournamentID; ?>" method="POST" onsubmit="disableSubmit(this)">
                <div class="form-group">
                    <label for="tournamentName">Tournament Name</label>
                    <input type="text" id="tournamentName" name="tournamentName" value="<?php echo $data['tournament']->tournamentName; ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?php echo $data['tournament']->category; ?>" required>
                </div>

                <div class="form-group">
                    <label for="noOfTeams">No of Teams</label>
                    <input type="number" id="noOfTeams" name="noOfTeams" value="<?php echo $data['tournament']->noOfTeams; ?>" required>
                </div>

                <div class="form-group">
                    <label for="startDate">Start Date</label>
                    <input type="date" id="startDate" name="startDate" value="<?php echo $data['tournament']->startDate; ?>" required>
                </div>

                <div class="form-group">
                    <label for="endDate">End Date</label>
                    <input type="date" id="endDate" name="endDate" value="<?php echo $data['tournament']->endDate; ?>" required>
                </div>

                <button type="submit" class="form-submitbutton" id="submitBtn">Update Tournament</button>
            </form>
        </div>
    </div>
</div>

<script>
    function disableSubmit(form) {
        const btn = form.querySelector('#submitBtn');
        btn.disabled = true;
        btn.innerText = 'Updating...';
    }
</script>
</body>
</html>