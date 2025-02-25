<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/bookingHistory.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'general-player');
    </script> -->

    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button" id="pending-button">Requests</button>
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="cancelled-button">Cancelled</button>
        </div>
        
        <div class="filter-section">
        <div class="filter-date">
            <input type="date" id="start-date" name="start-date" placeholder="Select Date">
        </div>
        <div class="filter-coach">
            <input type="text" id="coach-search" name="coach-search" placeholder="Search by Coach Name">
        </div>
        <div class="filter-type">
            <select name="type-filter" id="type-filter">
                <option value="" disabled selected>Select Type</option>
                <option value="Net Booking">Net Booking</option>
                <option value="Private Coaching">Private Coaching</option>
            </select>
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
        <div class="booking-table" id="pending-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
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
                        <div class="table-cell type"><?= htmlspecialchars($session->type) ?></div>                       
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell coach"><?= htmlspecialchars($session->name) ?></div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->totalAmount) ?></div>
                        <div class="table-cell">
                            <button id="cancel-pending-button" data-id="<?= $session->privateSessionId ?>">Cancel</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No pending sessions found</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="booking-table" id="upcoming-section" style="display:none">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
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
                        <div class="table-cell type"><?= htmlspecialchars($session->type) ?></div>                       
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell coach"><?= htmlspecialchars($session->name) ?></div>

                        <div class="table-cell payment">
                            <?php
                                if ($session->amountPaid == 0) {
                                    echo 'To be paid';
                                } elseif ($session->amountPaid < $session->totalAmount) {
                                    echo 'Partially paid';
                                } else {
                                    echo 'Paid';
                                }
                            ?>
                        </div>
                        <div class="table-cell">
                            <button id="cancel-upcoming-button" class="cancel-upcoming-button">cancel</>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No upcoming sessions found</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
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
                        <div class="table-cell type"><?= htmlspecialchars($session->type) ?></div>                       
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell coach"><?= htmlspecialchars($session->name) ?></div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->totalAmount) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No completed sessions found</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="booking-table" id="cancelled-section" style="display:none">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Refund Amount</div>
                <div class="table-cell head"></div>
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
                        <div class="table-cell type"><?= htmlspecialchars($session->type) ?></div>                       
                        <div class="table-cell venue"><?= htmlspecialchars($session->venue) ?></div>
                        <div class="table-cell coach"><?= htmlspecialchars($session->name) ?></div>                  
                        <div class="table-cell refundAmount"><?= htmlspecialchars($session->amountPaid - (0.4 * $session->totalAmount)) ?></div>
                            <?php
                            
                                /* $cancelTime = new DateTime($session->cancelTime);
                                $sessionTime = new DateTime($session->startTime);
                                $interval = $cancelTime->diff($sessionTime);
                                $hours = $interval->h + ($interval->days * 24);

                                if ($hours >= 48) {
                                    echo htmlspecialchars($session->amountPaid);
                                } else {
                                    $refundAmount = $session->amountPaid - (0.4 * $session->totalAmount);
                                    echo htmlspecialchars($refundAmount);
                                } */
                            ?>
                        </div>
                        <!-- <div class="table-cell">
                            <button class="refund-toggle" data-status="Not Collected">Not Collected</button>
                        </div> -->
                       
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No cancelled sessions found</div>
                </div>
            <?php endif; ?>
        </div>
        
        <div id="cancelModal" style="display: none;" >
            <div id="cancel-content">
                <p>Are you sure you want to cancel the following session request?</p>
                <div id="cancel-booking-details" class="booking-details"></div> <!-- Add this container -->
                    <div class="buttons">
                        <button id="confirmYes" class="confirm-button yes-button">Yes</button>
                        <button id="confirmNo" class="confirm-button no-button">No</button>
                    </div>
            </div>
        </div>        
        <!-- General Popup Modal -->
        <div id="messageModal" class="popup" style="display: none;">
            <div id="content">
                <p>Request cancelled!</p>
                <p>Your request for private coaching session has been cancelled successfully.</p>
                    <button id="cancelOkButton" class="cancelOkButton">OK</button>
            </div>
        </div>

    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
        const pendingSection = document.getElementById('pending-section');
        const upcomingSection = document.getElementById('upcoming-section');
        const completedSection = document.getElementById('completed-section');
        const cancelledSection = document.getElementById('cancelled-section');
        const pendingButton = document.getElementById('pending-button');
        const upcomingButton = document.getElementById('upcoming-button');
        const completedButton = document.getElementById('completed-button');
        const cancelledButton = document.getElementById('cancelled-button');

        

        // Function to update the table
        function updateTable(type, bookings, section) {
            section.innerHTML = ''; 
            let actions = '';
            if (type === 'pending') {
                actions = `
                    <div class="table-cell">
                        <button class="cancel-button">Cancel</button>
                    </div>`;
            } else if (type === 'upcoming') {
                actions = `
                    <div class="table-cell">
                        <button class="pay-button">Pay</button>
                        <button class="cancel-button">Cancel</button>
                    </div>`;
            }else if (type === 'cancelled') {
                actions = `
                    <div class="table-cell">
                        <button class="refund-toggle" data-status="Not Collected">Not Collected</button>
                    </div>`;
            }

            section.innerHTML = `
                <div class="table-row">
                    <div class="table-cell head">Date</div>
                    <div class="table-cell head">Time</div>
                    <div class="table-cell head">Type</div>
                    <div class="table-cell head">Venue</div>
                    <div class="table-cell head">Coach</div>
                    <div class="table-cell head">Status</div>
                    <div class="table-cell head">Payment</div>
                    ${type === 'completed' ? '' : '<div class="table-cell head"></div>'}
                </div>
            `;

            bookings.forEach(booking => {
                const row = `
                    <div class="table-row">
                        <div class="table-cell date">${booking.date}</div>
                        <div class="table-cell head">${booking.time}</div>
                        <div class="table-cell type">${booking.type}</div>
                        <div class="table-cell venue">${booking.venue}</div>
                        <div class="table-cell coach">${booking.coach}</div>
                        <div class="table-cell status">${booking.status || ''}</div>
                        <div class="table-cell payment">${booking.payment || ''}</div>
                        ${type === 'completed' ? '' : actions}
                    </div>`;
                section.innerHTML += row;
            });
        }

        // Show the Pending section by default
        pendingSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'none';

        // Set the Pending button as active by default
        pendingButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        cancelledButton.classList.remove('active');

        // Event listeners for the tabs
        pendingButton.addEventListener('click', () => {
            pendingSection.style.display = 'block';
            upcomingSection.style.display = 'none';
            completedSection.style.display = 'none';
            cancelledSection.style.display = 'none';
            pendingButton.classList.add('active');
            upcomingButton.classList.remove('active');
            completedButton.classList.remove('active');
            cancelledButton.classList.remove('active');
        });

        upcomingButton.addEventListener('click', () => {
            pendingSection.style.display = 'none';
            upcomingSection.style.display = 'block';
            completedSection.style.display = 'none';
            cancelledSection.style.display = 'none';
            pendingButton.classList.remove('active');
            upcomingButton.classList.add('active');
            completedButton.classList.remove('active');
            cancelledButton.classList.remove('active');
        });

        completedButton.addEventListener('click', () => {
            pendingSection.style.display = 'none';
            upcomingSection.style.display = 'none';
            completedSection.style.display = 'block';
            cancelledSection.style.display = 'none';
            pendingButton.classList.remove('active');
            completedButton.classList.add('active');
            upcomingButton.classList.remove('active');
            cancelledButton.classList.remove('active');
        });

        cancelledButton.addEventListener('click', () => {
            pendingSection.style.display = 'none';
            upcomingSection.style.display = 'none';
            completedSection.style.display = 'none';
            cancelledSection.style.display = 'block';
            pendingButton.classList.remove('active');
            completedButton.classList.remove('active');
            upcomingButton.classList.remove('active');
            cancelledButton.classList.add('active');
        });

        const refundButtons = document.querySelectorAll('.refund-toggle');
        
        refundButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Toggle the refund status
                const currentStatus = button.getAttribute('data-status');
                if (currentStatus === 'Not Collected') {
                    button.textContent = 'Collected';
                    button.setAttribute('data-status', 'Collected');
                    button.classList.add('collected');
                } else {
                    button.textContent = 'Not Collected';
                    button.setAttribute('data-status', 'Not Collected');
                    button.classList.remove('collected');
                }
            });
        });


    });

    </script>
    <script src="/GPA-FrontEnd/public/js/general-player/sessions/bookingHistory.js?v=<?php echo time(); ?>"></script>
</body>

</html>