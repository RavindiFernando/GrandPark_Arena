<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Sessions</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/sessions/manager-sessions.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'manager'); 
    </script> -->

    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="pending-button">Pending</button>
        </div>

        <!-- Upcoming Sessions -->
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head">Status</div>
            </div>
            <div class="table-row">
                <div class="table-cell">2024-12-01</div>
                <div class="table-cell">10:00 - 11:00</div>
                <div class="table-cell">Indoor Net 1</div>
                <div class="table-cell">John Doe</div>
                <div class="table-cell">
                    <button class="accept-button">paid</button>&nbsp &nbsp 
                    <button class="decline-button">Not paid</button>
                </div>
                <div class="table-cell">
                    <button class="accept-button">Complete</button>&nbsp &nbsp 
                    <button class="decline-button">Not Complete</button>
                </div>
            </div>
            <div class="table-row">
                <div class="table-cell">2024-12-02</div>
                <div class="table-cell">14:00 - 15:00</div>
                <div class="table-cell">Outdoor Area</div>
                <div class="table-cell">Jane Smith</div>
                <div class="table-cell">
                    <button class="accept-button">paid</button>&nbsp &nbsp 
                    <button class="decline-button">Not paid</button>
                </div>
                <div class="table-cell">
                    <button class="accept-button">Complete</button>&nbsp &nbsp 
                    <button class="decline-button">Not Complete</button>
                </div>
            </div>
        </div>

        <!-- Completed Sessions -->
        <div class="booking-table" id="completed-section" style="display: none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
            </div>
            <div class="table-row">
                <div class="table-cell">2024-11-20</div>
                <div class="table-cell">15:00 - 16:00</div>
                <div class="table-cell">Indoor Net 2</div>
                <div class="table-cell">Michael Brown</div>
            </div>
        </div>

        <!-- Pending Sessions -->
        <div class="booking-table" id="pending-section" style="display: none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Actions</div>
            </div>
            <div class="table-row">
                <div class="table-cell">2024-12-03</div>
                <div class="table-cell">09:00 - 10:00</div>
                <div class="table-cell">Indoor Net 3</div>
                <div class="table-cell">Emily Davis</div>
                <div class="table-cell">
                    <button class="accept-button">Accept</button>&nbsp &nbsp &nbsp
                    <button class="decline-button">Decline</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const pendingSection = document.getElementById('pending-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');
            const pendingButton = document.getElementById('pending-button');

            // Tab Switching Logic
            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
                pendingButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                pendingSection.style.display = 'none';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
                pendingButton.classList.remove('active');
            });

            pendingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'block';
                pendingButton.classList.add('active');
                upcomingButton.classList.remove('active');
                completedButton.classList.remove('active');
            });
        });
    </script>
</body>

</html>
