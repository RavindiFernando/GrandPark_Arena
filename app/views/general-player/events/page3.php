<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled Sessions</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page3/style.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page3/page3.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page3/popup2.css?v=<?php echo time();?>">
</head>
<body>
    <style>
            
    .no-bookings-message {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 20vh; /* Set to the height of the parent container */
    text-align: center; /* Center text inside the element */
    font-size: 1rem; /* Adjust font size for better visibility */
    color:black;
   
}
.head01{
    margin-left: -4%;;
}
.head03{
    margin-left: -4%;;
}

.head05{
    margin-right: -3%;;
}
.head09{
    margin-right: -5%;
}

.head10{
    margin-right: -3%;
}

.head06{
    margin-right: -6%;
}
.head08{
    margin-right: -6%;
}

.alert-success {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    z-index: 1000;
    animation: slideIn 0.5s ease-out;
}

.price{
    color:white;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}



/* Style the date label to be white */
.category-filter label {
        color: white;
    }
    
    /* Style the date input field to have white text */
    #category {
        color: white;
        background-color: transparent;
        border: 1px solid #555;
    }
    
    /* Style the date input placeholder to be white */
    #category::placeholder {
        color: white;
        opacity: 0.7;
    }
    
    /* Make the calendar icon white */
    #category::-webkit-calendar-picker-indicator {
        filter: invert(1); /* This inverts the color, making it white */
    }
    
    /* For Firefox */
    #category::-moz-calendar-picker-indicator {
        filter: invert(1);
    }
    
    /* For other browsers */
    #category::-ms-calendar-picker-indicator {
        filter: invert(1);
    }
    
    /* Ensure the date input maintains white text when filled */
    #category:-webkit-autofill,
    #category:-webkit-autofill:hover, 
    #category:-webkit-autofill:focus,
    #category:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px black inset !important;
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }



        /* Change table headers text color to white */

    
    /* Ensure the table header row has proper contrast */

    
    /* Make sure the header text is bold and visible */
    .table-row1 .table-cell {
        font-weight: bold;
    }
    
    /* Ensure consistent styling across all three tables */
    #upcoming-section .table-row1 .table-cell,
    #completed-section .table-row1 .table-cell,
    #completed-section2 .table-row1 .table-cell,
    #cancelled-section .table-row1 .table-cell{
        color: #c1c0c0 !important;
    }

    

    #completed-section2 .table-row2 {
        padding: 5px 30px; 
    }
    
    #cancelled-section .table-row2 {
        padding: 10px 30px;
    }
 
    #completed-section2 .table-row6 .head4,#completed-section2 .table-row6 .head5,#completed-section2 .table-row6 .head7,#completed-section2 .table-row6 .head8,#completed-section2 .table-row6 .head {
        color: #c1c0c0 !important;

    }


        /* Style all table rows with dark background and white text */
         .table-row2 {
        background-color: #222222 !important; /* Dark background */
        color: #c1c0c0 !important;
    }
    
    /* Ensure all table cells have white text */
    .table-cell {
        color: white !important;
    }
    
    /* Make sure data cells are visible with proper contrast */
    .table-row2 .table-cell {
        color: white !important;
    }
    
    /* Apply consistent styling across all three tables */
 
    
    /* Ensure status and payment cells remain readable */
    .table-cell.status, 
    .table-cell.payment,
    .table-cell.pay {
        color: white !important;
        font-weight: normal;
    }
    

    
    /* Style the "No bookings found" message to be visible on dark background */
    .no-bookings-message {
        color: white !important;
    }



    /*add this*/

    /* Update the table row styles to have equal left and right padding */
.table-row1, .table-row2, .table-row3, .table-row4 {
    display: flex;
    justify-content: space-between;
    background-color: #222222;
    padding: 10px 30px; /* Equal left and right padding */
    border-radius: 5px;
    margin-bottom: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    align-items: center;
    
}
.button-container br {
    display: none;
}

/* Make data rows slightly different in color but same padding */
.table-row2, .table-row3, .table-row4 {
    background-color: #333333;
    
}

/* Reset all the individual margin adjustments that cause uneven spacing */
.head01, .head03, .head04, .head05, .head06, .head07, .head08, .head09, .head10 {
    margin-left: 0;
    margin-right: 0;
}

/* Ensure consistent cell padding and alignment */
.table-cell {
    flex: 1;
    text-align: center;
    font-size: 16px;
    color: white !important;
    padding: 10px;
}

/* Adjust the tournament table container to have consistent padding */
#upcoming-section, #completed-section, #completed-section2 {
    table-layout: fixed;
    width: 100%;
    padding-left: 0; /* Remove the 1% padding-left from #upcoming-section */
}



    /* Force the background color for all table elements */
    #popupOverlay table,
    #popupOverlay table tr,
    #popupOverlay table th,
    #popupOverlay table td,
    #popupOverlay .location,
    #popupOverlay .timing,
    #popupOverlay .staying,
    .covered {
        background-color: #2c2c2c !important;
        color: white !important;
    }
    
    /* Override any browser default styling */
    #popupOverlay table {
        background-color: #2c2c2c !important;
    }
    
    /* Ensure no borders or other styling affects the background */
    #popupOverlay table td,
    #popupOverlay table th {
        border-color: #444 !important;
        background-clip: padding-box !important;
    }

    /* Cancellation reason styling */
.cancellation-reason {
  margin: 15px 0;
  width: 100%;
}

.reasonLabel {
  display: block;
  margin-bottom: 8px;
  color: white;
  font-size: 14px;
}

.cancelReasonInput {
  width: 100%;
  padding: 10px;
  border-radius: 5px;
  border: 1px solid #444;
  background-color: #333;
  color: white;
  font-size: 14px;
  resize: vertical;
}

.cancelReasonInput:focus {
  outline: none;
  border-color: #666;
  box-shadow: 0 0 5px rgba(255,255,255,0.2);
}


/* Add this to your existing <style> section */

/* Remove scrollbars from popup container */
.popup-container {
    overflow: hidden !important; /* Prevents both horizontal and vertical scrollbars */
    max-height: none !important; /* Removes any max-height constraint that might cause vertical scrollbar */
    width: auto !important; /* Ensures container fits content without horizontal scrollbar */
}

/* Adjust the height of the popup content to fit without scrolling */
.event-details, .booking-details {
    margin-bottom: 15px; /* Add some spacing between sections */
}

/* Reduce the spacing between elements to make everything fit better */
.event-row {
    margin-bottom: 10px !important; /* Reduce the space between rows */
}

/* Remove the extra <br> tags that are causing additional spacing */
.event-row + br + br + br + br {
    display: none;
}

/* Make the table more compact */
.booking-details table {
    margin-bottom: 15px;
}

/* Adjust the cancellation reason textarea to be more compact */
.cancelReasonInput {
    max-height: 60px; /* Limit the height of the textarea */
}

.clear-all {
    cursor: pointer;
    
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    font-size: 14px;
    transition: background-color 0.3s, transform 0.1s;
}

.clear-all:hover {
    background-color: #555;
}

.clear-all:active, .clear-all.active {
    transform: scale(0.95);
    background-color: #666;
}

#refundPopup .large-refund-text {
    font-size: 16px;
    font-weight: bold;
    color: #ccc;
}
/* Add this to your existing <style> section */
#policyMessage {
    margin: 15px 0;
    padding: 12px;
    background-color: rgba(255, 204, 0, 0.1);
    border-left: 3px solid #ffcc00;
    color: #ffcc00;
    font-size: 14px;
    line-height: 1.5;
    border-radius: 4px;
}

#closePopup {
    background-color: rgb(169, 0, 0);;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    margin-top: 10px;
    transition: background-color 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}




    </style>

<script>
function filterByDate() {
    const selectedDate = document.getElementById('category').value;
    console.log("Selected Date:", selectedDate);

    // Get all tournament tables
    const sections = document.querySelectorAll('.tournament-table');
    
    sections.forEach(section => {
        if (section.style.display !== 'none') {
            // First remove any existing "no bookings" message
            const existingMessage = section.querySelector('.no-bookings-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            // Get both table-row2 and table-row7 rows
            const rows = section.querySelectorAll('.table-row2, .table-row7');
            
            let hasVisibleRows = false;
            
            rows.forEach(row => {
                const rowDateText = row.querySelector('.date').textContent.trim();
                const [year, month, day] = rowDateText.split('-');
                const formattedRowDate = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
                
                if (selectedDate === formattedRowDate) {
                    row.style.display = 'flex';
                    hasVisibleRows = true;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Only add "no bookings" message if there are no visible rows
            if (!hasVisibleRows) {
                const message = document.createElement('p');
                message.className = 'no-bookings-message';
                message.textContent = 'No bookings found.';
                section.appendChild(message);
            }
        }
    });
}




</script>


<?php include APPROOT. '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'genaral-player'); 
    </script>
     -->

     <!-- i add this  -->
<?php if(isset($_SESSION['success_message'])): ?>
    <div class="alert-success">
        <?php 
        echo $_SESSION['success_message'];
        unset($_SESSION['success_message']);
        ?>
    </div>

    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert-success');
            if(alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>
<?php endif; ?>

    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Requests</button>
            <button class="tab-button" id="completed-button">Upcoming</button>
            <button class="tab-button" id="complet-button">Completed</button>
            <button class="tab-button" id="cancelled-button">Cancelled</button>
        </div>
        <div class="header">
            <div class="category-filter">
            <label for="category"></label>
<input type="date" id="category" name="category" onchange="filterByDate()">

                <button class="clear-all">Clear All</button>
            </div>
        </div>
        
 <!-- Pending Section -->
 <div class="tournament-table" id="upcoming-section">
            <div class="table-row1">
               
                <div class="table-cell head4">Date</div>
                <div class="table-cell head5">Time</div>
                <div class="table-cell head8">Contact no</div>
                <div class="table-cell head7">Type</div>
                
                <div class="table-cell head9">Status</div>
                <div class="table-cell head10">Reason</div>
                <div class="table-cell head1">Payment</div>
                <div class="table-cell head"></div>
            </div>

            <?php 
            $hasPendingBookings = false;
            if (!empty($data['bookings'])): 
                foreach ($data['bookings'] as $booking):
                    if (strtotime($booking->date) >= strtotime('today') && $booking->pay_status !== 'paid' && $booking->status !== 'confirmed'):
                        $hasPendingBookings = true;
            ?>
                        <div class="table-row2">
                            
                            <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                            <div class="table-cell head1 time"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></div>
                            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->contact); ?></div>
                            <div class="table-cell head1 venue" style="display: none;"><?php echo htmlspecialchars($booking->email); ?></div>
                            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
                            <div class="table-cell head2 venue" style="display: none;"><?php echo htmlspecialchars($booking->contact); ?></div>
                            <div class="table-cell head2 status"><?php echo ucfirst(htmlspecialchars($booking->status)); ?></div>
                            <div class="table-cell head2 payment">
                        <?php 
                        // Display reason only if status is not pending
                        if (strtolower($booking->status) !== 'pending'): 
                            echo htmlspecialchars($booking->cancel_reason ?? 'Not provided');
                        endif;

                        if (strtolower($booking->status) === 'pending' ): 
                            echo htmlspecialchars($booking->cancel_reason ?? '-');
                        endif;
                        ?>
                        
                    </div>
                            <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                            <div class="button-container">
                                <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                                <?php if ($booking->status !== 'declined'): ?>
                            <button class="cancel-button" id="openPopup" onclick="showPopup1(event, '<?php echo $booking->eventId; ?>')" data-event-id="<?php echo $booking->eventId; ?>">Cancel</button>
                        <?php else: ?>
                            <button class="cancel-button" id="openPopup" style="visibility: hidden;"></button>
                        <?php endif; ?>
                    </div>
                </div>
    <?php 
            endif;
        endforeach;
    endif;
            
            if (!$hasPendingBookings): ?>
                <p class="no-bookings-message">No bookings found.</p>
            <?php endif; ?>
        </div>
    

       <!--</div>-->
        

<!-- Upcoming Section -->
<div class="tournament-table" id="completed-section" style="display:none;">
            <div class="table-row1">
                
                <div class="table-cell head4">Date</div>
                <div class="table-cell head5">Time</div>
                <!--<div class="table-cell head">Email</div>-->
                <div class="table-cell head7">Type</div>
                <!--<div class="table-cell head8">Contact no</div>-->
                <div class="table-cell head9">Contact No</div>
                <div class="table-cell head10">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head"></div>
            </div>

            <?php 
            $hasUpcomingBookings = false;
            if (!empty($data['bookings'])): 
                foreach ($data['bookings'] as $booking):
                    if ((strtotime($booking->date) > strtotime('today') || (strtotime($booking->date)=== strtotime('today')&& strtotime('now')<strtotime($booking->time_from)))&& ($booking->pay_status == 'paid' || $booking->status == 'confirmed')&&($booking->status !== 'cancel')):
                        $hasUpcomingBookings = true;
            ?>
                        <div class="table-row2">
                            
                            <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                            <div class="table-cell head1 time"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></div>
                            <div class="table-cell head1 email" style="display: none;"><?php echo htmlspecialchars($booking->email); ?></div>
                            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
                            <div class="table-cell head2 venue" style="display: none;"><?php echo htmlspecialchars($booking->contact); ?></div>
                            <div class="table-cell head2 status"><?php echo ucfirst(htmlspecialchars($booking->contact)); ?></div>
                            <div class="table-cell head2 payment"><?php echo ucfirst(htmlspecialchars($booking->pay_status)); ?></div>
                            <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                            <div class="button-container">
                            <?php if (strtolower($booking->pay_status) === 'pending'): ?>
                            <button class="button-primary1" id='<?php echo $booking->eventId; ?>' onclick="showPopup(event)">Payment</button>
                        <?php else: ?>
                            <button class="button-primary1" id='<?php echo $booking->eventId; ?>' onclick="showPopup(event)" style="visibility: hidden;">Payment</button>
                        <?php endif; ?>
<!-- First, modify the showPopup1 function to pass status and pay_status -->
<?php if ($booking->status !== 'cancel'): ?>
    <button class="cancel-button" id="openPopup" onclick="showPopup1(event, '<?php echo $booking->eventId; ?>', '<?php echo $booking->status; ?>', '<?php echo $booking->pay_status; ?>')" data-event-id="<?php echo $booking->eventId; ?>">Cancel</button>
<?php else: ?>
    
    <?php
    // Extract only the numeric part of the payment value
    $paymentNumeric = preg_replace('/[^0-9.]/', '', $booking->payment);
    $bookingDate = $booking->date;
    ?>

    
        <!-- Display button that shows refund popup -->
        <button class="button-alt1" onclick="showRefundPopup(event, <?php echo $paymentNumeric; ?>, '<?php echo $bookingDate; ?>', '<?php echo $booking->cancel_date; ?>')">
    Collect
</button>
<?php endif; ?>


                            </div>
                        </div>
            <?php 
                    endif;
                endforeach;
            endif;
            
            if (!$hasUpcomingBookings): ?>
                <p class="no-bookings-message">No bookings found.</p>
            <?php endif; ?>
        </div>

             <!-- Completed Section -->
<div class="tournament-table" id="completed-section2" style="display:none;">
    <div class="table-row6">
        <!--<div class="table-cell head3">Name</div>-->
        <div class="table-cell head4">Date</div>
        <div class="table-cell head5">Type</div>
       <!-- <div class="table-cell head">Email</div>-->
        <div class="table-cell head7">Time</div>
        <div class="table-cell head8">Contact no</div>
   
        <div class="table-cell head">Payment</div>
    </div>

    <?php
    $hasCompletedBookings = false;
    
    // Create a copy of the bookings array for completed bookings
    $completedBookings = [];
    if (!empty($data['bookings'])):
        foreach ($data['bookings'] as $booking):
            if ((strtotime($booking->date) < strtotime('today')|| (strtotime($booking->date)=== strtotime('today')&& strtotime('now')>strtotime($booking->time_from))) && $booking->status == 'confirmed' && $booking->pay_status == 'paid'):
                $completedBookings[] = $booking;
            endif;
        endforeach;
    endif;
    
    // Sort completed bookings by date in descending order
    usort($completedBookings, function($a, $b) {
        return strtotime($b->date) - strtotime($a->date);
    });
    
    if (!empty($completedBookings)):
        $hasCompletedBookings = true;
        foreach ($completedBookings as $booking):
    ?>
                <div class="table-row2">
                    
                    <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                    <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>

                    <div class="table-cell head1 time"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></div>
                    <div class="table-cell head2 venue"><?php echo htmlspecialchars($booking->contact); ?></div>
                    <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                </div>
    <?php
        endforeach;
    endif;
    
    if (!$hasCompletedBookings): ?>
        <p class="no-bookings-message">No bookings found.</p>
    <?php endif; ?>
</div>
       <!-- Cancelled Bookings Section -->
<div class="tournament-table" id="cancelled-section" style="display:none;">
    <div class="table-row1">
        <div class="table-cell head4">Date</div>
        <div class="table-cell head5">Time</div>
        <div class="table-cell head7">Type</div>
        <div class="table-cell head9">Contact No</div>
        <div class="table-cell head10">Reason</div>
        <div class="table-cell head">Payment</div>
        <div class="table-cell head"></div>
    </div>

    <?php 
    $hasCancelledBookings = false;
    
    // Create a copy of the bookings array for cancelled bookings
    $cancelledBookings = [];
    if (!empty($data['bookings'])): 
        foreach ($data['bookings'] as $booking):
            if ($booking->status == 'cancel'):
                $cancelledBookings[] = $booking;
            endif;
        endforeach;
    endif;
    
    // Sort cancelled bookings by date in descending order
    usort($cancelledBookings, function($a, $b) {
        return strtotime($b->date) - strtotime($a->date);
    });
    
    if (!empty($cancelledBookings)):
        $hasCancelledBookings = true;
        foreach ($cancelledBookings as $booking):
    ?>
                <div class="table-row7">
                    <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                    <div class="table-cell head1 time"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></div>
                    <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
                    <div class="table-cell head2 status"><?php echo ucfirst(htmlspecialchars($booking->contact)); ?></div>
                    <div class="table-cell head2 reason">
    <?php 
    if ($booking->cancel_reason === NULL || empty($booking->cancel_reason)):
        echo '-';
    else:
        echo htmlspecialchars($booking->cancel_reason);
    endif;
    ?>
</div>

                    <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                    <div class="table-cell head2 payment"><?php if ($booking->status !== 'cancel'): ?>
    <button class="cancel-button" id="openPopup" onclick="showPopup1(event, '<?php echo $booking->eventId; ?>', '<?php echo $booking->status; ?>', '<?php echo $booking->pay_status; ?>')" data-event-id="<?php echo $booking->eventId; ?>">Cancel</button>
<?php else: ?>
    
    <?php
    // Extract only the numeric part of the payment value
    $paymentNumeric = preg_replace('/[^0-9.]/', '', $booking->payment);
    $bookingDate = $booking->date;
    ?>

    
        <!-- Display button that shows refund popup -->
        <button class="button-alt1" onclick="showRefundPopup(event, <?php echo $paymentNumeric; ?>, '<?php echo $bookingDate; ?>', '<?php echo $booking->cancel_date; ?>')">
    To be collected
</button>
<?php endif; ?></div>
                    
                </div>
    <?php 
        endforeach;
    endif;
    
    if (!$hasCancelledBookings): ?>
        <p class="no-bookings-message">No cancelled bookings found.</p>
    <?php endif; ?>
</div>

    </div>

    
    

    <!-- Popup message -->
    <div id="popup" class="popup-overlay">
        <div class="popup-message">
            <div class="container">
                <div class="request-sent">
                    <div class="success-message">
                        <span class="icon">&#10004;</span>
                        <span class="text">payment</span>
                    </div>
                    <p class="info-text">You can pay and book your event </p>
                </div>
        
                <div class="event-details">
                   
                    <div class="detail-item">
                        
                        <span class="icon"><img src="/GPA-FrontEnd/public/images/calendar.png"></span>
                        <span class="month-year"></span>
                    </div>
                    
                    <div class="detail-item">
                    
                        <span class="icon"><img src="/GPA-FrontEnd/public/images/contact.png"></span>
                        <span class="location"></span>
                    </div>
                    
                    <div class="detail-item">
                    <span class="icon"><img src="/GPA-FrontEnd/public/images/price.png"></span>
                        <span class="price"></span>
                    </div>

                </div>
        
                
                <div class="button-container1">
                    <!--<div class="button-data paying " data-text="Payment process" data-variant="primary" id="paying"></div>-->
                    <button class="paying " >Pay Here</button>
                    <button class="close-btn" onclick="closePopup(event)">Close</button>

                </div>
            </div>
        </div>
    </div>

    <!--second popup message-->

    <div class="popup-overlay" id="popupOverlay">
  <div class="popup-container" >
    <div class="event-details">
      <div class="event-row">
        <span class="label">Event:</span>
        
        <span class="typing"></span>

      </div><p></p>
      <br><br><br><br>
      <div class="event-row">
        <span class="label">Booking Date:</span>
        <span class="dating"></span>
      </div>
      <br><br><br><br>
      <div class="event-row">
        <span class="label">Price:</span>
        <span class="price"></span>
      </div>
    </div>

    <div class="booking-details">
      <h3>BOOKING DETAILS</h3>
      <table>
        <thead>
          <tr>
            <th>Contact No</th>
            
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="location"></td>
            <td class="timing"></td>
            <td class="staying"></td>
          </tr>
        </tbody>
      </table>
    
</div>
  <!-- Add cancellation reason input field here -->
  <div class="cancellation-reason">
  <strong style='color:red;'>Cancellation Policy:</strong>
  <p id="policyMessage">If you cancel more than 3 days before the event, you will receive a full refund. Otherwise, you will receive 60% of the booking amount.</p>
    <label for="cancelReason" class="reasonLabel">Please let us know why you're cancelling:</label>
    <textarea id="cancelReason" class="cancelReasonInput" rows="3" placeholder="Enter your reason for cancellation"></textarea>
  </div>

    <p>Are you sure you want to decline <span id="event-id"></span>?</p>
    
    <div class="button-container" id="clicking2">
                <div class="button-data" data-text="Cancel Request" data-variant="secondary" > </div>
            </div>
           <!-- <button id="clicking2" type="submit"> </button>-->
   <!-- 

    <button class="close-btn1" id="closePopup">Close</button>
  </div>-->
  <div class="button-container" id="closePopup1">
  <button class="button-container" id="closePopup">Close</button>
            </div>   
            
</div>

 <!--background color of popup-overlay  is affect to the black color of the backgrounf of popup message-->


    </div>
    
    <script>

document.addEventListener('DOMContentLoaded', function() {
    // Add event listener for the clear all button
    const clearAllButton = document.querySelector('.clear-all');
    
    if (clearAllButton) {
        clearAllButton.addEventListener('click', function() {
            console.log("Clear All button clicked");
            
            // Reset the date input
            const dateInput = document.getElementById('category');
            dateInput.value = '';
            
            // Get all tournament tables
            const sections = document.querySelectorAll('.tournament-table');
            
            sections.forEach(section => {
                if (section.style.display !== 'none') {
                    // Remove any existing "no bookings" message
                    const existingMessage = section.querySelector('.no-bookings-message');
                    if (existingMessage) {
                        existingMessage.remove();
                    }
                    
                    // Show all rows again - include table-row7 for cancelled bookings
                    const rows = section.querySelectorAll('.table-row2, .table-row7');
                    rows.forEach(row => {
                        row.style.display = 'flex';
                    });
                }
            });
        });
    } else {
        console.error("Clear All button not found in the DOM");
    }
});

</script>


<!-- Add this new popup HTML at the bottom of the page, before the closing </body> tag -->
<div id="refundPopup" class="popup-overlay" style="display: none;">
    <div class="popup-message">
        <div class="container">
            <div class="request-sent">
                <div class="success-message">
                    <span class="icon">&#8505;</span>
                    <span class="text">Refund Information</span>
                </div>
                <p class="info-text">Your refund details are below:</p>
            </div>
        
            <div class="event-details">
                <div class="detail-item">
                    <span class="icon"><img src="/GPA-FrontEnd/public/images/price.png"></span>
                    <span class="refund-amount"></span>
                </div>
            </div>
        
            <div class="button-container1">
                <button class="close-btn" onclick="closeRefundPopup()">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add this JavaScript to handle the refund popup -->
<script>
function showRefundPopup(event, payment, bookingDate, cancelDate) {
    event.preventDefault();
    
    // Parse the payment as a number
    payment = parseFloat(payment);
    
    // Check if payment is valid
    if (isNaN(payment)) {
        console.error("Invalid payment value:", payment);
        document.querySelector('#refundPopup .refund-amount').textContent = 
            "Error: Invalid payment amount";
        document.getElementById('refundPopup').style.display = 'flex';
        return;
    }
    
    // Get booking date and cancel date
    const bookingDateObj = new Date(bookingDate);
    const cancelDateObj = cancelDate ? new Date(cancelDate) : new Date(); // Use current date as fallback
    
    // Calculate days difference between booking date and cancellation date
    const timeDiff = bookingDateObj.getTime() - cancelDateObj.getTime();
    const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
    
    let refundText;
    
    // If cancellation date is less than 3 days from booking date, show 60% refund
    if (daysDiff <= 3 && daysDiff > 0) {
        const refundAmount = Math.floor(payment * 0.6);
        refundText = `Come to collect Refund amount: ${refundAmount}`;
    } else {
        // Otherwise show full amount
        refundText = `Come to collect Refund amount: ${payment}`;
    }

    const refundElement = document.querySelector('#refundPopup .refund-amount');
refundElement.textContent = refundText;
refundElement.classList.add('large-refund-text');
    
    // Update the refund amount in the popup
    document.querySelector('#refundPopup .refund-amount').textContent = refundText;
    
    // Show the popup
    document.getElementById('refundPopup').style.display = 'flex';
}

// Function to close the refund popup
function closeRefundPopup() {
    document.getElementById('refundPopup').style.display = 'none';
}
</script>

    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time();?>"></script>
    <script src="/GPA-FrontEnd/public/js/general-player/events/page3/page3.js?v=<?php echo time();?>"></script>
    <!--<script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>-->
</body>

</html>
