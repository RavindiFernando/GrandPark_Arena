<?php
    require_once APPROOT.'/helpers/auth_check.php';
    require_once APPROOT.'/helpers/flash_helper.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Player Approval</title>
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
        .player-approval-container {
            max-width: 1000px;
            margin: 10px auto;
            padding: 10px;
            background-color: #000;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            color: #fff;
            margin-bottom: 15px;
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

        /* Tab styling */
        .tabs {
            display: flex;
            margin-bottom: 25px;
            justify-content: left;
            width: 55%;
        }

        .tab {
            padding: 12px 25px;
            border: 1px solid #fff;
            border-radius: 5px 5px 0 0;
            background-color:rgba(65, 62, 62, 0.92);
            color: #fff;
            cursor: pointer;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
            position: relative;
        }

       
        .tab.active {
           background-color:rgba(234, 15, 15, 0.92);
           border-radius: 5px 5px 0 0;
        }
        
        .tab.active:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: rgb(183, 16, 16);;
        }

        /* Player list styling */
        .player-list {
            background-color: #000;
            border-radius: 10px;
        }

        .player-entry {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 20px;
            background-color: #000;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-left: 4px solid #ff3a3a;
        }
        
        .player-entry:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .player-info {
            display: flex;
            flex-direction: column;
            width: 60%;
        }

        .name, .age, .email, .contact, .parent-name, .age-category, .medical-issues, .status {
            margin-bottom: 8px;
            font-size: 14px;
            color: #fff;
        }
        
        .name {
            font-size: 16px;
            font-weight: 600;
        }
        
        .status span {
            font-weight: 600;
        }

        /* Button styling */
        .view-info-btn {
            padding: 10px 18px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        
        .view-info-btn:hover {
            background-color: #555;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .accept-btn, .decline-btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .accept-btn {
            background-color: #28a745;
            color: #fff;
        }
        
        .accept-btn:hover {
            background-color: #218838;
        }

        .decline-btn {
            background-color: #dc3545;
            color: #fff;
        }
        
        .decline-btn:hover {
            background-color: #c82333;
        }

        /* Content display */
        .content {
            display: none;
        }

        .content.active {
            display: block;
        }

        /* Player details section */
        .player-details {
            display: none;
            background-color: #000;
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
            border: 2px solid #ff3a3a;
            font-size: 14px;
            animation: fadeIn 0.3s ease;
            color: #fff;
            margin-left: 10px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .player-details.show {
            display: block;
        }
        
        .player-details div {
            margin-bottom: 8px;
        }

        /* Message styling */
        .no-players-message {
            text-align: center;
            padding: 30px;
            font-style: italic;
            color: #fff;
            background-color: #333;
            border-radius: 8px;
            margin: 20px 0;
        }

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
    </style>
</head>


<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
    
    <div class="player-approval-container">
        <h2>Academy Player Approval</h2>
        
        <?php flash('admin_message'); ?>
        
        <div class="tabs">
            <button class="tab active" id="pending-tab">Pending Players</button>
            <button class="tab" id="approved-tab">Approved Players</button>
            <button class="tab" id="declined-tab">Declined Players</button>
        </div>

        <!-- Pending Players Section -->
        <div class="content active" id="pending-content">
            <div class="player-list">
                <?php if(!empty($data['pendingRequests'])): ?>
                    <?php foreach($data['pendingRequests'] as $request): ?>
                        <div class="player-entry">
                            <div class="player-info">
                                <div class="name"><strong>Name:</strong> <?php echo htmlspecialchars($request->firstName . ' ' . $request->lastName); ?></div>
                                <div class="age"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="email"><strong>Email:</strong> <?php echo htmlspecialchars($request->email); ?></div>
                            </div>
                            <button class="view-info-btn" data-id="<?php echo $request->requestId; ?>">View Info</button>
                            <div class="action-buttons">
                                <form action="<?php echo URLROOT; ?>/admin/processRequest" method="POST" style="display: inline;">
                                    <input type="hidden" name="requestId" value="<?php echo $request->requestId; ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="accept-btn">Accept</button>
                                </form>
                                <form action="<?php echo URLROOT; ?>/admin/processRequest" method="POST" style="display: inline;">
                                    <input type="hidden" name="requestId" value="<?php echo $request->requestId; ?>">
                                    <input type="hidden" name="action" value="decline">
                                    <button type="submit" class="decline-btn">Decline</button>
                                </form>
                            </div>
                            
                            <!-- Detailed player information (hidden by default) -->
                            <div class="player-details" id="details-<?php echo $request->requestId; ?>">
                                <div class="contact"><strong>Contact:</strong> <?php echo htmlspecialchars($request->contactNumber); ?></div>
                                <div class="parent-name"><strong>Parent Name:</strong> <?php echo htmlspecialchars($request->parentName); ?></div>
                                <div class="age-category"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="medical-issues"><strong>Medical Issues:</strong> <?php echo !empty($request->medicalIssues) ? htmlspecialchars($request->medicalIssues) : 'None'; ?></div>
                                <div class="dob"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($request->dateOfBirth); ?></div>
                                <div class="gender"><strong>Gender:</strong> <?php echo htmlspecialchars($request->gender); ?></div>
                                <div class="request-date"><strong>Request Date:</strong> <?php echo htmlspecialchars($request->requestDate); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-players-message">No pending requests at this time.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Approved Players Section -->
        <div class="content" id="approved-content">
            <div class="player-list">
                <?php if(!empty($data['approvedRequests'])): ?>
                    <?php foreach($data['approvedRequests'] as $request): ?>
                        <div class="player-entry">
                            <div class="player-info">
                                <div class="name"><strong>Name:</strong> <?php echo htmlspecialchars($request->firstName . ' ' . $request->lastName); ?></div>
                                <div class="age"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="email"><strong>Email:</strong> <?php echo htmlspecialchars($request->email); ?></div>
                                <div class="status"><strong>Status:</strong> <span style="color: green;">Approved</span></div>
                            </div>
                            <button class="view-info-btn" data-id="<?php echo $request->requestId; ?>">View Info</button>
                            
                            <!-- Detailed player information (hidden by default) -->
                            <div class="player-details" id="details-<?php echo $request->requestId; ?>">
                                <div class="contact"><strong>Contact:</strong> <?php echo htmlspecialchars($request->contactNumber); ?></div>
                                <div class="parent-name"><strong>Parent Name:</strong> <?php echo htmlspecialchars($request->parentName); ?></div>
                                <div class="age-category"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="medical-issues"><strong>Medical Issues:</strong> <?php echo !empty($request->medicalIssues) ? htmlspecialchars($request->medicalIssues) : 'None'; ?></div>
                                <div class="dob"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($request->dateOfBirth); ?></div>
                                <div class="gender"><strong>Gender:</strong> <?php echo htmlspecialchars($request->gender); ?></div>
                                <div class="request-date"><strong>Request Date:</strong> <?php echo htmlspecialchars($request->requestDate); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-players-message">No approved players yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Declined Players Section -->
        <div class="content" id="declined-content">
            <div class="player-list">
                <?php if(!empty($data['declinedRequests'])): ?>
                    <?php foreach($data['declinedRequests'] as $request): ?>
                        <div class="player-entry">
                            <div class="player-info">
                                <div class="name"><strong>Name:</strong> <?php echo htmlspecialchars($request->firstName . ' ' . $request->lastName); ?></div>
                                <div class="age"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="email"><strong>Email:</strong> <?php echo htmlspecialchars($request->email); ?></div>
                                <div class="status"><strong>Status:</strong> <span style="color: red;">Declined</span></div>
                            </div>
                            <button class="view-info-btn" data-id="<?php echo $request->requestId; ?>">View Info</button>
                            
                            <!-- Detailed player information (hidden by default) -->
                            <div class="player-details" id="details-<?php echo $request->requestId; ?>">
                                <div class="contact"><strong>Contact:</strong> <?php echo htmlspecialchars($request->contactNumber); ?></div>
                                <div class="parent-name"><strong>Parent Name:</strong> <?php echo htmlspecialchars($request->parentName); ?></div>
                                <div class="age-category"><strong>Age Category:</strong> <?php echo htmlspecialchars($request->ageCategory); ?></div>
                                <div class="medical-issues"><strong>Medical Issues:</strong> <?php echo !empty($request->medicalIssues) ? htmlspecialchars($request->medicalIssues) : 'None'; ?></div>
                                <div class="dob"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($request->dateOfBirth); ?></div>
                                <div class="gender"><strong>Gender:</strong> <?php echo htmlspecialchars($request->gender); ?></div>
                                <div class="request-date"><strong>Request Date:</strong> <?php echo htmlspecialchars($request->requestDate); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-players-message">No declined requests.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

       <!-- JavaScript -->
          <!-- JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Tab switching functionality
            const pendingTab = document.getElementById("pending-tab");
            const approvedTab = document.getElementById("approved-tab");
            const declinedTab = document.getElementById("declined-tab");
            const pendingContent = document.getElementById("pending-content");
            const approvedContent = document.getElementById("approved-content");
            const declinedContent = document.getElementById("declined-content");

            pendingTab.addEventListener("click", () => {
                pendingContent.classList.add("active");
                approvedContent.classList.remove("active");
                declinedContent.classList.remove("active");
                pendingTab.classList.add("active");
                approvedTab.classList.remove("active");
                declinedTab.classList.remove("active");
            });

            approvedTab.addEventListener("click", () => {
                pendingContent.classList.remove("active");
                approvedContent.classList.add("active");
                declinedContent.classList.remove("active");
                pendingTab.classList.remove("active");
                approvedTab.classList.add("active");
                declinedTab.classList.remove("active");
            });

            declinedTab.addEventListener("click", () => {
                pendingContent.classList.remove("active");
                approvedContent.classList.remove("active");
                declinedContent.classList.add("active");
                pendingTab.classList.remove("active");
                approvedTab.classList.remove("active");
                declinedTab.classList.add("active");
            });

            // View info button functionality
            const viewInfoButtons = document.querySelectorAll(".view-info-btn");
            viewInfoButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const playerId = button.getAttribute("data-id");
                    const detailsDiv = document.getElementById(`details-${playerId}`);
                    
                    if (detailsDiv.classList.contains("show")) {
                        detailsDiv.classList.remove("show");
                        button.textContent = "View Info";
                    } else {
                        detailsDiv.classList.add("show");
                        button.textContent = "Hide Info";
                    }
                });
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
