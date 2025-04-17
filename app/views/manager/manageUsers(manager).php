<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000;
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background-color: #1c1c1c;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.6);
        }

        h2 {
            color: #fff;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
            position: relative;
            padding-bottom: 10px;
        }

        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #ff3a3a;
        }

        .table {
            width: 100%;
            background-color: #2d2d2d;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }

        .table thead th {
            background-color: #333;
            color: #fff;
            padding: 15px;
            text-align: left;
            font-weight: 500;
            border: none;
        }

        .table tbody tr {
            border-bottom: 1px solid #444;
            transition: background-color 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #383838;
        }

        .table td {
            padding: 15px;
            color: #fff;
            border: none;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #28a745;
            color: #fff;
        }
        
        .btn-primary:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #fff;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }

        .me-1 {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
    
    <div class="container">
        <h2>Manage Users</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Registration Date</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require_once APPROOT . '/config/config.php';

                    try {
                        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        $stmt = $conn->prepare("SELECT userid, email, userType, registration_date FROM users WHERE userType != 'Admin'");
                        $stmt->execute();

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['userid']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['userType']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['registration_date']) . "</td>";
                            echo "<td>";
                            // echo "<button class='btn btn-primary me-1' onclick='editUser(\"" . htmlspecialchars($row['userid']) . "\")'>Edit</button>";
                            // echo "<button class='btn btn-danger' onclick='deleteUser(\"" . htmlspecialchars($row['userid']) . "\")'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } catch(PDOException $e) {
                        echo "<tr><td colspan='5' class='text-danger'>Error: " . $e->getMessage() . "</td></tr>";
                    }
                    $conn = null;
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editUser(userid) {
            // TODO: Implement edit functionality
            console.log('Edit user:', userid);
        }

        function deleteUser(userid) {
            if (confirm('Are you sure you want to delete this user?')) {
                // Create a form to submit the POST request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/GPA-FrontEnd/admin/deleteUser/${userid}`;
                
                // Add the form to the document and submit it
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
