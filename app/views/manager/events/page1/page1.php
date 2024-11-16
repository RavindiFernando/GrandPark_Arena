<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/events/page1/page1.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/views/components/buttons/buttons.css">

    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css"/>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'manager'); 
    </script>
    


    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>
    <div class="tabs">
        <button class="tab active" id="request-tab" onclick="showContent('request')">Request Booking</button>
        <button class="tab" id="previous-tab" onclick="showContent('previous')">Accept Request Bookings</button>
        <button class="tab" id="decline-tab" onclick="showContent('decline')">Confirm Booking</button>
        
    </div>
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                    
                        <span class="wspan01">event ID</span>
                        
                        <span class="wspan01">name</span>
                        <span class="wspan01">Event Type</span>
                        <span class="wspan1">Date</span>
                        <span class="wspan2">Time</span>
                        <span class="span3">Action</span>
                        <span class="wspan3">Amount</span>
                    </div>
                    
                    <div class="table-row">
                    
                        <span class='k1'>1</span>
                        
                        
                        <span class='k3'>kavindu samarasinghe</span>
                        <span class='k4'>Playing Games</span>
                        <span class='k5'>26/07 (Mon)</span>
                        <span class='k6'>3:00pm - 4:00pm</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            
                            <div class="button-container decline-button" data-eventId="<?php echo htmlspecialchars($booking->eventId); ?>">Decline</div>
                        </div>

                        <div class="input-group">
                            <input type="number" class="amount-input" id="input1" required>
                            <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                        </div>
                        
                        <div class="output1"></div>
                        <!--<button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>-->
                    </div>

                    <div class="table-row">
                    
                        <span class='k1'>2</span>
                        
                        
                        <span class='k3'>kavindu navod</span>
                        <span class='k4'>Playing Games</span>
                        <span class='k5'>26/07 (Mon)</span>
                        <span class='k6'>3:00pm - 4:00pm</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            
                            <div class="button-container decline-button" data-eventId="<?php echo htmlspecialchars($booking->eventId); ?>">Decline</div>
                        </div>

                        <div class="input-group">
                            <input type="number" class="amount-input" id="input1" required>
                            <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                        </div>
                        <div class="output1"></div>
                       <!-- <button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>-->
                    </div>
                    <?php if (!empty($data['event'])): ?>    
    <?php foreach ($data['event'] as $booking): ?>
        <?php if ($booking->status === 'Pending'): ?>
            <div class="table-row">
                <span class="k1"><?php echo htmlspecialchars($booking->eventId); ?></span>
               
                <span class="k3"><?php echo htmlspecialchars($booking->name); ?></span>
                <span class="k4"><?php echo htmlspecialchars($booking->event_type); ?></span>
                <span class="k5"><?php echo htmlspecialchars($booking->date); ?></span>
                <span class="k6"><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></span>

                <div class="action-buttons">
                    <div class="button-container accept-button">Accept</div>
                    
                    <div class="button-container decline-button" data-eventId="<?php echo htmlspecialchars($booking->eventId); ?>">Decline</div>
                </div>

                <div class="input-group">
                    <input type="number" class="amount-input" id="input1" required>
                    <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                </div>
                <div class="output1"></div>
                <!--<button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>-->
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

<?php else: ?>
    <p>No pending bookings found.</p>
<?php endif; ?>

                
                    </div>
                </div>
            </form>
        </div>
        <div id="previous-content" class="tab-content">
            <!-- Previous Bookings content -->
            <div class="booking-table">
                <div class="table-header1">
                    <span class="span01">EventId</span>
                    <span class="span01">Name</span>
                    <span class="span01">Contact No</span>
                    <span class="span01">Email</span>
                    <span class="span02">Event Type</span>
                    <span class="span1">Date</span>
                    <span class="span2">Time</span>
                    <span class="span3">Amount Paid</span>
                </div>
                <div class="table-row1">
                    <span class='k11'>1</span>
                    <span class='k11'>kavindu navod samarasinghe</span>
                    <span class='k22'>0772972731</span>
                    <span class='k33'>knavod898@gmail.com</span>
                    <span class='k44'>Playing Games</span>
                    <span class='k55'>26/14 (Mon)</span>
                    <span class='k66'>3:00pm - 4:00pm</span>
                    <span class='k77'>25000</span>
                </div>

                <?php if (!empty($data['bookings'])): ?>    
    <?php foreach ($data['bookings'] as $booking): ?>
        <?php if ($booking->status === 'pending'): ?>
                <div class="table-row1">
                    <span class='k11'><?php echo htmlspecialchars($booking->eventId); ?></span>
                    <span class='k11'><?php echo htmlspecialchars($booking->name); ?></span>
                    <span class='k22'><?php echo htmlspecialchars($booking->contact); ?></span>
                    <span class='k33'><?php echo htmlspecialchars($booking->email); ?></span>
                    <span class='k44'><?php echo htmlspecialchars($booking->event_type); ?></span>
                    <span class='k55'><?php echo htmlspecialchars($booking->date); ?></span>
                    <span class='k66'><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></span>
                    <span class='k77'><?php echo htmlspecialchars($booking->payment); ?></</span>
                </div>
                <?php endif; ?>
    <?php endforeach; ?>

<?php else: ?>
    <p>No Confirmed bookings found.</p>
<?php endif; ?>
            </div>
        </div>

        <!-- Decline Booking Tab Content -->
    <div id="decline-content" class="tab-content">
        <div class="booking-table">
            <div class="table-header1">
            <span class="vspan1">Event ID</span>
                <span class="vspan1">Name</span>
                <span class="vspan2">Contact No</span>
                <span class="vspan3">Email</span>
                <span class="vspan4">Event Type</span>
                <span class="vspan5">Date</span>
                <span class="vspan6">Time</span>
                <span class="span3">Amount Paid</span>
            </div>

            <div class="table-row1">
            <span>1</span>
                <span>James Brown</span>
                <span>0779876543</span>
                <span>jamesbrown@example.com</span>
                <span>Meeting</span>
                <span>28/07 (Wed)</span>
                <span>10:00am - 11:00am</span>
                <span class='k77'>25000</span>
            </div>

            

            <div class="table-row1">
            <span>1</span>
                <span>James Brown</span>
                <span>0779876543</span>
                <span>jamesbrown@example.com</span>
                <span>Meeting</span>
                <span>28/07 (Wed)</span>
                <span>10:00am - 11:00am</span>
                <span class='k77'>25000</span>
            </div>

            
            <?php if (!empty($data['event'])): ?>    
    <?php foreach ($data['event'] as $booking): ?>
        <?php if ($booking->payment !== 'Pending'): ?>
            <div class="table-row1">
                <span><?php echo htmlspecialchars($booking->eventId); ?></span>
                <span><?php echo htmlspecialchars($booking->name); ?></span>
                <span><?php echo htmlspecialchars($booking->contact); ?></span>
                <span><?php echo htmlspecialchars($booking->email); ?></span>
                <span><?php echo htmlspecialchars($booking->event_type); ?></span>
                <span><?php echo htmlspecialchars($booking->date); ?></span>
                <span><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></span>
                <span class='k77'><?php echo htmlspecialchars($booking->Payment); ?></span>
            </div>
            <?php endif; ?>
    <?php endforeach; ?>

<?php else: ?>
    <p>No Confimed bookings found.</p>
<?php endif; ?>


        </div>
    </div>


    <!-- Popup Modal -->
    <div id="confirmationModal" class="modal">
        <div id="modal-content">
            <p>Are you sure you want to accept?</p>
            <div class="modal-buttons">
                
                <button id="confirmYes" class="confirm-button yes-button">Yes</button>

                <button id="confirmNo" class="confirm-button no-button">No</button>
                
            </div>
        </div>
    </div>

    <!-- Popup Modal2 -->
    <div id="confirmationModal2" class="modal2">
        <div id="modal-content2">
            <p>Are you sure you want to decline?</p>
            <div class="modal-buttons2">
                <button id="confirmYes2" class="confirm-button yes-button2">Yes</button>
                <button id="confirmNo2" class="confirm-button no-button2">No</button>
            </div>
        </div>
    </div>

    <script src="/GPA-FrontEnd/public/js/manager/events/page1/page1.js"></script>
   
</body>
</html>