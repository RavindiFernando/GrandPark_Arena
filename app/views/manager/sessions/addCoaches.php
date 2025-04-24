<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Coach</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000;
            color: white;
            padding: 20px;
  
        }

        .form-container {
            width: 400px;
            max-width: 600px;
            margin-top: 100px;
            margin: auto;
            padding: 30px;
            background-color: transparent;
            border-radius: 10px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgb(144, 0, 0);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color:rgb(68, 68, 68);
            margin: 15% auto;
            padding: 20px;
            justify-content: center;
            border-radius: 8px;
            width: 80%;
            max-width: 500px;
            color: white;
        }

        .modal-footer {
            text-align: center;
            margin-top: 20px;
        }

        .modal-close {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .form-group input,
        .form-group textarea {
            width: 95%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color:rgb(39, 39, 39);
            color: white;
        }

        .form-group input[type="file"] {
            padding: 5px;
        }

        .form-buttons {
            display: flex;
            justify-content: center;
        }

        .form-buttons button {
            background-color: #555;
            font-weight: 600;
            font-size: 16px;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
            transition: 0.3s;
        }

        .form-buttons button:hover {
            background-color: #777;
        }

        .coach-list {
            max-width: 1000px;
            margin: 30px auto;
        }

        .coach-list h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .coach-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .coach-card {
            background-color: #1c1c1c;
            padding: 20px;
            border-radius: 10px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }

        .coach-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #555;
        }

        .coach-card h4 {
            margin: 10px 0 5px;
        }

        .coach-card p {
            font-size: 0.9em;
            color: #ccc;
        }

    
    
    .form-invalid {
        color: #ff4040;
        font-size: 14px;
        display: block;
        margin-top: 5px;
        margin-bottom: 10px;
        padding-left: 5px;
    }

    

    .form-group {
        position: relative;
    }

    .form-group input.error,
    .form-group textarea.error {
        border: 1px solid #ff4040;
    }


    </style>
</head>

<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <style>
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
    </style>
<!--     <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
</div>
<br/>
<br/>
<br/>
<br/>


       <!-- <div class="coach-card">
            <img src="/GPA-FrontEnd/public/images/coach1.jpeg" alt="Coach 1">
            <h4>Vajira Sampath</h4>
            <p>Specialty: Batting, Wicket Keeping, Fielding</p>
            <p>Charge: 2000/hr</p>
        </div>

    
        <div class="coach-card">
            <img src="/GPA-FrontEnd/public/images/coach2.webp" alt="Coach 2">
            <h4>John Doe</h4>
            <p>Specialty: Bowling, Batting</p>
            <p>Charge: 2200/hr</p>
        </div>


        <div class="coach-card">
            <img src="/GPA-FrontEnd/public/images/coach3.webp" alt="Coach 3">
            <h4>Alice Johnson</h4>
            <p>Specialty: Fielding, Batting</p>
            <p>Charge: 2700/hr</p>
        </div>  -->
        
<div class="form-container">
    <h2>Add a New Coach</h2>
    <!-- <?php if (isset($data['debugInfo']) && !empty($data['debugInfo'])): ?>
        <div style="background-color: #333; color: #fff; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <h3>Debug Information:</h3>
            <pre><?php echo htmlspecialchars($data['debugInfo']); ?></pre>
        </div>
    <?php endif; ?> -->
    <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>

    <form action="<?php echo URLROOT; ?>/users/addCoach" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo isset($data['name']) ? htmlspecialchars($data['name']) : ''; ?>" maxlength="100" required>
            
        </div>
        <span class="form-invalid"><?php echo isset($data['name_err']) ?  $data['name_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="specialties">Specialties</label>
            <textarea id="specialties" name="specialties" rows="2" required><?php 
        echo isset($data['specialties']) ? htmlspecialchars($data['specialties']) : ''; 
    ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['specialties_err']) ?  $data['specialties_err'] : ''; ?> </span>
        
        <div class="form-group">
            <label for="credentials">Credentials</label>
            <textarea id="credentials" name="credentials" rows="3"  required><?php 
                echo isset($data['credentials']) ? htmlspecialchars($data['credentials']) : ''; 
            ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['credentials_err']) ?  $data['credentials_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="chargePerHour">Charge per Hour (Rs.)</label>
            <input type="number" id="chargePerHour" name="chargePerHour" step="0.01" value="<?php echo isset($data['chargePerHour']) ? htmlspecialchars($data['chargePerHour']) : ''; ?>"required>
        </div>
        <span class="form-invalid"><?php echo isset($data['chargePerHour_err']) ?  $data['chargePerHour_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"  required><?php 
        echo isset($data['description']) ? htmlspecialchars($data['description']) : ''; 
    ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['description_err']) ?  $data['description_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="contactNumber">Contact Number</label>
            <input type="text" id="contactNumber" name="contactNumber" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" maxlength="10" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ?  $data['contactNumber_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['email_err']) ?  $data['email_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['password_err']) ?  $data['password_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['confirmPassword_err']) ?  $data['confirmPassword_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="image">Profile Image</label>
            <input type="file" id="image" name="image" accept="image/*" value="<?php echo isset($data['image']) ? htmlspecialchars($data['image']) : ''; ?>" maxlength="255" required>
        </div>

        <div class="form-buttons">
            <button type="submit">Add Coach</button>
        </div>
    </form>
</div>


    <!-- Modal Structure -->
    <div id="feedbackModal" class="modal">
            <div class="modal-content">
                <h4 id="modalTitle"></h4>
                <p id="modalMessage"></p>
                <div class="modal-footer">
                    <button class="modal-close" onclick="closeModal()">OK</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Function to show modal
        function showModal(title, message) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMessage').textContent = message;
            document.getElementById('feedbackModal').style.display = 'block';
        }

        // Function to close modal
        function closeModal() {
            document.getElementById('feedbackModal').style.display = 'none';
            // Redirect if it was a success message
            if (document.getElementById('modalTitle').textContent === 'Success') {
                window.location.href = '<?php echo URLROOT; ?>/users/addCoach';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('feedbackModal')) {
                closeModal();
            }
        }

        // Show modal if feedback exists
        <?php if (isset($data['feedback'])) : ?>
            document.addEventListener('DOMContentLoaded', function() {
                showModal(
                    "<?php echo htmlspecialchars($data['feedback']['title']); ?>",
                    "<?php echo htmlspecialchars($data['feedback']['message']); ?>"
                );
            });
        <?php endif; ?>
    </script>
</div>
</body>

</html>
