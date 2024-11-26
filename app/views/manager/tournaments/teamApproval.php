<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Approval Page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/tournaments/teamApproval.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Modal styling */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-buttons button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .confirm-btn {
            background-color: green;
            color: white;
        }

        .cancel-btn {
            background-color: red;
            color: white;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
        <script>
            localStorage.setItem('userRole', 'manager');
        </script>
    </div>

    <!-- Team Approval Container -->
    <div class="team-approval-container">
        <div class="tabs">
            <button class="tab active" id="teams-tab">Teams</button>
            <!--<button class="tab" id="completed-tab">Completed</button>-->
        </div>

        <!-- Pending Teams Section -->
        <div class="content" id="teams-content">
            <div class="filters">
                <select class="filter" id="tournament-filter">
                    <option>Tournament name</option>
                </select>
            </div>
            <div class="team-list" id="pending-teams-list">
                <?php if (!empty($data['tournaments'])): ?>
                    <?php foreach ($data['tournaments'] as $team): ?>
                        <div class="team-entry">
                            <div class="team-info">
                                <div class="date"><?= htmlspecialchars($team->category) ?></div>
                                <div class="tournament-name"><?= htmlspecialchars($team->tournamentName) ?></div>
                                <div class="team-name"><?= htmlspecialchars($team->teamName) ?></div>
                            </div>
                            <button class="view-info-btn">View info</button>
                            <div class="action-buttons">
                                <button class="accept-btn" data-id="<?= htmlspecialchars($team->teamId) ?>">Accept</button>
                                <button class="decline-btn" data-id="<?= htmlspecialchars($team->teamId) ?>">Decline</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No pending teams found.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Completed Tournaments Section --><!--
        <div class="content" id="completed-content" style="display: none;">
    <table class="completed-tournament-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Tournament Name</th>
                <th>Winner</th>
            </tr>
        </thead>
        <tbody id="completed-tournament-list">
            <?php if (!empty($data['tournaments'])): ?>
                <?php foreach ($data['tournaments'] as $team): ?>
                    <?php if ($team->status === 'confirmed'): ?>
                        <tr>
                            <td><?= htmlspecialchars($team->category) ?></td>
                            <td><?= htmlspecialchars($team->tournamentName) ?></td>
                            <td><?= htmlspecialchars($team->teamName) ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No completed tournaments available.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
            -->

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
                    ? `http://localhost/GPA-FrontEnd/ManagerTeam/confirmTeam/${teamId}`
                    : `http://localhost/GPA-FrontEnd/ManagerTeam/deleteTeam/${teamId}`;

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
