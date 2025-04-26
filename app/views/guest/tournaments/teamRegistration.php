<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Reset Styles */
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #000; /* Black background */
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .navbar {
            width: 100%;
            margin-bottom: 20px;
            position: fixed;
            top: 0;
            background-color: #000; /* Ensure the navbar has a background color */
            z-index: 1000; /* Ensure the navbar is above other content */
        }

        .team-registration-container {
            margin-top: 100px;
            display: flex;
            background-color: #1a1a1a; /* Dark gray background */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.1);
            padding: 20px;
            width: 80%;
            max-width: 900px;
            justify-content: space-between;
            align-items: flex-start;
            border: 1px solid #333;
        }

        .team-registration-form {
            display: flex;
            flex-direction: column;
            width: 60%;
            gap: 15px;
        }

        .team-registration-form h2 {
            text-align: left;
            color: #e0e0e0; /* Light gray text */
            margin-bottom: 10px;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.1);
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            color: #b0b0b0; /* Light gray text */
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            padding: 10px;
            background-color: #2a2a2a; /* Darker input fields */
            border: 1px solid #444;
            border-radius: 5px;
            font-size: 14px;
            width: 90%;
            color: #e0e0e0; /* Light text */
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #555;
            outline: none;
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
        }

        .form-group input::placeholder,
        .form-group select::placeholder {
            color: #666; /* Dark gray placeholder text */
        }

        .form-submitbutton {
            background-color: #333;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: bold;
            width: 90%;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .form-submitbutton:hover {
            background-color: #444;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .payment-image {
            position: relative;
            background-color: #000;
            width: 450px;
            height: 800px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 10px 50px rgba(0, 0, 0, 0.5);
            perspective: 1000px;
            transition: transform 0.5s ease;
        }

        .payment-image img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transform-origin: center center;
            transition: transform 0.5s ease, filter 0.3s ease;
        }

        /* 3D Hover Effect */
        .payment-image:hover img {
            transform: rotateY(10deg) scale(1.1); /* Rotate and scale the image */
            filter: brightness(1.2);
        }

        /* Floating effect */
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .payment-image img {
            animation: float 4s ease-in-out infinite;
        }

        .error-message {
            color: #ff5555; /* Bright red for errors */
            font-weight: bold;
            margin-top: 10px;
            text-shadow: 0 0 5px rgba(255, 0, 0, 0.2);
        }

        /* Option styles */
        select option {
            background-color: #2a2a2a;
            color: #e0e0e0;
        }

        /* Success Popup Styles */
        .success-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #222;
            color: white;
            padding: 20px 30px;
            border-radius: 8px;
            border: 1px solid #444;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            z-index: 1100;
            display: none;
            text-align: center;
            animation: fadeIn 0.3s ease-out;
        }

        .success-popup.show {
            display: block;
        }

        .success-popup i {
            font-size: 50px;
            color: #4CAF50;
            margin-bottom: 15px;
            display: block;
        }

        .success-popup h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #e0e0e0;
        }

        .success-popup p {
            margin-bottom: 20px;
            color: #b0b0b0;
        }

        .success-popup button {
            background-color: #333;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
        }

        .success-popup button:hover {
            background-color: #444;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        /* Overlay for popup background */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1050;
            display: none;
        }

        .popup-overlay.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>

    <div class="team-registration-container">
        <form class="team-registration-form" action="<?php echo URLROOT; ?>/Team/register" method="POST" id="teamRegistrationForm">
            <h2>Register Your Team</h2>
            <div class="form-group">
                <label for="Tournament">Tournament</label>
                <select id="Tournament" name="Tournament" required>
                    <option value="" disabled selected>Select Tournament</option>
                    <?php foreach ($data['tournaments'] as $tournament): ?>
                        <option value="<?php echo $tournament->tournamentID; ?>"><?php echo $tournament->tournamentName; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" id="TournamentName" name="TournamentName">
            </div>
            <div class="form-group">
                <label for="Team_name">Team Name</label>
                <input type="text" id="Team_name" name="Team_name" placeholder="Enter team name" required>
            </div>
            <div class="form-group">
                <label for="Category">Category</label>
                <input type="text" id="Category" name="Category" placeholder="Enter category" required>
            </div>
            <div class="form-group">
                <label for="No_of_Players">Number of Players</label>
                <input type="number" id="No_of_Players" name="No_of_Players" placeholder="Enter number of players" min="1" max="50" required>
            </div>
            <div class="form-group">
                <label for="Captain_Name">Captain Name</label>
                <input type="text" id="Captain_Name" name="Captain_Name" placeholder="Enter captain's name" required>
            </div>
            <div class="form-group">
                <label for="Manager_Name">Manager Name</label>
                <input type="text" id="Manager_Name" name="Manager_Name" placeholder="Enter manager's name" required>
            </div>
            <div class="form-group">
                <label for="Manager_Contact_No">Manager Contact Number</label>
                <input type="tel" id="Manager_Contact_No" name="Manager_Contact_No" placeholder="Enter contact number (10 digits)" pattern="[0-9]{10}" required>
            </div>
            <div class="form-group">
                <label for="Manager_Email">Manager Email</label>
                <input type="email" id="Manager_Email" name="Manager_Email" placeholder="Enter email address" required>
            </div>
            <div class="error-message">
                <p><?php echo isset($data['contact_err']) ? $data['contact_err'] : ''; ?></p>
                <p><?php echo isset($data['email_err']) ? $data['email_err'] : ''; ?></p>
                <p><?php echo isset($data['players_err']) ? $data['players_err'] : ''; ?></p>
                <p><?php echo isset($data['team_err']) ? $data['team_err'] : ''; ?></p>
                <p><?php echo isset($data['tournament_err']) ? $data['tournament_err'] : ''; ?></p>
                <p><?php echo isset($data['category_err']) ? $data['category_err'] : ''; ?></p>
                <p><?php echo isset($data['captain_err']) ? $data['captain_err'] : ''; ?></p>
                <p><?php echo isset($data['manager_err']) ? $data['manager_err'] : ''; ?></p>
                <p><?php echo isset($data['db_err']) ? $data['db_err'] : ''; ?></p>
            </div>
            <button type="submit" class="form-submitbutton">Submit</button>
            <!-- Add hidden field to detect AJAX submission -->
            <input type="hidden" name="ajax_submit" id="ajax_submit" value="0">
        </form>

        <div class="payment-image">
            <img src="/GPA-FrontEnd/public/images/teamregister1.jpg" alt="Payment Image">
        </div>
    </div>

    <!-- Success Popup -->
    <div class="popup-overlay" id="popupOverlay"></div>
    <div class="success-popup" id="successPopup">
        <i class="fas fa-check-circle"></i>
        <h3>Success!</h3>
        <p>Request Sent Successfully</p>
        <button id="closePopup">OK</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Populate the Tournament Name field
            const tournamentSelect = document.getElementById('Tournament');
            const tournamentNameInput = document.getElementById('TournamentName');
            
            tournamentSelect.addEventListener('change', function() {
                const selectedOption = tournamentSelect.options[tournamentSelect.selectedIndex];
                tournamentNameInput.value = selectedOption.text;
            });

            // Form submission handling with AJAX
            const form = document.getElementById('teamRegistrationForm');
            const successPopup = document.getElementById('successPopup');
            const popupOverlay = document.getElementById('popupOverlay');
            const closePopupBtn = document.getElementById('closePopup');
            
            form.addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent normal form submission
                
                // Set the ajax_submit flag
                document.getElementById('ajax_submit').value = '1';
                
                // Create form data object
                const formData = new FormData(form);
                
                // Make AJAX request
                fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    // Check if there are error messages in the response
                    const parser = new DOMParser();
                    const htmlDoc = parser.parseFromString(data, 'text/html');
                    const errorMessages = htmlDoc.querySelectorAll('.error-message p');
                    
                    let hasErrors = false;
                    errorMessages.forEach(message => {
                        if (message.textContent.trim() !== '') {
                            hasErrors = true;
                        }
                    });
                    
                    if (!hasErrors) {
                        // If no errors, show success popup
                        showSuccessPopup();
                        // Reset the form
                        form.reset();
                    } else {
                        // If there are errors, update the page with error messages
                        document.querySelector('.error-message').innerHTML = '';
                        errorMessages.forEach(message => {
                            if (message.textContent.trim() !== '') {
                                document.querySelector('.error-message').appendChild(message.cloneNode(true));
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
            
            // Function to show success popup
            function showSuccessPopup() {
                successPopup.classList.add('show');
                popupOverlay.classList.add('show');
            }
            
            // Close popup when clicking the OK button
            closePopupBtn.addEventListener('click', function() {
                successPopup.classList.remove('show');
                popupOverlay.classList.remove('show');
            });
            
            // Close popup when clicking outside
            popupOverlay.addEventListener('click', function() {
                successPopup.classList.remove('show');
                popupOverlay.classList.remove('show');
            });
        });
    </script>
</body>
</html>