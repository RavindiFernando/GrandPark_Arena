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
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>

        body 
        {
            background-color: black;
            color: black; /* To ensure text is readable on a black background */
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
        .skill-level {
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
    </style>
</head>

<body>
<div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--         <script>
            localStorage.setItem('userRole', 'admin');
        </script> -->
    </div>
    <div class="player-approval-container">
        <h2>Academy Player Approval</h2>
        <div class="tabs">
            <button class="tab active" id="players-tab">Pending Players</button>
            <button class="tab" id="approved-tab">Approved</button>
        </div>

        <!-- Pending Players Section -->
        <div class="content" id="players-content">
            <div class="player-list">
                <div class="player-entry">
                    <div class="player-info">
                        <div class="name"><strong>Name:</strong> John Doe</div>
                        <div class="age"><strong>Age:</strong> 16</div>
                        <div class="skill-level"><strong>Skill Level:</strong> Intermediate</div>
                    </div>
                    <button class="view-info-btn">View Info</button>
                    <div class="action-buttons">
                        <button class="accept-btn" data-id="1">Accept</button>
                        <button class="decline-btn" data-id="1">Decline</button>
                    </div>
                </div>
                <div class="player-entry">
                    <div class="player-info">
                        <div class="name"><strong>Name:</strong> Jane Smith</div>
                        <div class="age"><strong>Age:</strong> 18</div>
                        <div class="skill-level"><strong>Skill Level:</strong> Advanced</div>
                    </div>
                    <button class="view-info-btn">View Info</button>
                    <div class="action-buttons">
                        <button class="accept-btn" data-id="2">Accept</button>
                        <button class="decline-btn" data-id="2">Decline</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved Players Section -->
        <div class="content" id="approved-content" style="display: none;">
            <p>No approved players yet.</p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const playersTab = document.getElementById("players-tab");
            const approvedTab = document.getElementById("approved-tab");
            const playersContent = document.getElementById("players-content");
            const approvedContent = document.getElementById("approved-content");

            playersTab.addEventListener("click", () => {
                playersContent.style.display = "block";
                approvedContent.style.display = "none";
                playersTab.classList.add("active");
                approvedTab.classList.remove("active");
            });

            approvedTab.addEventListener("click", () => {
                playersContent.style.display = "none";
                approvedContent.style.display = "block";
                playersTab.classList.remove("active");
                approvedTab.classList.add("active");
            });

            const acceptButtons = document.querySelectorAll(".accept-btn");
            const declineButtons = document.querySelectorAll(".decline-btn");

            acceptButtons.forEach(button => {
                button.addEventListener("click", () => {
                    alert(`Player ID ${button.getAttribute("data-id")} accepted!`);
                });
            });

            declineButtons.forEach(button => {
                button.addEventListener("click", () => {
                    alert(`Player ID ${button.getAttribute("data-id")} declined!`);
                });
            });
        });
    </script>
</body>

</html>
