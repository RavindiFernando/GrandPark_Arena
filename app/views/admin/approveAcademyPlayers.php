<?php
    require_once APPROOT.'/helpers/auth_check.php';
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
    <style>
        body {
            background-color: black;
            color: black;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        
        /* General container styling */
        .player-approval-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #e6e6e6;
            border-radius: 10px;
        }

        .tabs {
            display: flex;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            border-bottom: 2px solid transparent;
            background-color: #fff;
            cursor: pointer;
        }

        .tab.active {
            border-bottom: 2px solid red;
        }

        .player-list {
            background-color: #f8f8f8;
            padding: 20px;
            border-radius: 10px;
        }

        .player-entry {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .player-info {
            display: flex;
            flex-direction: column;
            width: 60%;
        }

        .name,
        .age,
        .email,
        .contact,
        .parent-name,
        .age-category,
        .medical-issues {
            margin-bottom: 5px;
        }

        .view-info-btn {
            padding: 10px 20px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .accept-btn,
        .decline-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .accept-btn {
            background-color: #28a745;
            color: #fff;
        }

        .decline-btn {
            background-color: #dc3545;
            color: #fff;
        }

        .content {
            display: none;
        }

        .content.active {
            display: block;
        }

        .player-details {
            display: none;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .player-details.show {
            display: block;
        }

        .no-players-message {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
        }

        .flash-message {
            padding: 10px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .flash-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .flash-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
        });
    </script>
</body>
</html>
