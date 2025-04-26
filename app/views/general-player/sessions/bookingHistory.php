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
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
            <button class="tab-button" id="cancelled-button">Cancelled</button>
        </div>
        
        <div class="filter-section">
        <div class="filter-date">
            <label for="start-date">Start Date:</label>
            <input type="date" id="start-date" name="start-date" placeholder="Select Date">
            <label for="end-date">End Date:</label>
            <input type="date" id="end-date" name="end-date" placeholder="Select Date">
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
        

        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
            <div class="table-cell head"></div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head"></div>
            </div>
            <?php if (!empty($data['upcomingSessions'])): ?>
                <?php foreach ($data['upcomingSessions'] as $session): ?>
                    <div class="table-row"  data-type="<?= htmlspecialchars($session->type) ?>">
                    <div class="table-cell type" data-type="<?= htmlspecialchars($session->type) ?>">
                        <?php if ($session->type == 'Private Coaching'): ?>
                            <i class="fas fa-user"></i> <!-- Icon for Private Coaching -->
                        <?php else: ?>
                            <i class="fas fa-futbol"></i> <!-- Icon for Net Booking -->
                        <?php endif; ?>
                    </div>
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
                        <div class="table-cell coach">
                            <?php if ($session->type == 'Private Coaching'): ?>
                                <?= htmlspecialchars($session->name) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->totalAmount) ?></div>
                            <!-- <div class="payment-status">
                                <?php
                                    if ($session->amountPaid < $session->totalAmount) {
                                        echo 'Partially';
                                    } else {
                                        echo 'Fully';
                                    }
                                ?>
                            </div>
                            <button class="payment-details-toggle" data-title="Payment Details">
                                <i class="fas fa-info-circle"></i>
                            </button>
                            
                            <div class="payment-details-dropdown">
                                <div class="payment-details-content">
                                    <div class="payment-detail">
                                        <span>Amount Paid:</span>
                                        <span>Rs.<?= number_format($session->amountPaid, 2) ?></span>
                                    </div>
                                    <div class="payment-detail">
                                        <span>Total Amount:</span>
                                        <span>Rs.<?= number_format($session->totalAmount, 2) ?></span>
                                    </div>
                                    <div class="payment-detail">
                                        <span>Remaining:</span>
                                        <span>Rs.<?= number_format($session->totalAmount - $session->amountPaid, 2) ?></span>
                                    </div>
                                    
                                </div>
                            </div> -->
                            <!-- </div> -->
                            <div class="table-cell ">
                            <div class="button-container">
                            <!-- <?php if ($session->amountPaid < $session->totalAmount): ?>
                                <button class="pay-button" data-title="Pay Now" data-session-id="<?= $session->privateSessionId ?>">
                                    <i class="fas fa-credit-card"></i>
                                </button>
                            <?php endif; ?> -->

                            <button class="cancel-button" data-title="Cancel Session" data-session-id="<?= $session->privateSessionId ?>" data-start-time="<?= $session->startTime ?>" data-date="<?= $session->date ?>" data-amount-paid="<?= $session->amountPaid ?>">
                                <i class="fas fa-times"></i>
                            </button>
                            <div id="confirmation2" class="popup">
                            <div id="content">
                                <h3 style="color: white;"><i class="fas fa-times" style="margin-right: 8px; background-color:rgb(164, 11, 0); color: white; border-radius: 50%; padding: 6px; font-size: 16px; width: 15px; height: 15px;" ></i>Are you sure you want to cancel this session?</h3>
                                
                                <label for="cancellationReason">Cancellation Reason:</label>
                                <textarea id="cancellationReason" maxlength="75" class="input-box" placeholder="Please provide a reason for cancellation" rows="4"></textarea>
                                <span class="char-note">* Max 75 characters</span>
                                
                                <p><strong>Refund Amount:</strong> <span id="refundAmount">Rs.0.00</span></p>
                                <div class="refund-details">
                                <ul>
                                    <li>A full refund is available if cancelled more than 48 hours before the session; otherwise, 60% refund applies.</li>
                                    <li>Refunds can be collected at the Grand Park Arena office during working hours.</li>
                                </ul>
                                </div>
                                <div class="buttons">
                                <button id="confirmNo2" class="confirm-button no-button">Go Back</button>
                                    <button id="confirmYes2" class="confirm-button yes-button" data-id="">Cancel Session</button>
                                    
                                </div>
                            </div>
                        </div>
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
        
        
        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
            <div class="table-cell head"></div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
            </div>
        <?php if (!empty($data['completedSessions'])): ?>
                <?php foreach ($data['completedSessions'] as $session): ?>
                    <div class="table-row" data-type="<?= htmlspecialchars($session->type) ?>">
                    <div class="table-cell type" data-type="<?= htmlspecialchars($session->type) ?>">
                        <?php if ($session->type == 'Private Coaching'): ?>
                            <i class="fas fa-user"></i> <!-- Icon for Private Coaching -->
                        <?php else: ?>
                            <i class="fas fa-futbol"></i> <!-- Icon for Net Booking -->
                        <?php endif; ?>
                    </div>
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
                        <div class="table-cell coach">
                            <?php if ($session->type == 'Private Coaching'): ?>
                                <?= htmlspecialchars($session->name) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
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
            <div class="table-cell head"></div>
                <div class="table-cell head">Cancelled By</div>
                <div class="table-cell head">Cancelled On</div>
                <div class="table-cell head">Reason for Cancellation</div>
                <div class="table-cell head">Refund</div>
                <div class="table-cell head"></div>
            </div>
            <?php if (!empty($data['cancelledSessions'])): ?>
                <?php foreach ($data['cancelledSessions'] as $session): ?>
                    <div class="table-row" data-type="<?= htmlspecialchars($session->type) ?>">
                    <div class="table-cell type" data-type="<?= htmlspecialchars($session->type) ?>">
                        <?php if ($session->type == 'Private Coaching'): ?>
                            <i class="fas fa-user"></i> <!-- Icon for Private Coaching -->
                        <?php else: ?>
                            <i class="fas fa-futbol"></i> <!-- Icon for Net Booking -->
                        <?php endif; ?>
                    </div>
                    <div class="table-cell cancelledBy">
                            <?php
                                if (strpos($session->cancelledBy, 'C') === 0) {
                                    echo 'Coach';
                                } elseif (strpos($session->cancelledBy, 'P') === 0) {
                                    echo 'Player';
                                } else {
                                    echo 'Manager';
                                }
                            ?>
                        </div>
                        <div class="table-cell cancelledAt"><?= htmlspecialchars($session->cancelledAt) ?></div>
                        <div class="table-cell reason" data-full-text="<?= htmlspecialchars($session->reason) ?>">
                            <?= htmlspecialchars(substr($session->reason, 0, 20) . (strlen($session->reason) > 30 ? '...' : '')) ?>
                        </div>
                        <div class="table-cell refund">
                            <div class="refund-status">
                            <?= htmlspecialchars($session->refundStatus) ?>
                            </div>
                            <button class="refund-details-toggle" data-title="Refund Details">
                                <i class="fas fa-chevron-down"></i>
                            </button>

                            <!-- Refund details dropdown (hidden by default) -->
                            <div class="refund-details-dropdown">
                                <div class="refund-details-content">
                                    <div class="refund-detail">
                                        <span>Amount Paid:</span>
                                        <span>Rs.<?= number_format($session->totalAmount, 2) ?></span>
                                    </div>
                                    <!-- <div class="refund-detail">
                                        <span>Total Amount:</span>
                                        <span>Rs.<?= number_format($session->totalAmount, 2) ?></span>
                                    </div> -->
                                    <div class="refund-detail">
                                        <span>Refund Amount:</span>
                                        <span>Rs.<?= number_format($session->refundAmount , 2) ?></span>
                                    </div>
                                    <?php if ($session->refundStatus == "Collected"): ?>
                                            <div class="refund-collected-at">
                                                <span>Refund Collected At:</span>
                                                <span><?= htmlspecialchars($session->refundCollectedAt) ?></span>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>                  
                        <div class="table-cell action">
                            <button class="session-button" data-title="Session Details" data-session-id="<?= $session->privateSessionId ?>">
                                Session Details
                            </button>
                            <div class="session-details-dropdown">
                                <div class="session-details-content">
                                    <div class="session-detail">
                                        <span>Date:</span>
                                        <span><?= htmlspecialchars($session->date) ?></span>
                                    </div>
                                    <div class="session-detail">
                                        <span>Time:</span>
                                        <span><?php
                                            $startTime = new DateTime($session->startTime);
                                            $endTime = clone $startTime;
                                            $endTime->modify('+1 hour');
                                            echo htmlspecialchars($startTime->format('H:i') . ' - ' . $endTime->format('H:i'));
                                        ?></span>
                                    </div>
                                    <div class="session-detail">
                                        <span>Venue:</span>
                                        <span><?= htmlspecialchars($session->venue) ?></span>
                                    </div>
                                    <div class="session-detail">
                                        <span>Coach:</span>
                                        <?php if ($session->type == 'Private Coaching'): ?>
                                            <?= htmlspecialchars($session->name) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                        
                       
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="5">No cancelled sessions found</div>
                </div>
            <?php endif; ?>
        </div>
        
              
        <!-- General Popup Modal -->
        <div id="messageModal" class="popup">
        <div id="content">
            <p id="modalMessage">This is a placeholder message.</p>
            <button id="modalOkButton" class="confirm-button">OK</button>
        </div>
        </div>
        <div id="processingModal" class="popup">
            <div id="content" class="processing-content">
                <div class="spinner">
                    <div class="bounce1"></div>
                    <div class="bounce2"></div>
                    <div class="bounce3"></div>
                </div>
                <p>Processing your cancellation request...</p>
                <p class="small-text">Please wait while we send confirmation emails and update your booking.</p>
            </div>
        </div>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
        const upcomingSection = document.getElementById('upcoming-section');
        const completedSection = document.getElementById('completed-section');
        const cancelledSection = document.getElementById('cancelled-section');
        const upcomingButton = document.getElementById('upcoming-button');
        const completedButton = document.getElementById('completed-button');
        const cancelledButton = document.getElementById('cancelled-button');

        

        // Function to update the table
        function updateTable(type, bookings, section) {
            section.innerHTML = ''; 
            let actions = '';
            if (type === 'upcoming') {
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


       
        upcomingSection.style.display = 'block';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'none';

       
        upcomingButton.classList.add('active');
        completedButton.classList.remove('active');
        cancelledButton.classList.remove('active');

        // Event listeners for the tabs
        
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