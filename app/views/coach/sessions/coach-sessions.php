<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coach sessions</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/coach/sessions/coach-sessions.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script>

    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="pending-button">Pending</button>
            <button class="tab-button" id="cancelled-button">Cancelled</button>
        </div>
        <div class="filter-section">
        <div class="filter-date">
            <input type="date" id="start-date" name="start-date" placeholder="Select Date">
        </div>
        <div class="filter-player">
            <input type="text" id="player-search" name="player-search" placeholder="Search by Player Name">
        </div>
            
            <!-- <div class="filter-dropdown">
                <select name="payment-filter" id="payment-filter">
                    <label for="payment-filter">Payment Status</label>
                    <option value="" disabled selected>Payment Status</option>
                    <option value="" disabled selected>Paid</option>
                    <option value="" disabled selected>Unpaid</option>
                    <option value="" disabled selected>Partially Paid</option>
                </select>
            </div> -->
            <button class="clear-all" id="clear-filters">Clear All</button>
        </div>

        <div class="booking-table" id="pending-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head"></div>
            </div>
            <?php if (!empty($data['pendingSessions'])): ?>
                <?php foreach ($data['pendingSessions'] as $session): ?>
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
                        <div class="table-cell">
                            <div class="button-container">
                                <button class="accept-button" data-session-id="<?= $session->privateSessionId ?>">Accept</button>
                                <button class="decline-button" data-session-id="<?= $session->privateSessionId ?>">Decline</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No pending sessions found</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Upcoming Tab -->
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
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
                        </div>                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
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

        <!-- Popup Modal for Accept -->
        <div id="confirmation" class="popup">
            <div id="content">
                <p>Are you sure you want to accept?</p>
                <div class="buttons">
                    <button id="confirmYes" class="confirm-button yes-button">Yes</button>
                    <button id="confirmNo" class="confirm-button no-button">No</button>
                </div>
            </div>
        </div>

        <!-- Popup Modal for Decline -->
        <div id="confirmation2" class="popup">
            <div id="content">
                <p>Are you sure you want to decline?</p>
                <div class="buttons">
                    <button id="confirmYes2" class="confirm-button yes-button">Yes</button>
                    <button id="confirmNo2" class="confirm-button no-button">No</button>
                </div>
            </div>
        </div>

        <!-- General Popup Modal -->
        <div id="messageModal" class="popup">
            <div id="content">
                <p id="modalMessage">This is a placeholder message.</p>
                <button id="modalOkButton" class="confirm-button">OK</button>
            </div>
        </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const pendingSection = document.getElementById('pending-section');
            const cancelledSection = document.getElementById('cancelled-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');
            const pendingButton = document.getElementById('pending-button');
            const cancelledButton = document.getElementById('cancelled-button');

            // Event listeners for the tabs
            pendingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'block';
                cancelledSection.style.display = 'none';
                pendingButton.classList.add('active');
                upcomingButton.classList.remove('active');
                completedButton.classList.remove('active');
                cancelledButton.classList.remove('active');
            });

            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'none';
                cancelledSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
                pendingButton.classList.remove('active');
                cancelledButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                pendingSection.style.display = 'none';
                cancelledSection.style.display = 'none';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
                pendingButton.classList.remove('active');
                cancelledButton.classList.remove('active');
            });

            cancelledButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'none';
                pendingSection.style.display = 'none';
                cancelledSection.style.display = 'block';
                cancelledButton.classList.add('active');
                upcomingButton.classList.remove('active');
                completedButton.classList.remove('active');
                pendingButton.classList.remove('active');
        });
    });
    </script>

    
    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
    <script src="/GPA-FrontEnd/public/js/coach/sessions/coach-sessions.js?v=<?php echo time(); ?>"></script>
    
</body>

</html>