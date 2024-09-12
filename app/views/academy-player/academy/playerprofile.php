<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Profile</title>
    <style>
        /* Styling for the player profile */
        * {
           /*  @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
            font-family: Poppins; */
            
        }
        body {
            background-image: url(../../../../public/images/academy/image.png) ;
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
       
        .profile-container {
            height: 520px;
           
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.4);
            border-radius: 10px;
            width: 800px;
            display: flex;
            overflow: hidden;
            font-size: 20px;
        }
        .profile-left {
            background-color: #000;
            color: white;
            padding: 5px;
            text-align: center;
            width: 30%;
        }
        .profile-left img {
            border-radius: 10px;
            width: 100%;
            height: auto;
        }
        .profile-left h2 {
            margin-top: 5px;
        }
        .profile-left p {
            font-size: 1em;
            margin-top: 5px;
        }
        .profile-right {
            background-color: rgba(199, 199, 199, 0.45);
            padding: 20px;
            width: 70%;
        }
        .profile-right h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .profile-info label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .profile-info input {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 90%;
        }
        .profile-info input[readonly] {
            background-color: #f9f9f9;
        }
        .profile-buttons {
            display: flex;
            justify-content: right;
            gap: 10px;
            margin-top: 20px;
            
        }
        .profile-buttons button {
            background-color: #000;
            color: white;
            font-size: 16px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .profile-buttons button:hover {
            background-color: #333;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <!-- Left section with player info -->
    <div class="profile-left">
        <img src="../../../../public/images/academy/pathirana.png" alt="Player Image">
        <h2>Kuganesan Abinaia</h2>
        <p>22000941 <br> 22 yrs</p>
      
    </div>

    <!-- Right section with form -->
    <div class="profile-right">
        <h2>Player Profile</h2>
        <div class="profile-info">
            <label for="dob">Date of Birth</label>
            <input type="text" id="dob" value="14 / 08 / 2002" readonly>

            <label for="age-category">Age Category</label>
            <input type="text" id="age-category" value="Under 23" readonly>

            <label for="phone-number">Phone Number</label>
            <input type="text" id="phone-number" value="0779365318" readonly>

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
    // JavaScript to handle the Edit and Update button functionality
    const editBtn = document.getElementById('editBtn');
    const updateBtn = document.getElementById('updateBtn');

    const inputs = document.querySelectorAll('.profile-info input');

    editBtn.addEventListener('click', function () {
        // Enable all inputs for editing
        inputs.forEach(input => {
            input.removeAttribute('readonly');
            input.style.backgroundColor = '#fff'; // Change background to editable color
        });
        updateBtn.disabled = false; // Enable the Update button
    });

    updateBtn.addEventListener('click', function () {
        // Logic for handling the form submission and saving changes
        const updatedData = {
            dob: document.getElementById('dob').value,
            ageCategory: document.getElementById('age-category').value,
            phoneNumber: document.getElementById('phone-number').value,
            email: document.getElementById('email').value,
        };

        // Here you can add an AJAX call to save the data, or a form submission to save changes
        console.log('Updated Player Info:', updatedData);

        // After updating, disable the inputs and reset button states
        inputs.forEach(input => {
            input.setAttribute('readonly', true);
            input.style.backgroundColor = '#f9f9f9'; // Change back to non-editable color
        });
        updateBtn.disabled = true; // Disable the Update button
    });
</script>

</body>
</html>
