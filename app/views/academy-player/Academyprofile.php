<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000;
            color: white;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            min-height: 400px;
            max-width: 800px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            display: flex;
            overflow: hidden;
            font-size: 20px;
            margin: 28px auto;
            background-color: #1c1c1c;
        }

        .profile-left {
            background-color:rgb(28, 28, 28);
            color: white;
            padding: 10px;
            text-align: center;
            width: 30%;
            flex-shrink: 0;
        }

        .profile-left img {
            border-radius: 10px;
            width: 100%;
            height: auto;
        }

        .profile-left h2,
        .profile-left p {
            margin-top: 15px;
        }

        .profile-right {
            background-color:rgb(34, 34, 34);
            padding: 20px;
            width: 70%;
            overflow: auto;
        }

        .profile-right h2 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 24px;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .profile-info label {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 0px;
        }

        .profile-info input,
        .profile-info select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color:rgb(38, 37, 37);
            color: white;
            width: 90%;
        }

        .profile-info input[readonly],
        .profile-info select[readonly] {
            background-color: #444;
        }

        .profile-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .profile-buttons button {
            background-color: #555;
            color: white;
            font-size: 16px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .profile-buttons button:hover {
            background-color: #777;
        }

        .profile-buttons button#updateBtn {
    display: none;
    background-color: #555;
    color: white;
    font-size: 16px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.success-message {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    display: none;
    animation: slideIn 0.5s ease-out;
    z-index: 1000;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}


/* Remove dropdown arrow from disabled select */
select:disabled {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: none !important;
    cursor: not-allowed;
}

/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    overflow: auto;
}

.modal-content {
    background-color: #2d2d2d;
    margin: 15% auto;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    max-width: 80%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    color: white;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover,
.close:focus {
    color: white;
    text-decoration: none;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #444;
    background-color: #333;
    color: white;
    box-sizing: border-box;
}

.form-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.form-buttons button {
    background-color: #555;
    color: white;
    font-size: 16px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.form-buttons button:hover {
    background-color: #777;
}

#resetPasswordBtn {
    background-color: #555;
    margin-right: auto;
}

#resetPasswordBtn:hover {
    background-color: #777;
}

.password-requirements {
    display: block;
    font-size: 12px;
    color: #aaa;
    margin-top: 5px;
}

.image-container {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
    }
    
    .image-edit-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 8px 5px;
        font-size: 14px;
        text-align: center;
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
        transition: opacity 0.3s ease;
        display: none;
    }
    </style>
</head>



<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>



<div class="profile-container">
<div class="profile-left">
<div class="image-container">
        <img id="profile-image" src="<?php echo isset($data['player']->image) ? '/GPA-FrontEnd/' . $data['player']->image : '/GPA-FrontEnd/public/images/empty.png'; ?>" alt="Player Image">
        <div class="image-edit-overlay" id="image-edit-overlay">
            <i class="fas fa-camera image-edit-icon"></i>Click to change photo
        </div>
    </div>
    <input type="file" id="image-upload" accept="image/*" style="display: none;">
        <h2><?php echo isset($data['player']) ? htmlspecialchars($data['player']->firstName . ' ' . $data['player']->lastName) : 'Name Not Available'; ?></h2>
        <p><?php echo isset($data['player']) ? htmlspecialchars($data['player']->playerId) : 'ID Not Available'; ?><br>
           <?php echo isset($data['player']) ? htmlspecialchars($data['player']->age) : '0'; ?> yrs</p>
    </div>

    <div class="profile-right">
        <h2>Player Profile</h2>
        <div class="profile-info">
            
            <label for="dob">Date of Birth</label>
            <input type="text" id="dob" value="<?php echo isset($data['player']) ? htmlspecialchars($data['player']->dateOfBirth) : ''; ?>" readonly disabled>

            <label for="gender">Gender</label>
            <select id="gender" readonly disabled>
                <option value="Male" <?php echo (isset($data['player']) && $data['player']->gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo (isset($data['player']) && $data['player']->gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo (isset($data['player']) && $data['player']->gender === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="parent-name">Parent Name</label>
<input type="text" id="parent-name" value="<?php echo isset($data['player']->parentName) ? htmlspecialchars($data['player']->parentName) : ''; ?>" readonly>

<label for="medical-issues">Medical Issues</label>
<input type="text" id="medical-issues" value="<?php echo isset($data['player']->medicalIssues) ? htmlspecialchars($data['player']->medicalIssues) : ''; ?>" readonly>


            <label for="phone-number">Phone Number</label>
            <input type="text" id="phone-number" value="<?php echo isset($data['player']) ? htmlspecialchars($data['player']->contactNumber) : ''; ?>" readonly>

            <label for="email">E-mail</label>
            <input type="email" id="email" value="<?php echo isset($data['player']) ? htmlspecialchars($data['player']->email) : ''; ?>" readonly >
        </div>
    





        <div class="profile-buttons">
    <button id="resetPasswordBtn">Reset Password</button>
    <button id="editBtn">Edit</button>
    <button id="updateBtn" disabled>Update</button>
</div>

        </div>
    </div>

    <!-- Password Reset Modal -->
<div id="passwordResetModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Reset Password</h2>
        <form id="passwordResetForm">
            <div class="form-group">
                <label for="currentPassword">Current Password</label>
                <input type="password" id="currentPassword" required>
            </div>
            <div class="form-group">
    <label for="newPassword">New Password</label>
    <input type="password" id="newPassword" required>
    <small class="password-requirements">
        Password must be at least 8 characters long and contain at least one uppercase letter, 
        one lowercase letter, one number, and one special character.
    </small>
</div>

            <div class="form-group">
                <label for="confirmPassword">Confirm New Password</label>
                <input type="password" id="confirmPassword" required>
            </div>
            <div class="form-buttons">
                <button type="submit" id="submitPasswordReset">Submit</button>
                <button type="button" id="cancelPasswordReset">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
    const editBtn = document.getElementById('editBtn');
    const updateBtn = document.getElementById('updateBtn');
    const inputs = document.querySelectorAll('.profile-info input, .profile-info select');
    const profileImage = document.getElementById('profile-image');
    const imageUpload = document.getElementById('image-upload');
    const imageEditOverlay = document.getElementById('image-edit-overlay');

    editBtn.addEventListener('click', () => {
        const editableInputs = document.querySelectorAll('.profile-info input:not(#email), .profile-info select');
        inputs.forEach(input => {
            input.removeAttribute('readonly');
            input.style.backgroundColor = '#222';
        });
        
        // Hide the Edit button
        editBtn.style.display = 'none';
        
        // Show the Update button
        updateBtn.style.display = 'block';
        updateBtn.disabled = false;

        // Show the edit overlay and make image clickable
        imageEditOverlay.style.display = 'block';
        imageEditOverlay.style.opacity = '1';
        profileImage.style.cursor = 'pointer';
        
        // Add click event to image
        profileImage.addEventListener('click', () => imageUpload.click());

        // Add change event to file input
        imageUpload.addEventListener('change', (e) => {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    profileImage.src = e.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    });

    updateBtn.addEventListener('click', async () => {
        // Hide the edit overlay when update is clicked
        imageEditOverlay.style.display = 'none';
        profileImage.style.cursor = 'default';
        
        // Rest of the update code remains the same
        const formData = new FormData();
        formData.append('playerId', "<?php echo $_SESSION['user_id']; ?>");
        formData.append('dateOfBirth', document.getElementById('dob').value);
        formData.append('gender', document.getElementById('gender').value);
        formData.append('contactNumber', document.getElementById('phone-number').value);
        formData.append('email', document.getElementById('email').value);
        formData.append('parentName', document.getElementById('parent-name').value);
        formData.append('medicalIssues', document.getElementById('medical-issues').value);
        
        if (imageUpload.files[0]) {
            formData.append('image', imageUpload.files[0]);
        }

        try {
            const response = await fetch('/GPA-FrontEnd/players/updateProfile2', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }

            const result = await response.json();
            
            if (result.status === 'success') {
                inputs.forEach(input => {
                    input.setAttribute('readonly', true);
                    input.style.backgroundColor = '#444';
                });
                updateBtn.disabled = true;
                updateBtn.style.display = 'none'; // Hide update button
                editBtn.style.display = 'block';  // Show edit button again
                
                // Show dynamic success message
                const successMessage = document.getElementById('successMessage');
                successMessage.textContent = "Profile updated successfully!";
                successMessage.style.display = 'block';
                
                // Hide message after 3 seconds
                setTimeout(() => {
                    successMessage.style.display = 'none';
                    window.location.reload();
                }, 3000);
            } else {
                throw new Error('Update failed');
            }
        } catch (error) {
            console.error('Error:', error);
            const successMessage = document.getElementById('successMessage');
            successMessage.textContent = "Error updating profile: " + error.message;
            successMessage.style.backgroundColor = "#f44336";
            successMessage.style.display = 'block';
            
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 3000);
        }
    });
</script>

    <script> 
        // Password Reset Modal
const resetPasswordBtn = document.getElementById('resetPasswordBtn');
const passwordResetModal = document.getElementById('passwordResetModal');
const closeModalBtn = document.querySelector('.close');
const cancelPasswordResetBtn = document.getElementById('cancelPasswordReset');
const passwordResetForm = document.getElementById('passwordResetForm');

// Open modal when Reset Password button is clicked
resetPasswordBtn.addEventListener('click', () => {
    passwordResetModal.style.display = 'block';
});

// Close modal when X is clicked
closeModalBtn.addEventListener('click', () => {
    passwordResetModal.style.display = 'none';
    passwordResetForm.reset();
});

// Close modal when Cancel button is clicked
cancelPasswordResetBtn.addEventListener('click', () => {
    passwordResetModal.style.display = 'none';
    passwordResetForm.reset();
});

// Close modal when clicking outside of it
window.addEventListener('click', (event) => {
    if (event.target === passwordResetModal) {
        passwordResetModal.style.display = 'none';
        passwordResetForm.reset();
    }
});

// Handle password reset form submission
passwordResetForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const successMessage = document.getElementById('successMessage');
    
    // Password validation
    if (newPassword.length < 8) {
        successMessage.textContent = "Password must be at least 8 characters long";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    if (!/[A-Z]/.test(newPassword)) {
        successMessage.textContent = "Password must contain at least one uppercase letter";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    if (!/[a-z]/.test(newPassword)) {
        successMessage.textContent = "Password must contain at least one lowercase letter";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    if (!/\d/.test(newPassword)) {
        successMessage.textContent = "Password must contain at least one number";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    if (!/[\W_]/.test(newPassword)) {
        successMessage.textContent = "Password must contain at least one special character";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    // Check if passwords match
    if (newPassword !== confirmPassword) {
        successMessage.textContent = "New passwords do not match!";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
    
    try {
        const response = await fetch('/GPA-FrontEnd/academyplayers/resetPassword', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                playerId: "<?php echo $_SESSION['user_id']; ?>",
                currentPassword: currentPassword,
                newPassword: newPassword
            })
        });
        
        // Check if response is OK before trying to parse JSON
        if (!response.ok) {
            throw new Error(`Server responded with status: ${response.status}`);
        }
        
        // Get the raw text response for debugging
        const responseText = await response.text();
        console.log("Raw response:", responseText);
        
        // Try to parse the response as JSON
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (jsonError) {
            console.error('JSON Parse Error:', jsonError);
            console.error('Raw Response:', responseText);
            throw new Error('Invalid response from server');
        }
        
        if (result.status === 'success') {
            successMessage.textContent = "Password updated successfully!";
            successMessage.style.backgroundColor = "#4CAF50";
            passwordResetModal.style.display = 'none';
            passwordResetForm.reset();
        } else {
            successMessage.textContent = result.message || "Error updating password!";
            successMessage.style.backgroundColor = "#f44336";
        }
        
        successMessage.style.display = 'block';
        
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000);
        
    } catch (error) {
        console.error('Error:', error);
        successMessage.textContent = "Error updating password: " + error.message;
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000);
    }
});


    </script>

<div id="successMessage" class="success-message"></div>


</body>

</html>
