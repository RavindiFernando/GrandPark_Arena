<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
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
            min-height: 500px;
            max-width: 800px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            display: flex;
            overflow: hidden;
            font-size: 20px;
            margin: 22px auto;
            background-color: #1c1c1c;
        }

        .profile-left {
            background-color: #333;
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

        .profile-right {
            background-color: #252525;
            padding: 20px;
            width: 70%;
            overflow: auto;
        }
        .profile-right h2 {
            margin-bottom: 10px;
            font-size: 25px;
        }

        .profile-right label {
            font-weight: 400;
            font-size: medium;
            margin-bottom: 5px;
            display: block;
        }
        .profile-info input,
        .profile-info textarea {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
            color: white;
            width: 90%;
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
            padding: 6px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
        }

        .profile-buttons button#updateBtn {
    display: none;
    background-color: #555;
    color: white;
    font-size: 14px;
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
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #252525;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #444;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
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
        margin-bottom: 50px;
    }
    
    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s;
        border-radius: 10px;
        pointer-events: none;
    }
    
    .image-overlay i {
        font-size: 24px;
        margin-bottom: 5px;
    }
    
    .image-overlay span {
        font-size: 14px;
    }

    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    
    <div class="profile-container">
    <div class="profile-left">
    <div class="image-container">
        <img id="profile-image" src="<?php echo isset($data['coach']->image) && !empty($data['coach']->image) ? $data['coach']->image : '/GPA-FrontEnd/public/images/empty.png'; ?>" alt="Coaching Image">
        <div id="image-overlay" class="image-overlay">
            <i class="fas fa-camera"></i>
            <span>Click to change</span>
        </div>
    </div>
    
    <input type="file" id="image-upload" accept="image/*" style="display: none;">
        <p><?php echo isset($data['coach']) ? htmlspecialchars($data['coach']->coachId) : 'ID Not Available'; ?><br>
           <?php echo isset($data['coach']) ? htmlspecialchars($data['coach']->name) : '-'; ?> </p>
    </div>

        <div class="profile-right">
            <h2>Coach Profile</h2>
            <div class="profile-info">
                <label for="specialties">Specialties</label>
                <textarea id="specialties" rows="2" readonly><?php echo htmlspecialchars($data['coach']->specialties); ?></textarea>

                <label for="credentials">Credentials</label>
                <textarea id="credentials" rows="3" readonly><?php echo htmlspecialchars($data['coach']->credentials); ?></textarea>

                <label for="charge-per-hour">Charge per Hour</label>
                <input type="text" id="charge-per-hour" value="<?php echo htmlspecialchars($data['coach']->chargePerHour); ?>" readonly>

                <label for="description">Description</label>
                <textarea id="description" rows="4" readonly><?php echo htmlspecialchars($data['coach']->description); ?></textarea>

                <label for="contact-number">Contact Number</label>
                <input type="text" id="contact-number" value="<?php echo htmlspecialchars($data['coach']->contactNo); ?>" readonly>
                <p></p>
                <label for="email">E-mail</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($data['coach']->email); ?>" readonly >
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
        const inputs = document.querySelectorAll('.profile-info input, .profile-info textarea');
        const profileImage = document.getElementById('profile-image');
        const imageUpload = document.getElementById('image-upload');

        editBtn.addEventListener('click', () => {
    inputs.forEach(input => {
        input.removeAttribute('readonly');
        input.style.backgroundColor = '#222';
    });
    
    // Show update button and hide edit button
    updateBtn.style.display = 'block'; 
    updateBtn.disabled = false;
    editBtn.style.display = 'none'; // Hide the edit button
    
    // Show the image overlay
    const imageOverlay = document.getElementById('image-overlay');
        imageOverlay.style.opacity = '1';
        imageOverlay.style.pointerEvents = 'auto';

    profileImage.style.cursor = 'pointer';

    // Add hover effect for the image
    const imageContainer = document.querySelector('.image-container');
        imageContainer.addEventListener('mouseenter', () => {
            imageOverlay.style.opacity = '1';
        });
        
        imageContainer.addEventListener('mouseleave', () => {
            imageOverlay.style.opacity = '0.7';
        });

    profileImage.addEventListener('click', () => imageUpload.click());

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
    const formData = new FormData();
    formData.append('coachId', "<?php echo $_SESSION['user_id']; ?>");
    formData.append('specialties', document.getElementById('specialties').value);
    formData.append('credentials', document.getElementById('credentials').value);
    formData.append('chargePerHour', document.getElementById('charge-per-hour').value);
    formData.append('description', document.getElementById('description').value);
    formData.append('contactNumber', document.getElementById('contact-number').value);
    formData.append('email', document.getElementById('email').value);
    
    document.getElementById('image-overlay').style.opacity = '0';
        document.getElementById('image-overlay').style.pointerEvents = 'none';

    if (imageUpload.files[0]) {
        formData.append('image', imageUpload.files[0]);
    }

    try {
        const response = await fetch('/GPA-FrontEnd/coaching/updateProfile', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (result.status === 'success') {
            inputs.forEach(input => {
                input.setAttribute('readonly', true);
                input.style.backgroundColor = '#444';
            });
            updateBtn.disabled = true;
            
            // Show dynamic success message
            const successMessage = document.getElementById('successMessage');
            successMessage.textContent = "Profile updated successfully!";
            successMessage.style.display = 'block';
            
            // Hide message after 3 seconds
            setTimeout(() => {
                successMessage.style.display = 'none';
                window.location.reload();
            }, 3000);
        }
    } catch (error) {
        console.error('Error:', error);
        const successMessage = document.getElementById('successMessage');
        successMessage.textContent = "Error updating profile";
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
    
        // Check if passwords match
        if (newPassword !== confirmPassword) {
        successMessage.textContent = "New passwords do not match!";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        setTimeout(() => { successMessage.style.display = 'none'; }, 3000);
        return;
    }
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
    

    
    try {
        const response = await fetch('/GPA-FrontEnd/coaching/resetPassword', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                coachId: "<?php echo $_SESSION['user_id']; ?>",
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
