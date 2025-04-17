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
            margin: 40px auto;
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

        .profile-info input,
        .profile-info textarea {
            padding: 10px;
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
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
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


    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    
    <div class="profile-container">
    <div class="profile-left">
    <img id="profile-image" src="<?php echo isset($data['coach']->image) && !empty($data['coach']->image) ? /* '/GPA-FrontEnd/' .  */$data['coach']->image : '/GPA-FrontEnd/public/images/empty.png'; ?>" alt="Coaching Image">
    <input type="file" id="image-upload" accept="image/*" style="display: none;">
        <p><?php echo isset($data['coach']) ? htmlspecialchars($data['coach']->coachId) : 'ID Not Available'; ?><br>
           <?php echo isset($data['coach']) ? htmlspecialchars($data['coach']->name) : '0'; ?> </p>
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
                <button id="editBtn">Edit</button>
                <button id="updateBtn" disabled>Update</button>
            </div>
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
    
    profileImage.style.cursor = 'pointer';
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
    <div id="successMessage" class="success-message"></div>

</body>
</html>
