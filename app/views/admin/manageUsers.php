<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Manage Users</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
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
                            echo "<button class='btn btn-sm btn-primary me-1' onclick='editUser(\"" . htmlspecialchars($row['userid']) . "\")'>Edit</button>";
                            echo "<button class='btn btn-sm btn-danger' onclick='deleteUser(\"" . htmlspecialchars($row['userid']) . "\")'>Delete</button>";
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
                // TODO: Implement delete functionality
                console.log('Delete user:', userid);
            }
        }
    </script>
</body>
</html>
