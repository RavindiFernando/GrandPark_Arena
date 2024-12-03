<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Manager</title>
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
            max-width: 600px;
            margin: auto;
            padding: 30px;
            background-color: #1c1c1c;
            border-radius: 10px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 95%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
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

        .error {
            color: red;
            text-align: center;
        }

        .success {
            color: green;
            text-align: center;
        }

        .form-invalid {
            color: #FF0000; /* Red color for error messages */
            font-size: 0.875rem; /* Slightly smaller font size */
            margin-top: 0px; /* Space between the input field and error message */
            margin-bottom: 15px; /* Bottom margin to separate from the next form field */
            display: block; /* Ensure error message is on its own line */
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
            background-color: #757474;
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

        .manager-list {
            max-width: 800px;
            margin: 30px auto;
        }

        .manager-list h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .manager-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .manager-card {
            background-color: #1c1c1c;
            padding: 20px;
            border-radius: 10px;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }

        .manager-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #555;
        }

        .manager-card h4 {
            margin: 10px 0;
        }

        .manager-card p {
            font-size: 0.9em;
            color: #ccc;
        }
    </style>
</head>

<body>
<div class="navbar" style="position: fixed; top: 0; width: 100%; z-index: 100;"></div>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->
</div>
<div class="manager-list">
    <h3>Current Managers</h3>
    <div class="manager-cards">
        <!-- Manager 1 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager1.png" alt="Manager 1 Photo">
            <h4>John Fernando</h4>
            <p>john@example.com</p>
        </div>

        <!-- Manager 2 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager2.jpg" alt="Manager 2 Photo">
            <h4>Kavindu Perera</h4>
            <p>kavindu@example.com</p>
        </div>

        <!-- Manager 3 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager3.jpg" alt="Manager 3 Photo">
            <h4>Malin Ekanayake</h4>
            <p>malin.brown@example.com</p>
        </div>
    </div>
</div>
<br/>
<div class="form-container">
        <h2>Add a New Manager</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>

        <form  method="POST" action="/GPA-FrontEnd/users/addManager" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo isset($data['name']) ? htmlspecialchars($data['name']) : ''; ?>" required>
            </div>
            <span class = "form-invalid"><?php echo isset($data['name_err']) ?  $data ['name_err']: '';?> </span>

            <div class="form-group">
                <label for="contactNumber">Contact Number</label>
                <input type="contactNumber" id="contactNumber" name="contactNumber" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" required>
            </div>
            <span class = "form-invalid"><?php echo isset($data['contactNumber_err']) ?  $data ['contactNumber_err']: '';?> </span>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" required>
            </div>
            <span class = "form-invalid"><?php echo isset($data['email_err']) ?  $data ['email_err']: '';?> </span>


            <div class="form-group">
                <label for="password">password</label>
                <input type="password" id="password" name="password" value="<?php echo isset($data['password']) ? htmlspecialchars($data['password']) : ''; ?>" required>
            </div>
            <span class = "form-invalid"><?php echo isset($data['password_err']) ?  $data ['password_err']: '';?> </span>

            <div class="form-group">
                <label for="password">Confirm password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" value="<?php echo isset($data['confirmPassword']) ? htmlspecialchars($data['confirmPassword']) : ''; ?>" required>
            </div>
            <span class = "form-invalid"><?php echo isset($data['confirmPassword_err']) ?  $data ['confirmPassword_err']: '';?> </span>

            <div class="form-buttons">
                <button type="submit">Add Manager</button>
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
                window.location.href = '<?php echo URLROOT; ?>/users/addManager';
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
</body>

</html>