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

        .form-group input {
            width: 95%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #333;
            color: white;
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
<div class="navbar">
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'admin');
    </script>
</div>

<br/>
<div class="form-container">
    <h2>Add a New Manager</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <div class="form-buttons">
            <button type="submit">Add Manager</button>
        </div>
    </form>
</div>

<div class="manager-list">
    <h3>Current Managers</h3>
    <div class="manager-cards">
        <!-- Manager 1 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager1.png" alt="Manager 1 Photo">
            <h4>John Doe</h4>
            <p>john.doe@example.com</p>
        </div>

        <!-- Manager 2 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager2.jpg" alt="Manager 2 Photo">
            <h4>Jane Smith</h4>
            <p>jane.smith@example.com</p>
        </div>

        <!-- Manager 3 -->
        <div class="manager-card">
            <img src="/GPA-FrontEnd/public/images/manager3.jpg" alt="Manager 3 Photo">
            <h4>Michael Brown</h4>
            <p>michael.brown@example.com</p>
        </div>
    </div>
</div>
</body>

</html>
