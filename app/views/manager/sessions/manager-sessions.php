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


    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="cancelled-button">Cancelled</button>
        </div>
            <div class="filter-section">
            <div class="filter-date">
                <input type="date" id="start-date" name="start-date" placeholder="Select Date">
            </div>
            <div class="filter-player">
                <input type="text" id="player-search" name="player-search" placeholder="Search by Player Name">
            </div>
            <button class="clear-all" id="clear-filters">Clear All</button>
        </div>

        <!-- Upcoming Tab -->
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Payment Status</div>
                <div class="table-cell head"></div>
            </div>
            <?php if (!empty($data['upcomingSessions'])): ?>
                <?php foreach ($data['upcomingSessions'] as $session): ?>
                    <div class="table-row">
                        <div class="table-cell date"><?= htmlspecialchars($session->date) ?></div>
                        <div class="table-cell time">
                            <?php
                                $startTime = new DateTime($session->startTime);
                                $endTime = clone $startTime;
                                $endTime->modify('+1 hour');
                                echo htmlspecialchars($startTime->format('H:i') . ' - ' . $endTime->format('H:i'));
                            ?>
                        </div>                        
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
                        <div class="table-cell coach"><?= htmlspecialchars($session->name) ?></div>
                        <div class="table-cell type"><?= htmlspecialchars($session->type) ?></div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->status) ?></div>
                        <div class="table-cell">
                            <div class="button-container">
                                <div class="button-data" data-text="Cancel" data-variant="secondary" type="button"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No upcoming sessions found</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Completed Tab -->
        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Type</div>
            </div>
            <?php if (!empty($data['completedSessions'])): ?>
                <?php foreach ($data['completedSessions'] as $session): ?>
                    <div class="table-row">
                        <div class="table-cell date"><?= htmlspecialchars($session->date) ?></div>
                        <div class="table-cell time">
                            <?php
                                $startTime = new DateTime($session->startTime);
                                $endTime = clone $startTime;
                                $endTime->modify('+1 hour');
                                echo htmlspecialchars($startTime->format('H:i') . ' - ' . $endTime->format('H:i'));
                            ?>
                        </div>
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No completed sessions found</div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Cancelled Tab -->
        <div class="booking-table" id="cancelled-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Cancelled By</div>
                <div class="table-cell head">Reason for Cancellation</div>
            </div>
            <?php if (!empty($data['cancelledSessions'])): ?>
                <?php foreach ($data['cancelledSessions'] as $session): ?>
                    <div class="table-row">
                        <div class="table-cell date"><?= htmlspecialchars($session->date) ?></div>
                        <div class="table-cell time">
                            <?php
                                $startTime = new DateTime($session->startTime);
                                $endTime = clone $startTime;
                                $endTime->modify('+1 hour');
                                echo htmlspecialchars($startTime->format('H:i') . ' - ' . $endTime->format('H:i'));
                            ?>
                        </div>                        
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
                        <div class="table-cell cancelledBy"><?= htmlspecialchars($session->cancelledBy) ?></div>
                        <div class="table-cell reason"><?= htmlspecialchars($session->reason) ?></div> 
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No cancelled sessions found</div>
                </div>
            <?php endif; ?>
        </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const cancelledSection = document.getElementById('cancelled-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');
            const cancelledButton = document.getElementById('cancelled-button');
            
            // Tab Switching Logic
            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                cancelledSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
                cancelledButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                cancelledSection.style.display = 'none';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
                cancelledButton.classList.remove('active');
            });

            cancelledButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'none';
                cancelledSection.style.display = 'block';
                cancelledButton.classList.add('active');
                upcomingButton.classList.remove('active');
                completedButton.classList.remove('active');
            });
        });
    </script>
    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
    <script src="/GPA-FrontEnd/public/js/manager/sessions/manager-sessions.js?v=<?php echo time(); ?>"></script>
</body>

</html>
