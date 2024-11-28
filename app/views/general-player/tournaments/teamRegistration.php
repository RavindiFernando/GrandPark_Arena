<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Reset Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #000; /* Black background */
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .navbar {
            width: 100%;
            border-bottom: 3px solid #fff;
            margin-bottom: 20px;
        }

        .team-registration-container {
            display: flex;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 80%;
            max-width: 900px;
            justify-content: space-between;
            align-items: flex-start;
        }

        .team-registration-form {
            display: flex;
            flex-direction: column;
            width: 60%;
            gap: 15px;
        }

        .team-registration-form h2 {
            text-align: left;
            color: #333;
            margin-bottom: 10px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            width: 90%;
        }

        .form-submitbutton {
            background-color: #000;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: bold;
            width: 90%;
        }

        .form-submitbutton:hover {
            background-color: #333;
        }

        .slider {
            background-color: #000;
            border-radius: 10px;
            width: 35%;
        }

        .slider img {
            width: 100%;
            border-radius: 10px;
        }

        .error-message {
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }

        .payment-image{
            background-color: #000;
            width: 450px;
            height: 800px;
        }

        .payment-image img {
            height: 800px;
            width: 450px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
        <!-- <script>
            localStorage.setItem('userRole', 'guest'); 
        </script> -->
    </div>

    <div class="team-registration-container">
        <form class="team-registration-form" action="<?php echo URLROOT; ?>/Team/register" method="POST">
            <h2>Register Your Team</h2>
            <div class="form-group">
                <label for="Tournament">Tournament</label>
                <select id="Tournament" name="Tournament" required>
                    <option value="" disabled selected>Select Tournament</option>
                    <option value="102">Winter Tournament</option>
                    <option value="101">Summer Championship</option>
                    <option value="104">Summer Champ</option>
                    <option value="103">Winter Champ</option>
                </select>
                <input type="hidden" id="TournamentName" name="TournamentName">
            </div>
            <div class="form-group">
                <label for="Team_name">Team Name</label>
                <input type="text" id="Team_name" name="Team_name" placeholder="Enter team name" required>
            </div>
            <div class="form-group">
                <label for="Category">Category</label>
                <input type="text" id="Category" name="Category" placeholder="Enter category" required>
            </div>
            <div class="form-group">
                <label for="No_of_Players">Number of Players</label>
                <input type="text" id="No_of_Players" name="No_of_Players" placeholder="Enter number of players" required>
            </div>
            <div class="form-group">
                <label for="Captain_Name">Captain Name</label>
                <input type="text" id="Captain_Name" name="Captain_Name" placeholder="Enter captain's name" required>
            </div>
            <div class="form-group">
                <label for="Manager_Name">Manager Name</label>
                <input type="text" id="Manager_Name" name="Manager_Name" placeholder="Enter manager's name" required>
            </div>
            <div class="form-group">
                <label for="Manager_Contact_No">Manager Contact Number</label>
                <input type="text" id="Manager_Contact_No" name="Manager_Contact_No" placeholder="Enter contact number" required>
            </div>
            <div class="form-group">
                <label for="Manager_Email">Manager Email</label>
                <input type="email" id="Manager_Email" name="Manager_Email" placeholder="Enter email address" required>
            </div>
            <div class="error-message">
                <p><?php echo isset($data['contact_err']) ? $data['contact_err'] : ''; ?></p>
            </div>
            <button type="submit" class="form-submitbutton">Submit</button>
        </form>

        <div class="payment-image">
            <img src="/GPA-FrontEnd/public/images/academy/virat.jpg" alt="Payment Image">
        </div>
    </div>
</body>
</html>