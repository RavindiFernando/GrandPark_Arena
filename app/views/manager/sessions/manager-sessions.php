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
            <label for="start-date">Start Date:</label>
            <input type="date" id="start-date" name="start-date" placeholder="Select Date">
            <label for="end-date">End Date:</label>
            <input type="date" id="end-date" name="end-date" placeholder="Select Date">
            </div>
            <div class="filter-player">
                <input type="text" id="player-search" name="player-search" placeholder="Search by Player Name">
            </div>
            <div class="filter-coach">
                <input type="text" id="coach-search" name="coach-search" placeholder="Search by Coach Name">
            </div>
            <div class="filter-type">
                <select id="session-type-filter">
                    <option value="" disabled selected>Search by Type</option>
                    <option value="Private Coaching">Private Coaching</option>
                    <option value="Net Booking">Net Booking</option>
                    <!-- Add more options here -->
                </select>
            </div>
            <button class="clear-all" id="clear-filters">Clear All</button>
        </div>

        <!-- Upcoming Tab -->
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
            <div class="table-cell head"></div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
                <div class="table-cell head">Coach</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head"></div>
            </div>
            <?php if (!empty($data['upcomingSessions'])): ?>
                <?php foreach ($data['upcomingSessions'] as $session): ?>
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
                        
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
                        <div class="table-cell coach">
                            <?php if ($session->type == 'Private Coaching'): ?>
                                <?= htmlspecialchars($session->name) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->totalAmount) ?>
                         <!-- <div class="table-cell payment">
                            <div class="payment-status">
                                <?php
                                    if ($session->amountPaid < $session->totalAmount) {
                                        echo 'Partially';
                                    } else {
                                        echo 'Fully';
                                    }
                                ?>
                            </div> -->
                            <button class="payment-details-toggle" data-title="Payment Details">

                                    <!-- <i class="fas fa-info-circle"></i> -->

                                    <i class="fas fa-circle-chevron-down"></i>

                                
                            </button>
                            <div class="payment-details-dropdown">
                                <div class="payment-details-content">
                                    <div class="payment-detail">
                                        <span>Payment Date: </span>
                                        <span><?= isset($session->paymentDate) ? htmlspecialchars($session->paymentDate) : 'N/A' ?></span>
                                    </div>
                                    <div class="payment-detail">
                                        <span>Transaction ID:</span>
                                        <span><?= isset($session->transactionId) ? htmlspecialchars($session->transactionId) : 'N/A' ?></span>
                                    </div>
                                    
                                    
                                </div>
                                
                            </div>
                            
                            <!-- <div class="payment-details-dropdown">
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
                                    <?php if ($session->amountPaid < $session->totalAmount): ?>
                                        <button class="mark-paid-button" data-session-id="<?= $session->privateSessionId ?>">
                                            Mark as Fully Paid
                                        </button>
                                    <?php endif; ?>
                                    
                                </div>
                                
                            </div> -->
                            
                            <!-- <div id="confirmation3" class="popup">
                                    <div id="content">
                                        <p>Are you sure you want to mark this session as fully paid?</p>
                                        <div class="buttons">
                                        <button id="confirmYes3" class="confirm-button yes-button" data-id="">Yes</button>
                                        <button id="confirmNo3" class="confirm-button no-button">No</button>
                                        </div>
                                    </div>
                                    </div> -->
                        </div> 
                        <div class="table-cell ">
                        <div class="button-container">

                            <button class="complete-button" data-title="Mark as Completed" data-session-id="<?= $session->privateSessionId ?>">
                                <i class="fas fa-check"></i>
                            </button>

                            <!-- Popup Modal for Accept/Complete -->
                            <div id="confirmation" class="popup">
                                    <div id="content">
                                        <p>Are you sure you want to mark this session as 'Completed'?</p>
                                        <div class="buttons">
                                        <button id="confirmYes" class="confirm-button yes-button" data-id="">Yes</button>
                                        <button id="confirmNo" class="confirm-button no-button">No</button>
                                        </div>
                                    </div>
                            </div>

                            
                            <button class="cancel-button" data-title="Cancel Session" data-session-id="<?= $session->privateSessionId ?>">
                                <i class="fas fa-times"></i>
                            </button>
                            <!-- Popup Modal for Decline/Cancel -->
                            <div id="confirmation2" class="popup">
                            <div id="content">
                                <p>Are you sure you want to cancel this session?</p>
                                <label for="cancellationReason">Cancellation Reason:</label>
                                <textarea id="cancellationReason" maxlength="75" class="input-box" placeholder="Please provide a reason for cancellation" rows="4"></textarea>
                                <span class="char-note">* Max 75 characters</span>
                                <!-- Refund Rate Selection Section -->
                                <label for="refundRate">Refund Rate:</label>
                                <select id="refundRate" class="input-box">
                                    <option value="full">Full Amount</option>
                                    <option value="40%">40% of Amount</option>
                                    <option value="none">No Refund</option>
                                </select>

                                <div class="buttons">
                                <button id="confirmYes2" class="confirm-button yes-button" data-id="">Yes</button>
                                <button id="confirmNo2" class="confirm-button no-button">No</button>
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
        
        <!-- Completed Tab -->
        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
            <div class="table-cell head"></div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Venue</div>
                <div class="table-cell head">Player</div>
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
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
                        <div class="table-cell coach">
                            <?php if ($session->type == 'Private Coaching'): ?>
                                <?= htmlspecialchars($session->name) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
                        <div class="table-cell payment"><?= htmlspecialchars($session->totalAmount) ?>
                            <button class="payment-details-toggle" data-title="Payment Details">
                                    <i class="fas fa-circle-chevron-down"></i>
                            </button>
                            <div class="payment-details-dropdown">
                                <div class="payment-details-content">
                                    <div class="payment-detail">
                                        <span>Payment Date: </span>
                                        <span><?= isset($session->paymentDate) ? htmlspecialchars($session->paymentDate) : 'N/A' ?></span>
                                    </div>
                                    <div class="payment-detail">
                                        <span>Transaction ID:</span>
                                        <span><?= isset($session->transactionId) ? htmlspecialchars($session->transactionId) : 'N/A' ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                <div class="table-cell head"></div>
                <div class="table-cell head">Player</div>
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
                        <div class="table-cell player"><?= htmlspecialchars($session->firstName . ' ' . $session->lastName) ?></div>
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
                            <?= htmlspecialchars(substr($session->reason, 0, 15) . (strlen($session->reason) > 30 ? '...' : '')) ?>
                        </div>
                        <div class="table-cell refund">
                            <div class="refund-status">
                            <?= htmlspecialchars($session->refundStatus) ?>
                            </div>
                            <button class="refund-details-toggle" data-title="Refund Details">
                                <i class="fas fa-circle-chevron-down"></i>
                            </button>

                            <!-- Refund details dropdown (hidden by default) -->
                            <div class="refund-details-dropdown">
                                <div class="refund-details-content">
                                    <div class="refund-detail">
                                        <span>Amount Paid:</span>
                                        <span>Rs.<?= number_format($session->totalAmount, 2) ?></span>
                                    </div>
                                    <div class="refund-detail">
                                        <span>Payment Date: </span>
                                        <span><?= isset($session->paymentDate) ? htmlspecialchars($session->paymentDate) : 'N/A' ?></span>
                                    </div>
                                    <div class="refund-detail">
                                        <span>Transaction ID:</span>
                                        <span><?= isset($session->transactionId) ? htmlspecialchars($session->transactionId) : 'N/A' ?></span>
                                    </div>
                                    <?php if ($session->refundStatus == "To be Collected" || $session->refundStatus == "Collected"): ?>
                                    <!-- <div class="refund-detail">
                                        <span>Total Amount:</span>
                                        <span>Rs.<?= number_format($session->totalAmount, 2) ?></span>
                                    </div> -->
                                    <div class="refund-detail">
                                        <span>Refund Amount:</span>
                                        <span>Rs.<?= number_format($session->refundAmount , 2) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($session->refundStatus == "To be Collected"): ?>
                                            <button class="mark-collected-button" data-session-id="<?= $session->privateSessionId ?>">
                                                Mark as Collected
                                            </button>
                                        <?php elseif($session->refundStatus == "Collected"): ?>
                                            <div class="refund-detail">
                                                <span>Refund Collected At:</span>
                                                <span><?= htmlspecialchars($session->refundCollectedAt) ?></span>
                                            </div>
                                        <?php endif; ?>
                                </div>
                            </div>
                            <!-- Popup Modal for Payment -->
                            <div id="confirmation4" class="popup">
                                    <div id="content">
                                        <p>Are you sure you want to mark this refund as collected?</p>
                                        <div class="buttons">
                                        <button id="confirmYes4" class="confirm-button yes-button" data-id="">Yes</button>
                                        <button id="confirmNo4" class="confirm-button no-button">No</button>
                                        </div>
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

    
    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
    <script src="/GPA-FrontEnd/public/js/manager/sessions/manager-sessions.js?v=<?php echo time(); ?>"></script>
</body>

</html>
