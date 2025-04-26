<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Manager | GPA Admin</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #121212;
            color: white;
            margin: 0;
            padding: 0;
        }

        .page-container {
            padding: 10px;
            max-width: 1200px;
            margin: 1px auto 0;
        }

        .page-title {
            text-align: center;
            margin-bottom: 10px;
        }

        .page-title h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #fff;
        }

        .page-title p {
            color: #aaa;
            font-size: 16px;
        }

        .content-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .managers-section {
            flex: 1;
            min-width: 300px;
            max-width: 50%;
        }

        .form-section {
            flex: 1;
            min-width: 300px;
            max-width: 50%;
        }

        .section-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }

        .manager-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .manager-card {
            background-color: #1e1e1e;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .manager-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }

        .manager-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-bottom: 1px solid #333;
        }

        .manager-info {
            padding: 15px;
        }

        .manager-info h4 {
            margin: 0 0 5px;
            font-size: 18px;
            color: #fff;
        }

        .manager-info p {
            margin: 0;
            color: #aaa;
            font-size: 14px;
        }

        .form-container {
            background-color: #1e1e1e;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #ddd;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            background-color: #2c2c2c;
            border: 1px solid #444;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #666;
            box-shadow: 0 0 0 2px rgba(100, 100, 100, 0.25);
            outline: none;
        }

        .form-invalid {
            color: #ff5252;
            font-size: 14px;
            margin-top: 5px;
        }

        .form-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: rgb(6, 6, 6);
            color: white;
        }

        .btn-primary:hover {
            background-color: rgb(19, 19, 19);
        }

        .btn-secondary {
            background-color: #555;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #444;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background-color: #2c2c2c;
            margin: 15% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content h4 {
            margin-top: 0;
            color: #fff;
            font-size: 24px;
            text-align: center;
        }

        .modal-content p {
            color: #ddd;
            font-size: 16px;
            text-align: center;
            margin: 20px 0;
        }

        .modal-footer {
            text-align: center;
        }

        .modal-close {
            background-color: #4CAF50;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal-close:hover {
            background-color: #3e9142;
        }

        /* Custom scrollbar for the manager grid */
        .manager-grid::-webkit-scrollbar {
            width: 8px;
        }

        .manager-grid::-webkit-scrollbar-track {
            background: #1e1e1e;
            border-radius: 10px;
        }

        .manager-grid::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 10px;
        }

        .manager-grid::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        @media (max-width: 992px) {
            .content-wrapper {
                flex-direction: column;
            }

            .managers-section,
            .form-section {
                max-width: 100%;
            }

            .manager-grid {
                max-height: 400px;
            }
        }

        @media (max-width: 768px) {
            .page-container {
                padding: 20px;
            }
        }

        .manager-actions {
            margin-top: 15px;
            display: flex;
            justify-content: flex-end;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 6px 12px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .delete-btn:hover {
            background-color: #d32f2f;
        }

        /* Delete confirmation modal */
        .delete-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            animation: fadeIn 0.3s ease;
        }

        .delete-modal-content {
            background-color: #2c2c2c;
            margin: 15% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
            animation: slideIn 0.3s ease;
        }

        .delete-modal-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
        }

        .delete-confirm-btn {
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        .delete-cancel-btn {
            background-color: #555;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        /* Flash message styles */
        .flash-success {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeOut 5s forwards;
        }

        .flash-error {
            background-color: #f44336;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeOut 5s forwards;
        }

        @keyframes fadeOut {
            0% {
                opacity: 1;
            }

            70% {
                opacity: 1;
            }

            100% {
                opacity: 0;
            }
        }

        #msg-flash {
            margin-bottom: 20px;
        }

        /* Password toggle icon styles */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 65%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            z-index: 10;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #fff;
        }

        .form-group {
            position: relative;
        }

       

    </style>
</head>

<body>

    <?php include APPROOT . '/views/components/navbar.php'; ?>


    <div class="page-container">
        <div class="page-title">
            <h1>Manager Administration</h1>
            <p>Add and manage staff with administrative access to the GPA system</p>
        </div>
        <?php flash('admin_message'); ?>

        <div class="content-wrapper">
            <!-- In the managers section of the view -->
            <div class="managers-section">
                <div class="section-header">
                    <h2>Current Managers</h2>
                </div>
                <div class="manager-grid">
                    <?php if (!empty($data['managers'])) : ?>
                        <?php foreach ($data['managers'] as $manager) : ?>
                            <div class="manager-card">
                                <img src="/GPA-FrontEnd/public/<?php echo !empty($manager->profileImage) ? $manager->profileImage : 'uploads/managers/default.png'; ?>"
                                    alt="Manager Photo" class="manager-image">
                                <div class="manager-info">
                                    <h4><?php echo htmlspecialchars($manager->name); ?></h4>
                                    <p><?php echo htmlspecialchars($manager->email); ?></p>
                                    <p><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($manager->contactNumber); ?></p>
                                    <div class="manager-actions">
                                        <button type="button" class="delete-btn" onclick="confirmDelete('<?php echo $manager->managerId; ?>', '<?php echo htmlspecialchars($manager->name); ?>')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-center">No managers found</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-section">
                <div class="section-header">
                    <h2>Add New Manager</h2>
                </div>
                <div class="form-container">
                    <form method="POST" action="/GPA-FrontEnd/Admin/addManagers" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" maxlength="100" class="form-control" value="<?php echo isset($data['name']) ? htmlspecialchars($data['name']) : ''; ?>" placeholder="Enter manager's full name">
                            <span class="form-invalid"><?php echo isset($data['name_err']) ? $data['name_err'] : ''; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="contactNumber">Contact Number</label>
                            <input type="text" id="contactNumber" name="contactNumber" maxlength="10" class="form-control" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" placeholder="Enter contact number">
                            <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ? $data['contactNumber_err'] : ''; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" maxlength="100" class="form-control" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" placeholder="Enter email address">
                            <span class="form-invalid"><?php echo isset($data['email_err']) ? $data['email_err'] : ''; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password">
                            <span class="form-invalid"><?php echo isset($data['password_err']) ? $data['password_err'] : ''; ?></span>
                        </div>


                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm password">
                            <span class="form-invalid"><?php echo isset($data['confirmPassword_err']) ? $data['confirmPassword_err'] : ''; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="profileImage">Profile Image (Optional)</label>
                            <input type="file" id="profileImage" name="image" maxlength="400" class="form-control" accept="image/*">
                        </div>

                        <div class="form-buttons">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='/GPA-FrontEnd/Pages/admindashboard'">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Manager</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>


    </div>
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

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="delete-modal">
        <div class="delete-modal-content">
            <h4>Confirm Deletion</h4>
            <p id="deleteConfirmMessage">Are you sure you want to delete this manager?</p>
            <div class="delete-modal-actions">
                <button class="delete-cancel-btn" onclick="closeDeleteModal()">Cancel</button>
                <form id="deleteManagerForm" method="POST" action="">
                    <button type="submit" class="delete-confirm-btn">Delete</button>
                </form>
            </div>
        </div>
    </div>


    <script>
        // Password visibility toggle functionality
        function setupPasswordToggle(passwordFieldId, toggleIconId) {
            const passwordField = document.getElementById(passwordFieldId);
            const toggleIcon = document.createElement('i');
            toggleIcon.id = toggleIconId;
            toggleIcon.className = 'fas fa-eye-slash password-toggle';
            toggleIcon.style.position = 'absolute';
            toggleIcon.style.right = '15px';
            toggleIcon.style.top = '65%';
            toggleIcon.style.transform = 'translateY(-50%)';
            toggleIcon.style.cursor = 'pointer';
            toggleIcon.style.color = '#aaa';

            // Insert the icon after the password field
            passwordField.parentNode.style.position = 'relative';
            passwordField.parentNode.appendChild(toggleIcon);

            // Add event listener to toggle password visibility
            toggleIcon.addEventListener('click', function() {
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    toggleIcon.className = 'fas fa-eye password-toggle';
                } else {
                    passwordField.type = 'password';
                    toggleIcon.className = 'fas fa-eye-slash password-toggle';
                }
            });
        }

        // Setup password toggles when the document is loaded
        document.addEventListener('DOMContentLoaded', function() {
            setupPasswordToggle('password', 'togglePassword');
            setupPasswordToggle('confirmPassword', 'toggleConfirmPassword');
        });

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
                window.location.href = '<?php echo URLROOT; ?>/Admin/addManagers';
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

        // Delete confirmation functions
        function confirmDelete(managerId, managerName) {
            document.getElementById('deleteConfirmMessage').textContent = `Are you sure you want to delete ${managerName}?`;
            // Update this to match your URL pattern
            document.getElementById('deleteManagerForm').action = `/GPA-FrontEnd/Admin/deleteManager/${managerId}`;
            document.getElementById('deleteConfirmModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteConfirmModal').style.display = 'none';
        }

        // Close delete modal when clicking outside
        window.onclick = function(event) {
            const deleteModal = document.getElementById('deleteConfirmModal');
            const feedbackModal = document.getElementById('feedbackModal');

            if (event.target == deleteModal) {
                closeDeleteModal();
            }

            if (event.target == feedbackModal) {
                closeModal();
            }
        }


        // Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    let valid = true;
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const contactNumber = document.getElementById('contactNumber');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');

    // Clear previous error messages
    document.querySelectorAll('.form-invalid').forEach(el => el.textContent = '');

    // Validate name
    if (name.value.trim() === '') {
        document.querySelector('[for="name"] + input + .form-invalid').textContent = 'Name is required';
        valid = false;
    }

    // Validate email
    if (email.value.trim() === '') {
        document.querySelector('[for="email"] + input + .form-invalid').textContent = 'Email is required';
        valid = false;
    } else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email.value.trim())) {
        document.querySelector('[for="email"] + input + .form-invalid').textContent = 'Please enter a valid email address';
        valid = false;
    }

    // Validate contact number
    if (contactNumber.value.trim() === '') {
        document.querySelector('[for="contactNumber"] + input + .form-invalid').textContent = 'Contact number is required';
        valid = false;
    } else if (!/^[0-9+\s-]{10,15}$/.test(contactNumber.value.trim())) {
        document.querySelector('[for="contactNumber"] + input + .form-invalid').textContent = 'Please enter a valid contact number';
        valid = false;
    }

    // Validate password
    if (password.value.trim() === '') {
        document.querySelector('[for="password"] + input + .form-invalid').textContent = 'Password is required';
        valid = false;
    } else {
        // Check password length
        if (password.value.length < 8) {
            document.querySelector('[for="password"] + input + .form-invalid').textContent = 'Password must be at least 8 characters';
            valid = false;
        } 
        // Check for uppercase letter
        else if (!/[A-Z]/.test(password.value)) {
            document.querySelector('[for="password"] + input + .form-invalid').textContent = 'Password must contain at least one uppercase letter';
            valid = false;
        }
        // Check for number
        else if (!/[0-9]/.test(password.value)) {
            document.querySelector('[for="password"] + input + .form-invalid').textContent = 'Password must contain at least one number';
            valid = false;
        }
        // Check for special character
        else if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password.value)) {
            document.querySelector('[for="password"] + input + .form-invalid').textContent = 'Password must contain at least one special character';
            valid = false;
        }
    }

    // Validate confirm password
    if (confirmPassword.value.trim() === '') {
        document.querySelector('[for="confirmPassword"] + input + .form-invalid').textContent = 'Please confirm your password';
        valid = false;
    } else if (password.value !== confirmPassword.value) {
        document.querySelector('[for="confirmPassword"] + input + .form-invalid').textContent = 'Passwords do not match';
        valid = false;
    }

    // Prevent form submission if validation fails
    if (!valid) {
        e.preventDefault();
    }
});

    </script>
</body>

</html>