<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Tournament</title>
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
                <form class="team-registration-form" action="<?php echo URLROOT; ?>/TournamentController/create" method="POST" id="tournamentForm">
                    <div class="form-group">
                        <label for="tournamentName">Tournament Name</label>
                        <input type="text" id="tournamentName" name="tournamentName" value="<?php echo isset($data['tournamentName']) ? $data['tournamentName'] : ''; ?>" required>
                        <?php if (!empty($data['name_err'])) : ?>
                            <span class="error-message"><?php echo $data['name_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" id="category" name="category" value="<?php echo isset($data['category']) ? $data['category'] : ''; ?>" required>
                        <?php if (!empty($data['category_err'])) : ?>
                            <span class="error-message"><?php echo $data['category_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="noOfTeams">No of Teams</label>
                        <input type="number" id="noOfTeams" name="noOfTeams" value="<?php echo isset($data['noOfTeams']) ? $data['noOfTeams'] : ''; ?>" required>
                        <?php if (!empty($data['teams_err'])) : ?>
                            <span class="error-message"><?php echo $data['teams_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="startDate">Start Date</label>
                        <input type="date" id="startDate" name="startDate" value="<?php echo isset($data['startDate']) ? $data['startDate'] : ''; ?>" required>
                        <?php if (!empty($data['startDate_err'])) : ?>
                            <span class="error-message"><?php echo $data['startDate_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="endDate">End Date</label>
                        <input type="date" id="endDate" name="endDate" value="<?php echo isset($data['endDate']) ? $data['endDate'] : ''; ?>" required>
                        <span id="dateError" class="error-message" style="display: none;">End date must be after start date</span>
                        <?php if (!empty($data['endDate_err'])) : ?>
                            <span class="error-message"><?php echo $data['endDate_err']; ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="form-submitbutton">Create Tournament</button>
                </form>
            </div>
        </div>
    </div>   

    <!-- Popup and Overlay -->
    <div class="overlay" id="overlay"></div>
    <div class="popup" id="successPopup">
        <div class="popup-content">
            <h3>Success!</h3>
            <p>Tournament Registered Successfully</p>
        </div>
        <button class="popup-button" id="closePopup">OK</button>
    </div>

    <script>
        // Check if tournament name exists
        document.getElementById('tournamentName').addEventListener('blur', function() {
            const tournamentName = this.value.trim();
            if (tournamentName) {
                // Remove any existing error message
                const existingError = this.parentNode.querySelector('.name-error');
                if (existingError) {
                    existingError.remove();
                }
                
                // Check if tournament name exists
                fetch(`<?php echo URLROOT; ?>/TournamentController/checkTournamentName?name=${encodeURIComponent(tournamentName)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            // Show error message
                            const errorSpan = document.createElement('span');
                            errorSpan.className = 'name-error error-message';
                            errorSpan.textContent = 'A tournament with this name already exists';
                            this.parentNode.insertBefore(errorSpan, this.nextSibling);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        document.getElementById('tournamentForm').addEventListener('submit', function(event) {
            // Check if tournament name error exists
            const nameError = this.querySelector('.name-error');
            if (nameError) {
                event.preventDefault();
                return;
            }
            
            const startDate = new Date(document.getElementById('startDate').value);
            const endDate = new Date(document.getElementById('endDate').value);
            const dateError = document.getElementById('dateError');
            
            if (endDate <= startDate) {
                event.preventDefault();
                dateError.style.display = 'block';
            } else {
                dateError.style.display = 'none';
                
                // Intercept the form submission
                event.preventDefault();
                
                // Create form data and send via AJAX
                const formData = new FormData(this);
                
                fetch('<?php echo URLROOT; ?>/TournamentController/create', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    // Show success popup
                    document.getElementById('overlay').style.display = 'block';
                    document.getElementById('successPopup').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });

        // Real-time validation when end date changes
        document.getElementById('endDate').addEventListener('change', function() {
            const startDate = new Date(document.getElementById('startDate').value);
            const endDate = new Date(this.value);
            const dateError = document.getElementById('dateError');
            
            if (startDate && endDate && endDate <= startDate) {
                dateError.style.display = 'block';
            } else {
                dateError.style.display = 'none';
            }
        });

        // When start date changes, validate end date if it's already set
        document.getElementById('startDate').addEventListener('change', function() {
            const endDateField = document.getElementById('endDate');
            if (endDateField.value) {
                const startDate = new Date(this.value);
                const endDate = new Date(endDateField.value);
                const dateError = document.getElementById('dateError');
                
                if (endDate <= startDate) {
                    dateError.style.display = 'block';
                } else {
                    dateError.style.display = 'none';
                }
            }
        });
        
        // Close popup and redirect
        document.getElementById('closePopup').addEventListener('click', function() {
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('successPopup').style.display = 'none';
            
            // Redirect to tournaments page after closing popup
            window.location.href = '<?php echo URLROOT; ?>/tournaments/Table_scheduleMatch';
        });
    </script>
</body>

</html>