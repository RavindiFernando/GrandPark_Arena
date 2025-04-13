<?php
    require_once APPROOT.'/helpers/auth_check.php';
    require_once APPROOT.'/helpers/flash_helper.php';
    // Only Admin can access this page
    authCheck(['Admin']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Main container styling */
        .users-management-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background-color: #000;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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

        /* Search and filter section */
        .controls-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #111;
            color: #fff;
            font-size: 14px;
        }

        .filter-options {
            display: flex;
            gap: 15px;
        }

        .filter-select {
            padding: 12px 15px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #111;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        .add-user-btn {
            padding: 12px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .add-user-btn:hover {
            background-color: #218838;
        }

        /* Table styling */
        .users-table-container {
            overflow-x: auto;
            margin-top: 20px;
            border-radius: 10px;
            border: 1px solid #333;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .users-table th, 
        .users-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #333;
        }

        .users-table th {
            background-color: #111;
            color: #fff;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .users-table tr:last-child td {
            border-bottom: none;
        }

        .users-table tr:hover {
            background-color: #0a0a0a;
        }

        /* Actions column */
        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn, 
        .delete-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background-color: #007bff;
            color: #fff;
        }
        
        .edit-btn:hover {
            background-color: #0069d9;
        }

        .delete-btn {
            background-color: #dc3545;
            color: #fff;
        }
        
        .delete-btn:hover {
            background-color: #c82333;
        }

        /* User type styling */
        .user-type {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            display: inline-block;
        }

        .admin {
            background-color: #dc3545;
            color: white;
        }

        .coach {
            background-color: #007bff;
            color: white;
        }

        .manager {
            background-color: #ffc107;
            color: black;
        }

        .academy-player {
            background-color: #28a745;
            color: white;
        }

        .general-player {
            background-color: #6c757d;
            color: white;
        }

        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .modal-content {
            position: relative;
            background-color: #111;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            margin: 0;
            color: #fff;
        }

        .close-modal {
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        .user-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #ddd;
            font-size: 14px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #222;
            color: #fff;
            font-size: 14px;
        }

        .form-actions {
            grid-column: span 2;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
        }

        .cancel-btn {
            padding: 12px 20px;
            background-color: #6c757d;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .cancel-btn:hover {
            background-color: #5a6268;
        }

        .save-btn {
            padding: 12px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .save-btn:hover {
            background-color: #218838;
        }

        /* Flash messages */
        .flash-message {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            animation: fadeIn 0.5s ease;
        }

        .flash-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .flash-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 10px;
        }

        .pagination-btn {
            padding: 8px 15px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pagination-btn:hover {
            background-color: #444;
        }

        .pagination-btn.active {
            background-color: #ff3a3a;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
    
    <div class="users-management-container">
        <h2>Manage Users</h2>
        
        <?php flash('admin_message'); ?>
        
        <div class="controls-section">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search by name, email or ID...">
            </div>
            
            <div class="filter-options">
                <select class="filter-select" id="userTypeFilter">
                    <option value="">All User Types</option>
                    <option value="Admin">Admin</option>
                    <option value="Coach">Coach</option>
                    <option value="Manager">Manager</option>
                    <option value="Academy-Player">Academy Player</option>
                    <option value="General-Player">General Player</option>
                </select>
                
                <select class="filter-select" id="sortBy">
                    <option value="userId">Sort by ID</option>
                    <option value="email">Sort by Email</option>
                    <option value="userType">Sort by Type</option>
                    <option value="registration_date">Sort by Date</option>
                </select>
                
                <button class="add-user-btn" id="addUserBtn">Add New User</button>
            </div>
        </div>
        
        <div class="users-table-container">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <?php if(!empty($data['users'])): ?>
                        <?php foreach($data['users'] as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user->userId); ?></td>
                                <td><?php echo htmlspecialchars($user->email); ?></td>
                                <td>
                                    <span class="user-type <?php echo strtolower(str_replace('-', '-', $user->userType)); ?>">
                                        <?php echo htmlspecialchars($user->userType); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user->registration_date); ?></td>
                                <td class="actions">
                                    <button class="edit-btn" data-id="<?php echo $user->userId; ?>">Edit</button>
                                    <button class="delete-btn" data-id="<?php echo $user->userId; ?>" 
                                        data-email="<?php echo htmlspecialchars($user->email); ?>">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="pagination">
            <?php
                $totalPages = isset($data['total_pages']) ? $data['total_pages'] : 1;
                $currentPage = isset($data['current_page']) ? $data['current_page'] : 1;
                
                // Previous button
                if($currentPage > 1): ?>
                    <a href="<?php echo URLROOT; ?>/admin/manageUsers/<?php echo $currentPage - 1; ?>" class="pagination-btn">Prev</a>
                <?php endif; ?>
                
                <?php
                // Page numbers
                for($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="<?php echo URLROOT; ?>/admin/manageUsers/<?php echo $i; ?>" 
                       class="pagination-btn <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php
                // Next button
                if($currentPage < $totalPages): ?>
                    <a href="<?php echo URLROOT; ?>/admin/manageUsers/<?php echo $currentPage + 1; ?>" class="pagination-btn">Next</a>
                <?php endif; ?>
        </div>
    </div>
    
    <!-- Add/Edit User Modal -->
    <div class="modal" id="userModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add New User</h3>
                <button class="close-modal">&times;</button>
            </div>
            
            <form id="userForm" method="POST" action="<?php echo URLROOT; ?>/admin/saveUser">
                <input type="hidden" id="userId" name="userId" value="">
                
                <div class="user-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password">
                        <small style="color: #999; font-size: 12px;" id="passwordNote">
                            Leave blank to keep current password when editing
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="userType">User Type</label>
                        <select id="userType" name="userType" required>
                            <option value="Admin">Admin</option>
                            <option value="Coach">Coach</option>
                            <option value="Manager">Manager</option>
                            <option value="Academy-Player">Academy Player</option>
                            <option value="General-Player">General Player</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="cancel-btn" id="cancelBtn">Cancel</button>
                        <button type="submit" class="save-btn">Save User</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h3>Confirm Deletion</h3>
                <button class="close-modal">&times;</button>
            </div>
            
            <p>Are you sure you want to delete the user <strong id="deleteUserEmail"></strong>?</p>
            <p style="color: #dc3545;">This action cannot be undone.</p>
            
            <form id="deleteForm" method="POST" action="<?php echo URLROOT; ?>/admin/deleteUser">
                <input type="hidden" id="deleteUserId" name="userId" value="">
                
                <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 20px;">
                    <button type="button" class="cancel-btn" id="cancelDeleteBtn">Cancel</button>
                    <button type="submit" class="delete-btn">Delete User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Get modal elements
            const userModal = document.getElementById("userModal");
            const deleteModal = document.getElementById("deleteModal");
            const modalTitle = document.getElementById("modalTitle");
            const userForm = document.getElementById("userForm");
            const deleteForm = document.getElementById("deleteForm");
            const passwordNote = document.getElementById("passwordNote");
            
            // Add user button
            document.getElementById("addUserBtn").addEventListener("click", () => {
                modalTitle.textContent = "Add New User";
                userForm.reset();
                document.getElementById("userId").value = "";
                document.getElementById("password").required = true;
                passwordNote.style.display = "none";
                userModal.style.display = "block";
            });
            
            // Edit user buttons
            document.querySelectorAll(".edit-btn").forEach(button => {
                button.addEventListener("click", () => {
                    const userId = button.getAttribute("data-id");
                    modalTitle.textContent = "Edit User";
                    document.getElementById("userId").value = userId;
                    document.getElementById("password").required = false;
                    passwordNote.style.display = "block";
                    
                    // Fetch user data and populate form
                    fetch(`<?php echo URLROOT; ?>/admin/getUserData/${userId}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById("email").value = data.email;
                            document.getElementById("userType").value = data.userType;
                            userModal.style.display = "block";
                        })
                        .catch(error => console.error('Error fetching user data:', error));
                });
            });
            
            // Delete user buttons
            document.querySelectorAll(".delete-btn").forEach(button => {
                button.addEventListener("click", () => {
                    const userId = button.getAttribute("data-id");
                    const email = button.getAttribute("data-email");
                    
                    document.getElementById("deleteUserId").value = userId;
                    document.getElementById("deleteUserEmail").textContent = email;
                    deleteModal.style.display = "block";
                });
            });
            
            // Close modals
            document.querySelectorAll(".close-modal, .cancel-btn, #cancelDeleteBtn").forEach(element => {
                element.addEventListener("click", () => {
                    userModal.style.display = "none";
                    deleteModal.style.display = "none";
                });
            });
            
            // Close modals if clicked outside
            window.addEventListener("click", (event) => {
                if (event.target === userModal) {
                    userModal.style.display = "none";
                }
                if (event.target === deleteModal) {
                    deleteModal.style.display = "none";
                }
            });
            
            // Search functionality
            document.getElementById("searchInput").addEventListener("keyup", function() {
                const searchValue = this.value.toLowerCase();
                const rows = document.querySelectorAll("#usersTableBody tr");
                
                rows.forEach(row => {
                    const userId = row.cells[0].textContent.toLowerCase();
                    const email = row.cells[1].textContent.toLowerCase();
                    const userType = row.cells[2].textContent.toLowerCase();
                    
                    if (userId.includes(searchValue) || 
                        email.includes(searchValue) || 
                        userType.includes(searchValue)) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            });
            
            // User type filter
            document.getElementById("userTypeFilter").addEventListener("change", function() {
                const filterValue = this.value.toLowerCase();
                const rows = document.querySelectorAll("#usersTableBody tr");
                
                rows.forEach(row => {
                    if (!filterValue || row.cells[2].textContent.toLowerCase().includes(filterValue.toLowerCase())) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            });
            
            // Sorting
            document.getElementById("sortBy").addEventListener("change", function() {
                const sortValue = this.value;
                window.location.href = `<?php echo URLROOT; ?>/admin/manageUsers/1?sort=${sortValue}`;
            });
            
            // Auto-hide flash messages after 5 seconds
            const flashMessages = document.querySelectorAll('.flash-message');
            if (flashMessages.length > 0) {
                setTimeout(() => {
                    flashMessages.forEach(msg => {
                        msg.style.opacity = '0';
                        msg.style.transition = 'opacity 0.5s ease';
                        setTimeout(() => {
                            msg.style.display = 'none';
                        }, 500);
                    });
                }, 5000);
            }
        });
    </script>
</body>
</html>