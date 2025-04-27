<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Approval Page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Fixed Navbar and Sidebar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: #0a0a0a;
        }

        /* Add padding to body to prevent content from hiding under fixed navbar */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0a0a0a;
            color: #fff;
            margin: 0;
            padding-top: 60px; /* Adjust this value based on your navbar height */
            min-height: 100vh;
        }

        .team-approval-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background-color: #151515;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            border: 1px solid #2a2a2a;
        }

        /* Tabs Styling */
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #2a2a2a;
            padding-bottom: 10px;
        }

        .tab {
            background-color: #1c1c1c;
            color: #888;
            border: none;
            padding: 12px 24px;
            margin-right: 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 1px solid #333;
        }

        .tab:hover {
            background-color: #252525;
            color: #fff;
        }

        .tab.active {
            background-color:rgb(134, 0, 0);
            color: #fff;
            border-color:rgb(215, 1, 1);
            box-shadow: 0 4px 10px rgba(255, 58, 58, 0.3);
        }

        /* Filters Styling */
        .filters {
            margin-bottom: 20px;
        }

        .filter {
            background-color: #1c1c1c;
            color: #fff;
            border: 1px solid #333;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            width: 200px;
        }

        .filter:focus {
            outline: none;
            border-color: #ff3a3a;
        }

        /* Team List Styling */
        .team-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .team-entry {
            background-color: #1c1c1c;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
        }

        .team-entry:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            border-color: #333;
        }

        .team-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .date {
            color: #888;
            font-size: 0.85rem;
        }

        .tournament-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #e0e0e0;
        }

        .team-name {
            color: #aaa;
            font-size: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .accept-btn, .decline-btn, .view-info-btn {
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .view-info-btn {
            background-color: #1c1c1c;
            color: #fff;
            border: 1px solid #444;
        }

        .view-info-btn:hover {
            background-color: #252525;
            border-color: #555;
        }

        .accept-btn {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .accept-btn:hover {
            background-color: rgba(40, 167, 69, 0.3);
            border-color: rgba(40, 167, 69, 0.5);
        }

        .decline-btn {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .decline-btn:hover {
            background-color: rgba(220, 53, 69, 0.3);
            border-color: rgba(220, 53, 69, 0.5);
        }

        /* Completed Tournament Table */
        .completed-tournament-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .completed-tournament-table thead th {
            background-color: #222;
            color: #fff;
            padding: 15px;
            text-align: left;
            font-weight: 500;
            border-bottom: 2px solid #ff3a3a;
        }

        .completed-tournament-table tbody tr {
            border-bottom: 1px solid #2a2a2a;
            background-color: #1c1c1c;
            transition: background-color 0.3s ease;
        }

        .completed-tournament-table tbody tr:nth-child(odd) {
            background-color: #181818;
        }

        .completed-tournament-table tbody tr:hover {
            background-color: #252525;
        }

        .completed-tournament-table td {
            padding: 15px;
            color: #e0e0e0;
        }

        /* Modal Styling */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: #1c1c1c;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
            color: #fff;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
        }

        .modal-buttons button {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .confirm-btn {
            background-color: #28a745;
            color: white;
        }

        .confirm-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .cancel-btn {
            background-color: #dc3545;
            color: white;
        }

        .cancel-btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        /* No Teams Message */
        p {
            color: #888;
            text-align: center;
            padding: 30px;
            background-color: #1c1c1c;
            border-radius: 8px;
            border: 1px dashed #333;
            margin: 20px 0;
        }

        .captain-name {
            color: #aaa;
            font-size: 0.9rem;
            margin-top: 3px;
        }
        .contact-no {
            color: #aaa;
            font-size: 0.9rem;
            font-weight: bold;
            margin-top: 3px;
        }
        ::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #252525;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #444;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
}
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
        <br/><br/><br/>
    <!-- Team Approval Container -->
    <div class="team-approval-container">
        <div class="tabs">
            <button class="tab active" id="teams-tab">Teams</button>
            <button class="tab" id="completed-tab">Accepted Teams</button>
        </div>

        <!-- Pending Teams Section -->
        <div class="content" id="teams-content">
            <div class="filters">
                <select class="filter" id="tournament-filter">
                    <option value="">Select Tournament</option>
                </select>
            </div>
            <div class="team-list" id="pending-teams-list">
                <?php if (!empty($data['tournaments'])): ?>
                    <?php foreach ($data['tournaments'] as $team): ?>
                        <?php if ($team->status === 'Pending'): ?>
                            <div class="team-entry">
                                <div class="team-info">
                                    <div class="date">Category: <?= htmlspecialchars($team->category) ?></div>
                                    <div class="tournament-name">Tournament: <?= htmlspecialchars($team->tournamentName) ?></div>
                                    <div class="team-name">Team: <?= htmlspecialchars($team->teamName) ?></div>
                                    <div class="captain-name">Captain: <?= htmlspecialchars($team->captainName) ?></div>
                                    <div class="contact-no">Manager Contact: <?= htmlspecialchars($team->contactNo) ?></div>
                                    <div class="contact-no">Manager Email: <?= htmlspecialchars($team->managerEmail) ?></div>
                                </div>
                                <div class="action-buttons">
                                    <button class="accept-btn" data-id="<?= htmlspecialchars($team->teamId) ?>">Accept</button>
                                    <button class="decline-btn" data-id="<?= htmlspecialchars($team->teamId) ?>">Decline</button>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No pending teams found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="content" id="completed-content" style="display: none;">
        <table class="completed-tournament-table">
            <thead>
                <tr>
                    <th>Team name</th>
                    <th>Tournament Name</th>
                    <th>Manager Name</th>
                    <th>Captain Name</th>  
                    <th>Contact No</th> 
                    <th>Manager Email</th>   
                </tr>
            </thead>
            <tbody id="completed-tournament-list">
                <?php if (!empty($data['tournaments'])): ?>
                    <?php foreach ($data['tournaments'] as $team): ?>
                        <?php if ($team->status === 'confirmed'): ?>
                            <tr>
                                <td><?= htmlspecialchars($team->teamName) ?></td>
                                <td><?= htmlspecialchars($team->tournamentName) ?></td>
                                <td><?= htmlspecialchars($team->managerName) ?></td>
                                <td><?= htmlspecialchars($team->captainName) ?></td>  
                                <td><?= htmlspecialchars($team->contactNo) ?></td>  
                                <td><?= htmlspecialchars($team->managerEmail) ?></td>   
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No completed tournaments available.</td>  
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal">
        <div class="modal-content">
            <p id="modal-message">Are you sure you want to proceed with Team ID: <span id="event-id2"></span>?</p>
            <div class="modal-buttons">
                <button id="confirm-btn" class="confirm-btn">OK</button>
                <button id="cancel-btn" class="cancel-btn">Cancel</button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
    document.addEventListener("DOMContentLoaded", () => {
    // Fetch and populate tournaments dropdown
    fetch('http://localhost/GPA-FrontEnd/ManagerTeam/getUpcomingTournaments')
        .then(response => response.json())
        .then(tournaments => {
            const dropdown = document.getElementById('tournament-filter');
            tournaments.forEach(tournament => {
                const option = document.createElement('option');
                option.value = tournament.tournamentID;
                option.textContent = tournament.tournamentName;
                dropdown.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching tournaments:', error));

    // Filter teams based on selected tournament
    document.getElementById('tournament-filter').addEventListener('change', function() {
        const selectedTournamentId = this.value;
        const selectedTournamentName = this.options[this.selectedIndex].text;
        const teamEntries = document.querySelectorAll('.team-entry');
        
        teamEntries.forEach(entry => {
            // Extract just the tournament name without the "Tournament: " prefix
            const tournamentElement = entry.querySelector('.tournament-name');
            const tournamentText = tournamentElement.textContent;
            const actualTournamentName = tournamentText.replace('Tournament: ', '');
            
            if (!selectedTournamentId || actualTournamentName === selectedTournamentName) {
                entry.style.display = 'flex';
            } else {
                entry.style.display = 'none';
            }
        });
    });

        const declineButtons = document.querySelectorAll(".decline-btn");
        const acceptButtons = document.querySelectorAll(".accept-btn");
        const modal = document.getElementById("confirmationModal");
        const eventIdSpan = document.getElementById("event-id2");
        const confirmBtn = document.getElementById("confirm-btn");
        const cancelBtn = document.getElementById("cancel-btn");
        const modalMessage = document.getElementById("modal-message");
        let teamId = null;
        let action = null;

        // Handle Decline Button Click
        declineButtons.forEach((button) => {
            button.addEventListener("click", function () {
                teamId = this.getAttribute("data-id");
                action = "decline";
                modalMessage.textContent = `Are you sure you want to decline Team ID: ${teamId}?`;
                eventIdSpan.textContent = teamId;
                modal.style.display = "flex";
            });
        });

        // Handle Accept Button Click
        acceptButtons.forEach((button) => {
            button.addEventListener("click", function () {
                teamId = this.getAttribute("data-id");
                action = "accept";
                modalMessage.textContent = `Are you sure you want to confirm Team ID: ${teamId}?`;
                eventIdSpan.textContent = teamId;
                modal.style.display = "flex";
            });
        });

        // Handle Confirm Button Click
        confirmBtn.addEventListener("click", () => {
            if (teamId) {
                const endpoint =
                    action === "accept"
                        ? `http://localhost/GPA-FrontEnd/Team/confirmTeam`
                        : `http://localhost/GPA-FrontEnd/Team/deleteTeam`;

                fetch(endpoint, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ teamId }),
                })
                    .then((response) => {
                        if (response.ok) {
                            alert(
                                action === "accept"
                                    ? `Team ID ${teamId} has been confirmed successfully.`
                                    : `Team ID ${teamId} has been declined and removed successfully.`
                            );
                            const teamEntry = document.querySelector(
                                `button[data-id="${teamId}"]`
                            ).closest(".team-entry");
                            if (teamEntry && action === "decline") teamEntry.remove();
                            
                            // Refresh the page if a team was accepted
                            if (action === "accept") {
                                location.reload();
                            }
                        } else {
                            alert(
                                `Failed to ${
                                    action === "accept" ? "confirm" : "decline"
                                } the team. Please try again.`
                            );
                        }
                    })
                    .catch((error) => console.error("Error:", error));
            }
            modal.style.display = "none";
        });

        // Handle Cancel Button Click
        cancelBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });

        // Close Modal on Outside Click
        window.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        });
    });

    document.getElementById('teams-tab').addEventListener('click', function() {
        document.getElementById('teams-content').style.display = 'block';
        document.getElementById('completed-content').style.display = 'none';
        this.classList.add('active');
        document.getElementById('completed-tab').classList.remove('active');
    });

    document.getElementById('completed-tab').addEventListener('click', function() {
        document.getElementById('teams-content').style.display = 'none';
        document.getElementById('completed-content').style.display = 'block';
        this.classList.add('active');
        document.getElementById('teams-tab').classList.remove('active');
    });
</script>

</body>

</html>