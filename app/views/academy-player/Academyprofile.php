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
            margin: 40px auto;
            background-color: #1c1c1c;
        }

        .profile-left {
            background-color: black;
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
            margin-top: 10px;
        }

        .profile-right {
            background-color: #2d2d2d;
            padding: 20px;
            width: 70%;
            overflow: auto;
        }

        .profile-right h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .profile-info label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-info input,
        .profile-info select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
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

    </style>
</head>



<body>
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
</div>






<div class="profile-container">
<div class="profile-left">
    <img id="profile-image" src="<?php echo isset($data['player']->image) ? '/GPA-FrontEnd/' . $data['player']->image : '/GPA-FrontEnd/public/images/academy/pathirana.png'; ?>" alt="Player Image">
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
                <button id="editBtn">Edit</button>
                <button id="updateBtn" disabled>Update</button>
            </div>
        </div>
    </div>

    <script>
        const editBtn = document.getElementById('editBtn');
        const updateBtn = document.getElementById('updateBtn');
        const inputs = document.querySelectorAll('.profile-info input, .profile-info select');
        const profileImage = document.getElementById('profile-image');
        const imageUpload = document.getElementById('image-upload');

        editBtn.addEventListener('click', () => {
            const editableInputs = document.querySelectorAll('.profile-info input:not(#email), .profile-info select');
            inputs.forEach(input => {
                input.removeAttribute('readonly');
                input.style.backgroundColor = '#222';
            });
            updateBtn.style.display = 'block';
            updateBtn.disabled = false;

            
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


    </script>

<div id="successMessage" class="success-message"></div>


</body>

</html>
