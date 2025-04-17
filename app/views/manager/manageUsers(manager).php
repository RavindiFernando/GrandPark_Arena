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
            background-color: #0a0a0a;
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background-color: #151515;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            border: 1px solid #2a2a2a;
        }

        h2 {
            color: #fff;
            margin-bottom: 30px;
            font-weight: 600;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: #ff3a3a;
            border-radius: 2px;
        }

        .table-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            margin-top: 20px;
            border: 1px solid #2a2a2a;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
        }

        .table thead th {
            background-color: #222;
            color: #fff;
            padding: 16px 20px;
            text-align: left;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            border-bottom: 2px solid #ff3a3a;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #2a2a2a;
            background-color: #1c1c1c;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #181818;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background-color: #252525;
        }

        .table td {
            padding: 16px 20px;
            color: #e0e0e0;
            font-weight: 400;
        }

        /* User type styling */
        .user-type {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
            background-color: #333;
            border: 1px solid #444;
        }

        .user-type-admin {
            background-color: rgba(255, 58, 58, 0.15);
            color: #ff3a3a;
            border: 1px solid rgba(255, 58, 58, 0.3);
        }

        .user-type-user {
            background-color: #252525;
            color: #bbb;
            border: 1px solid #444;
        }

        .user-type-teacher {
            background-color: #252525;
            color: #ccc;
            border: 1px solid #444;
        }

        .user-type-student {
            background-color: #252525;
            color: #ddd;
            border: 1px solid #444;
        }

        /* Stats at the top */
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .stat-card {
            background: #1c1c1c;
            border-radius: 8px;
            padding: 20px;
            flex: 1;
            min-width: 200px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            border-color: #ff3a3a;
        }

        .stat-card:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: #ff3a3a;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .stat-card:hover:after {
            transform: scaleX(1);
        }

        .stat-title {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 600;
            color: #fff;
        }

        .stat-icon {
            float: right;
            font-size: 2rem;
            color: #ff3a3a;
            opacity: 0.2;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover .stat-icon {
            opacity: 0.4;
        }
        
        /* User ID column style */
        .user-id {
            font-family: monospace;
            background-color: #252525;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
            border: 1px solid #333;
        }
        
        /* Date styling */
        .date-cell {
            color: #888;
            font-size: 0.9rem;
        }
        
        /* Email styling */
        .email-cell {
            font-weight: 500;
        }
        
        /* Search bar */
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        
        .search-input {
            width: 90%;
            padding: 12px 20px;
            padding-left: 45px;
            background-color: #1c1c1c;
            border: 1px solid #333;
            border-radius: 6px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #ff3a3a;
            box-shadow: 0 0 0 2px rgba(255, 58, 58, 0.2);
        }
        
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }
        
        /* Page title accent */
        .title-accent {
            color: #ff3a3a;
        }
        
        /* Empty state styling */
        .empty-state {
            padding: 50px 20px;
            text-align: center;
            color: #888;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #ff3a3a;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
    
    <div class="container">
        <h2>Manage Users</h2>
        
        <!-- <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <div class="stat-title">Total Users</div>
                <div class="stat-value" id="total-users">--</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-graduate stat-icon"></i>
                <div class="stat-title">Students</div>
                <div class="stat-value" id="student-count">--</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chalkboard-teacher stat-icon"></i>
                <div class="stat-title">Teachers</div>
                <div class="stat-value" id="teacher-count">--</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt stat-icon"></i>
                <div class="stat-title">New This Month</div>
                <div class="stat-value" id="new-users">--</div>
            </div>
        </div> -->
        
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" id="userSearch" placeholder="Search by email, ID or user type..." onkeyup="searchTable()">
        </div>
        
        <div class="table-container">
            <table class="table" id="usersTable">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Registration Date</th>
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

                        $userCounts = [
                            'total' => 0,
                            'Student' => 0,
                            'Teacher' => 0,
                            'newThisMonth' => 0
                        ];
                        
                        $currentMonth = date('Y-m');
                        $rowCount = 0;

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $rowCount++;
                            // Update counts
                            $userCounts['total']++;
                            
                            if (isset($userCounts[$row['userType']])) {
                                $userCounts[$row['userType']]++;
                            }
                            
                            // Check if registered this month
                            $regDate = substr($row['registration_date'], 0, 7); // Get YYYY-MM part
                            if ($regDate == $currentMonth) {
                                $userCounts['newThisMonth']++;
                            }
                            
                            // Determine user type class
                            $userTypeClass = 'user-type-user';
                            if ($row['userType'] == 'Student') {
                                $userTypeClass = 'user-type-student';
                            } else if ($row['userType'] == 'Teacher') {
                                $userTypeClass = 'user-type-teacher';
                            } else if ($row['userType'] == 'Admin') {
                                $userTypeClass = 'user-type-admin';
                            }

                            echo "<tr>";
                            echo "<td><span class='user-id'>" . htmlspecialchars($row['userid']) . "</span></td>";
                            echo "<td class='email-cell'>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td><span class='user-type " . $userTypeClass . "'>" . htmlspecialchars($row['userType']) . "</span></td>";
                            echo "<td class='date-cell'>" . htmlspecialchars($row['registration_date']) . "</td>";
                            echo "</tr>";
                        }
                        
                        // Show empty state if no users found
                        if ($rowCount === 0) {
                            echo "<tr>";
                            echo "<td colspan='4' class='empty-state'>";
                            echo "<i class='fas fa-users'></i>";
                            echo "<p>No users found. New users will appear here when they register.</p>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        
                    } catch(PDOException $e) {
                        echo "<tr><td colspan='4' style='color: #ff3a3a; padding: 20px;'>Error: " . $e->getMessage() . "</td></tr>";
                    }
                    $conn = null;
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Update statistics after DOM load
        document.addEventListener('DOMContentLoaded', function() {
            // These would normally be populated from the PHP counts
            const userCounts = <?php echo json_encode($userCounts ?? ['total' => 0, 'Student' => 0, 'Teacher' => 0, 'newThisMonth' => 0]); ?>;
            
            document.getElementById('total-users').textContent = userCounts.total;
            document.getElementById('student-count').textContent = userCounts.Student;
            document.getElementById('teacher-count').textContent = userCounts.Teacher;
            document.getElementById('new-users').textContent = userCounts.newThisMonth;
        });
        
        // Search functionality
        function searchTable() {
            const input = document.getElementById('userSearch');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('usersTable');
            const rows = table.getElementsByTagName('tr');
            let noResults = true;
            
            for (let i = 1; i < rows.length; i++) { // Start from 1 to skip the header
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                // Skip the error or empty state rows
                if (cells.length <= 1) continue;
                
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell) {
                        const textValue = cell.textContent || cell.innerText;
                        if (textValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            noResults = false;
                            break;
                        }
                    }
                }
                
                if (found) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>