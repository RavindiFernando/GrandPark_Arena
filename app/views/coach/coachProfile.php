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
    <style>
        /* Styling for the coach profile */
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

        .profile-left h2,
        .profile-left p {
            margin-top: 10px;
        }

        .profile-right {
            background-color: #252525;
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
        .profile-info select,
        .profile-info textarea {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
            color: white;
            width: 90%;
        }

        .profile-info input[readonly],
        .profile-info select[readonly],
        .profile-info textarea[readonly] {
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
    </style>
</head>

<body>
<div class="navbar" style="position: fixed; top: 0; width: 100%; z-index: 1000;"></div>
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'coach');
 </script> -->
</div>    
    <div class="profile-container">
        <div class="profile-left">
            <img src="/GPA-FrontEnd/public/images/cricketer.png" alt="Coach Image">
            <h2>Vajira Sampath</h2>
            <p>Age: 45 yrs</p>
        </div>

        <div class="profile-right">
            <h2>Coach Profile</h2>
            <div class="profile-info">
                <label for="specialties">Specialties</label>
                <textarea id="specialties" rows="2" readonly>Batting, Wicket Keeping, Fielding</textarea>

                <label for="credentials">Credentials</label>
                <textarea id="credentials" rows="3" readonly>ECB Level 3 Coach, ECB Coach Education Tutor</textarea>

                <label for="charge-per-hour">Charge per Hour</label>
                <input type="text" id="charge-per-hour" value="2000.00" readonly>

                <label for="description">Description</label>
                <textarea id="description" rows="4" readonly>MY SESSIONS ARE FUN, INTERESTING AND PLAYER-CENTERED.</textarea>

                <label for="contact-number">Contact Number</label>
                <input type="text" id="contact-number" value="1234567890" readonly>

                <label for="email">E-mail</label>
                <input type="email" id="email" value="coach@example.com" readonly>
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

        editBtn.addEventListener('click', () => {
            inputs.forEach(input => {
                input.removeAttribute('readonly');
                input.style.backgroundColor = '#222'; // Editable mode color
            });
            updateBtn.disabled = false;
        });

        updateBtn.addEventListener('click', () => {
            const updatedData = {
                specialties: document.getElementById('specialties').value,
                credentials: document.getElementById('credentials').value,
                chargePerHour: document.getElementById('charge-per-hour').value,
                description: document.getElementById('description').value,
                contactNumber: document.getElementById('contact-number').value,
                email: document.getElementById('email').value,
            };

            console.log('Updated Coach Info:', updatedData);

            inputs.forEach(input => {
                input.setAttribute('readonly', true);
                input.style.backgroundColor = '#444'; // Read-only mode color
            });
            updateBtn.disabled = true;

            alert("Coach profile updated successfully!");
        });
    </script>
</body>

</html>
