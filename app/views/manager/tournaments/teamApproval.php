<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teamApproval page</title>
    <link rel="stylesheet" href="../../../../public/css/manager/tournaments/teamApproval.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'manager'); 
    </script>

    <div class="team-approval-container">
        <div class="tabs">
            <button class="tab active" id="teams-tab">Teams</button>
            <button class="tab" id="completed-tab">Completed</button>
        </div>

        <div class="content" id="teams-content">
            <div class="filters">
                <select class="filter" id="date-filter">
                    <option>Date</option>
                    <!-- Add more date filter options here -->
                </select>
                <select class="filter" id="tournament-filter">
                    <option>Tournament name</option>
                    <!-- Add more tournament filter options here -->
                </select>
            </div>

            <div class="team-list">
                <!-- Team Entry 1 -->
                <div class="team-entry">
                    <div class="team-info">
                        <div class="date">26 Jul 2024 (Mon) 15:00-16:00</div>
                        <div class="tournament-name">GPA Super 8's</div>
                        <div class="team-name">Sunrises Hyderabad</div>
                    </div>
                    <button class="view-info-btn">View info</button>
                    <div class="action-buttons">
                        <button class="accept-btn">Accept</button>
                        <button class="decline-btn">Decline</button>
                    </div>
                </div>

                <!-- Additional team entries can be added here -->
            </div>

            <div class="bulk-actions">
                <button class="accept-all-btn">Accept All</button>
                <button class="decline-all-btn">Decline All</button>
            </div>
        </div>

        <div class="content" id="completed-content" style="display: none;">
            <table class="completed-tournament-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tournament Name</th>
                        <th>Winner</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>26 Jul 2024 (Mon)</td>
                        <td>GPA Super 8's</td>
                        <td>Sunrises Hyderabad</td>
                    </tr>
                    <!-- Additional completed tournament entries can be added here -->
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <script src="../../../../public/js/components/teamapproval.js"></script>
</body>

</html>
