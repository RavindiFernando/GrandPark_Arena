<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Admin'])
?>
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
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: #1c1c1c;
        }

        .container {
            max-width: 1200px;
            margin: 100px auto 30px; /* Added top margin to account for fixed navbar */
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
        
        /* Search styles from the first file */
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        
        .search-input {
            width: 90%;
            padding: 12px 20px;
            padding-left: 45px;
            background-color: #2d2d2d;
            border: 1px solid #444;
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
        
        /* Empty state styling */
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #888;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ff3a3a;
            opacity: 0.5;
        }

        /* User details section styling */
        .user-details {
            display: none;
            background-color: #383838;
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #ff3a3a;
            font-size: 14px;
            animation: fadeIn 0.3s ease;
            color: #fff;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .user-details.show {
            display: block;
        }
        
        .user-details div {
            margin-bottom: 8px;
        }

        .view-info-btn {
            padding: 8px 16px;
            background-color: #444;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 8px;
            transition: background-color 0.3s ease;
        }
        
        .view-info-btn:hover {
            background-color: #555;
        }

        .actions-cell {
            display: flex;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
    
    <div class="container">
        <h2>Manage Users</h2>
        
        <!-- Search Bar -->
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" id="userSearch" placeholder="Search by email, ID or user type..." onkeyup="searchTable()">
        </div>
        
        <div class="table-responsive">
            <table class="table" id="usersTable">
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

                        // Modified query to include both player tables
                        $stmt = $conn->prepare("
                            SELECT 
                                u.userid, 
                                u.email, 
                                u.userType, 
                                u.registration_date,
                                -- General Player fields
                                COALESCE(p.firstName, '') as playerFirstName,
                                COALESCE(p.lastName, '') as playerLastName,
                                COALESCE(p.contactNumber, '') as playerContact,
                                COALESCE(p.gender, '') as playerGender,
                                COALESCE(p.dateOfBirth, '') as playerDOB,
                                COALESCE(p.playerType, '') as playerType,
                                COALESCE(p.image, '') as playerImage,
                                -- Academy Player fields
                                COALESCE(ap.parentName, '') as academyParentName,
                                COALESCE(ap.medicalIssues, '') as academyMedicalIssues,
                                COALESCE(ap.ageCategory, '') as academyAgeCategory,
                                -- Manager fields
                                COALESCE(m.name, '') as managerName,
                                COALESCE(m.contactNumber, '') as managerContact,
                                COALESCE(m.profileImage, '') as managerImage,
                                -- Coach fields
                                COALESCE(c.name, '') as coachName,
                                COALESCE(c.chargePerHour, '') as coachCharge,
                                COALESCE(c.specialties, '') as coachSpecialties,
                                COALESCE(c.credentials, '') as coachCredentials,
                                COALESCE(c.description, '') as coachDescription,
                                COALESCE(c.contactNo, '') as coachContact,
                                COALESCE(c.image, '') as coachImage
                            FROM users u 
                            LEFT JOIN player p ON u.userid = p.playerId 
                            LEFT JOIN academyplayer ap ON u.userid = ap.playerId
                            LEFT JOIN manager m ON u.userid = m.managerId
                            LEFT JOIN coach c ON u.userid = c.coachId
                            WHERE u.userType != 'Admin'
                        ");
                        $stmt->execute();
                        
                        $rowCount = 0;

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $rowCount++;
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['userid']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['userType']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['registration_date']) . "</td>";
                            echo "<td class='actions-cell'>";
                            echo "<button class='view-info-btn' data-id='" . htmlspecialchars($row['userid']) . "'>View Info</button>";
                            echo "<button class='btn btn-danger' onclick='deleteUser(\"" . htmlspecialchars($row['userid']) . "\")'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                            
                            // Add hidden details section
                            echo "<tr>";
                            echo "<td colspan='5'>";
                            echo "<div class='user-details' id='details-" . htmlspecialchars($row['userid']) . "'>";
                            
                            // Display user type specific information
                            if ($row['playerType'] === 'Academy') {
                                // Academy Player
                                echo "<div><strong>Full Name:</strong> " . htmlspecialchars($row['playerFirstName'] . ' ' . $row['playerLastName']) . "</div>";
                                echo "<div><strong>Contact Number:</strong> " . htmlspecialchars($row['playerContact']) . "</div>";
                                echo "<div><strong>Gender:</strong> " . htmlspecialchars($row['playerGender']) . "</div>";
                                echo "<div><strong>Date of Birth:</strong> " . htmlspecialchars($row['playerDOB']) . "</div>";
                                echo "<div><strong>Player Type:</strong> " . htmlspecialchars($row['playerType']) . "</div>";
                                echo "<div><strong>Parent Name:</strong> " . htmlspecialchars($row['academyParentName']) . "</div>";
                                echo "<div><strong>Age Category:</strong> " . htmlspecialchars($row['academyAgeCategory']) . "</div>";
                                echo "<div><strong>Medical Issues:</strong> " . htmlspecialchars($row['academyMedicalIssues'] ?: 'None') . "</div>";
                                // if (!empty($row['playerImage'])) {
                                //     echo "<div><strong>Profile Image:</strong> " . htmlspecialchars($row['playerImage']) . "</div>";
                                // }
                            } else if ($row['playerType'] === 'General') {
                                // General Player
                                echo "<div><strong>Full Name:</strong> " . htmlspecialchars($row['playerFirstName'] . ' ' . $row['playerLastName']) . "</div>";
                                echo "<div><strong>Contact Number:</strong> " . htmlspecialchars($row['playerContact']) . "</div>";
                                echo "<div><strong>Gender:</strong> " . htmlspecialchars($row['playerGender']) . "</div>";
                                echo "<div><strong>Date of Birth:</strong> " . htmlspecialchars($row['playerDOB']) . "</div>";
                                echo "<div><strong>Player Type:</strong> " . htmlspecialchars($row['playerType']) . "</div>";
                                // if (!empty($row['playerImage'])) {
                                //     echo "<div><strong>Profile Image:</strong> " . htmlspecialchars($row['playerImage']) . "</div>";
                                // }
                            } else if ($row['userType'] === 'Manager') {
                                echo "<div><strong>Name:</strong> " . htmlspecialchars($row['managerName']) . "</div>";
                                echo "<div><strong>Contact Number:</strong> " . htmlspecialchars($row['managerContact']) . "</div>";
                                // if (!empty($row['managerImage'])) {
                                //     echo "<div><strong>Profile Image:</strong> " . htmlspecialchars($row['managerImage']) . "</div>";
                                // }
                            } else if ($row['userType'] === 'Coach') {
                                echo "<div><strong>Name:</strong> " . htmlspecialchars($row['coachName']) . "</div>";
                                echo "<div><strong>Contact Number:</strong> " . htmlspecialchars($row['coachContact']) . "</div>";
                                echo "<div><strong>Charge Per Hour:</strong> Rs. " . htmlspecialchars($row['coachCharge']) . "</div>";
                                echo "<div><strong>Specialties:</strong> " . htmlspecialchars($row['coachSpecialties']) . "</div>";
                                echo "<div><strong>Credentials:</strong> " . htmlspecialchars($row['coachCredentials']) . "</div>";
                                echo "<div><strong>Description:</strong> " . htmlspecialchars($row['coachDescription']) . "</div>";
                                // if (!empty($row['coachImage'])) {
                                //     echo "<div><strong>Profile Image:</strong> " . htmlspecialchars($row['coachImage']) . "</div>";
                                // }
                            }
                            
                            echo "<div><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</div>";
                            echo "<div><strong>Account Created:</strong> " . htmlspecialchars($row['registration_date']) . "</div>";
                            echo "</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        
                        if ($rowCount === 0) {
                            echo "<tr>";
                            echo "<td colspan='5' class='empty-state'>";
                            echo "<i class='fas fa-users'></i>";
                            echo "<p>No users found. New users will appear here when they register.</p>";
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
                
                for (let j = 0; j < cells.length - 1; j++) { // Exclude the Actions column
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
            
            // Show "no results" message if needed
            const existingNoResults = document.getElementById('no-results-row');
            if (noResults && filter !== '' && !existingNoResults) {
                const tbody = table.getElementsByTagName('tbody')[0];
                const noResultsRow = document.createElement('tr');
                noResultsRow.id = 'no-results-row';
                noResultsRow.innerHTML = `
                    <td colspan="5" class="empty-state">
                        <i class="fas fa-search"></i>
                        <p>No matching users found.</p>
                    </td>
                `;
                tbody.appendChild(noResultsRow);
            } else if (!noResults && existingNoResults) {
                existingNoResults.remove();
            } else if (filter === '' && existingNoResults) {
                existingNoResults.remove();
            }
        }

        // Add view info button functionality
        document.addEventListener("DOMContentLoaded", () => {
            const viewInfoButtons = document.querySelectorAll(".view-info-btn");
            viewInfoButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const userId = button.getAttribute("data-id");
                    const detailsDiv = document.getElementById(`details-${userId}`);
                    
                    if (detailsDiv.classList.contains("show")) {
                        detailsDiv.classList.remove("show");
                        button.textContent = "View Info";
                    } else {
                        detailsDiv.classList.add("show");
                        button.textContent = "Hide Info";
                    }
                });
            });
        });

        function deleteUser(userid) {
            if (confirm('Are you sure you want to delete this user?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/GPA-FrontEnd/admin/deleteUser/${userid}`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>