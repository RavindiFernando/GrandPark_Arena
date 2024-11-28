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
        /* Styling for the player profile */
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000; /* Set background to black */
            color: white;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            min-height: 520px;
            max-width: 800px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            display: flex;
            overflow: hidden;
            font-size: 20px;
            margin: 40px auto;
            background-color: #1c1c1c; /* Dark background for profile container */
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

        .profile-left h2, .profile-left p {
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

        .profile-info input, .profile-info select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
            color: white;
            width: 90%;
        }

        .profile-info input[readonly], .profile-info select[readonly] {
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
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'academy-player');
 </script> -->
</div>


<div class="profile-container">
    <div class="profile-left">
        <img src="/GPA-FrontEnd/public/images/academy/pathirana.png" alt="Player Image">
        <h2>John Doe</h2>
        <p>22000941 <br> 24 yrs</p>
    </div>

    <div class="profile-right">
        <h2>Player Profile</h2>
        <div class="profile-info">
            <label for="dob">Date of Birth</label>
            <input type="text" id="dob" value="15 / 05 / 2000" readonly>

            <label for="age-category">Age Category</label>
            <input type="text" id="age-category" value="Under 23" readonly>

            <label for="gender">Gender</label>
            <select id="gender" readonly>
                <option value="Male" selected>Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label for="parent-name">Parent Name</label>
            <input type="text" id="parent-name" value="Kugan Pathirana" readonly>

            <label for="medical-issues">Medical Issues</label>
            <input type="text" id="medical-issues" value="None" readonly>

            <label for="phone-number">Phone Number</label>
            <input type="text" id="phone-number" value="123-456-7890" readonly>

            <label for="email">E-mail</label>
            <input type="email" id="email" value="abinaia.kugan@gmail.com" readonly>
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

    editBtn.addEventListener('click', () => {
        inputs.forEach(input => {
            input.removeAttribute('readonly');
            input.style.backgroundColor = '#222'; // Editable mode color
        });
        updateBtn.disabled = false;
    });

    updateBtn.addEventListener('click', () => {
        const updatedData = {
            dob: document.getElementById('dob').value,
            ageCategory: document.getElementById('age-category').value,
            gender: document.getElementById('gender').value,
            parentName: document.getElementById('parent-name').value,
            medicalIssues: document.getElementById('medical-issues').value,
            phoneNumber: document.getElementById('phone-number').value,
            email: document.getElementById('email').value,
        };

        console.log('Updated Player Info:', updatedData);

        inputs.forEach(input => {
            input.setAttribute('readonly', true);
            input.style.backgroundColor = '#444'; // Read-only mode color
        });
        updateBtn.disabled = true;
    });
</script>
</body>
</html>
