<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/events/page1/page1.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/views/components/buttons/buttons.css?v=<?php echo time();?>">

    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time();?>"/>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time();?>">
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>

   <style>
        .table-header {
    display: flex;
    justify-content: space-between;
    padding: 5px;
   
    background-color: #2d2d2d;
    color: #c1c0c0;
    height: 8vh;
    border-radius: 10px;
    align-items: center;
    margin-bottom: 10px;
   
}

.table-header1 {
    
    color: #c1c0c0;
    
   
}
.table-header span {
    flex: 1;
    text-align: center;
    padding: 0 10px;
    
}
.table-row2 span {
    flex: 1;
    text-align: center;
    padding: 0 10px;
    /* Remove the padding-right that was causing misalignment */
}

/* Ensure consistent widths */
/* Adjust only the header to match the row2 alignment */
.table-header span {
    flex: 1;
    text-align: center;
    padding: 0 10px;
    width: auto;
    box-sizing: border-box;
    margin-left: 0;
    margin-right: 0;
}

/* Remove any individual margin adjustments for header spans */
.wspan01, .wspan02, .span01, .span3, .wspan1, .wspan2 {
    margin-left: 0;
    margin-right: 0;
    flex: 1;
    text-align: center;
}


    /* Modal (popup) container */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 100; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    background-color: rgba(0, 0, 0, 0.5); /* Black background with transparency */
    justify-content: center; /* Center content horizontally */
    align-items: center; /* Center content vertically */
}

/* Modal content box */
#modal-content {
    background-color: #2e2e2e;
    padding: 20px;
    border: 1px solid #888;
    width: 90%; /* Adjust size to fit the page width */
    max-width: 500px; /* Optional: set a maximum width */
    text-align: center;
    border-radius: 10px;
}

.modal-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 15px; /* Add some space above buttons */
}

.confirm-button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    flex: 1; /* Make buttons flexible to take up equal space */
    margin: 0 5px; /* Space between buttons */
}

.yes-button {
    background-color: #606060;
    color: #ffffff;
    padding: 8px 10px;
    margin-top: 20px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 1px 1px 1px #000000;
    transition: background-color 0.3s, box-shadow 0.3s;
}

.yes-button:hover {
    background-color: #515151;
    box-shadow: 0 4px 6px rgb(134, 134, 134);
}

.yes-button:active {
    background-color: #707070;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.no-button {
    background-color: #ffffff;
    color: #b01a1a;
    padding: 8px 10px;
    margin-top: 20px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 1px 1px 1px #000000;
    transition: background-color 0.3s, box-shadow 0.3s;
}

.no-button:hover {
    background-color: #f8f9fa;
    box-shadow: 0 2px 2px rgb(255, 255, 255);
}

.no-button:active {
    background-color: #e9ecef;
    box-shadow: 0 2px 2px rgb(255, 255, 255);
}
.input-group1 {
    display: flex;
    margin-left: 2.4px;
    height: 8vh;
    padding-left: 0.2px;
    justify-content: center;
    align-items: center;
    gap:1px;
    width: auto;
    margin-bottom: 15px;
    

}
.input-group1 br {
    display: none;
}
.booking-table {
    max-width: 1205px;
    margin: -10px auto;
    background-color:black;
    padding: 20px;
    border-radius: 10px;
    color: black;
    min-height: 50vh; /* Changed from fixed height to min-height */
    height: auto; /* Allow height to grow with content */
    margin-left: 200px;
    overflow-y: auto; /* Add scrolling if content exceeds viewport */
    max-height: 80vh
}
/*
.table-row2 {
    display: flex;
    flex: 1; 
    justify-content: space-between;
    align-items: center;
    background-color: #2d2d2d;
    margin-bottom: 10px;
    height:10vh;
    color:white;
    border-radius: 5px;
    padding: 5px 10px;

    
}

.table-row2 span {
    flex: 1;
    text-align: center;
    padding-right: 5%;
}  */

.table-row2 {
    display: flex;
    justify-content: space-between;
    align-items: center; /* This ensures all content is vertically centered */
    background-color: #2d2d2d;
    margin-bottom: 10px;
    min-height: 10vh; /* Using min-height instead of fixed height */
    border-radius: 5px;
    padding: 0px;
    color: white;
}
.table-row2 span {
    flex: 1;
    text-align: center;
    padding: 0 10px;
}
.table-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: white;
    margin-bottom: 10px;
    border-bottom: 2px solid #555;
    padding: 10px;
    border-radius: 5px;
}


.tabs {
    display: flex;
    justify-content: center;
    padding: 1px;
    margin-top: 1px; /* Increase this value to move tabs higher */
    margin-bottom: 10px;
    margin-left: -33%;
    gap: 0px;
    padding-top: 2%;
    margin-bottom: 20px;
    border-bottom: 2px solid #494949;
    
}






.tab {
    flex: 1;
    max-width: 200px;
    padding: 8px;
    margin-right: 7px;
    border: none;
    border-radius: 10px 10px 0 0;
    background-color: #2b2b2b;
    color: rgb(200, 200, 200);
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.tab.active {
    background-color: #090909;
    color: #d4d3d3;
    outline: 1.2px solid #ce0202;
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

/* Date input styling */
input[type="date"] {
    background-color: transparent;
    color: white;
    border: 1px solid #444;
    padding: 8px;
    border-radius: 5px;
}

/* Calendar icon styling */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1); /* Makes the calendar icon white */
    cursor: pointer;
}

/* For Firefox */
input[type="date"]::-moz-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}

/* For Edge/IE */
input[type="date"]::-ms-clear,
input[type="date"]::-ms-reveal {
    filter: invert(1);
    cursor: pointer;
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

/* Add these CSS rules to adjust the ID and Name column headers */
.wspan01 {
    text-align: center;
    margin-left: -3%;
}

.wspan02 {
    text-align: center;
    margin-left: 0%;
}




   </style> 

<script>
        //for accept button

        document.addEventListener("DOMContentLoaded", function () {

/// For accept button
// For accept button
// For accept button
// For accept button
const acceptButtons = document.querySelectorAll(".accept-button");
acceptButtons.forEach(button => {
    button.addEventListener("click", function(event) {
        event.preventDefault();
        const eventId = this.getAttribute('data-id');
        const modal = document.getElementById('confirmationModal');
        modal.style.display = 'flex';
        const currentRow = button.closest('.table-row2');
        const currentDate = currentRow.querySelector('[data-date]').getAttribute('data-date');

        const handleYesClick = function() {
            // Show loading message immediately
            const successMessage = document.createElement('div');
            successMessage.className = 'alert-success';
            successMessage.textContent = 'Processing...';
            document.body.appendChild(successMessage);
            
            // Hide the modal immediately
            modal.style.display = 'none';

            fetch('http://localhost/GPA-FrontEnd/ManagerEvent/acceptEvent', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `eventId=${eventId}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Update the success message
                    let messageText = 'Booking accepted successfully!';
                    if (data.overlappingEventsDeclined > 0) {
                        messageText += ` ${data.overlappingEventsDeclined} overlapping booking(s) automatically declined.`;
                    }
                    successMessage.textContent = messageText;
                    
                    // Remove all rows with the same date immediately
                    const allRows = document.querySelectorAll('.table-row2');
                    allRows.forEach(row => {
                        const rowDate = row.querySelector('[data-date]').getAttribute('data-date');
                        if (rowDate === currentDate) {
                            row.remove();
                        }
                    });
                    
                    // Set a timeout to reload the page
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000); // Increased to 2 seconds to allow reading the message
                }
            })
            .catch(error => {
                console.error('Error:', error);
                successMessage.textContent = 'An error occurred. Please try again.';
                successMessage.style.backgroundColor = '#f44336'; // Red color for error
                
                // Still reload after error to ensure consistent state
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            });

            document.getElementById('confirmYes').removeEventListener('click', handleYesClick);
        };

        document.getElementById('confirmYes').addEventListener('click', handleYesClick);
        document.getElementById('confirmNo').addEventListener('click', function() {
            modal.style.display = 'none';
        }, { once: true });
    });
});



// For decline button - similar optimizations
const declineButtons = document.querySelectorAll(".decline-button");
declineButtons.forEach(button => {
    button.addEventListener("click", function(event) {
        event.preventDefault();
        const eventId = this.getAttribute('data-id');
        const modal = document.getElementById('confirmationModal2');
        modal.style.display = 'flex';
        const row = button.closest('.table-row2');
        
        // Clear the reason field when opening the modal
        document.getElementById('decline-reason').value = '';

        const handleYesClick = function() {
            // Get the decline reason
            const declineReason = document.getElementById('decline-reason').value.trim() || "Not provided";
            
            // Show loading message immediately
            const successMessage = document.createElement('div');
            successMessage.className = 'alert-success';
            successMessage.textContent = 'Processing...';
            document.body.appendChild(successMessage);
            
            // Hide the modal immediately
            modal.style.display = 'none';
            
            fetch('http://localhost/GPA-FrontEnd/ManagerEvent/declineEvent', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `eventId=${eventId}&reason=${encodeURIComponent(declineReason)}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Update success message
                    successMessage.textContent = 'Booking declined successfully!';
                    
                    // Remove the row immediately
                    row.remove();
                    
                    // Set a shorter timeout
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                successMessage.textContent = 'An error occurred. Please try again.';
                successMessage.style.backgroundColor = '#f44336';
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            });

            document.getElementById('confirmYes2').removeEventListener('click', handleYesClick);
        };

        document.getElementById('confirmYes2').addEventListener('click', handleYesClick);
        document.getElementById('confirmNo2').addEventListener('click', function() {
            modal.style.display = 'none';
        }, { once: true });
    });
});


});


function filterByDate() {
    const selectedDate = document.getElementById('category').value;
    const sections = document.querySelectorAll('.booking-table');
    
    sections.forEach(section => {
        if (section.style.display !== 'none') {
            // Remove any existing "no bookings" message
            const existingMessage = section.querySelector('.no-bookings-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            // Get all types of table rows (table-row1, table-row2, table-row7, etc.)
            const rows = section.querySelectorAll('[class^="table-row"]');
            let hasVisibleRows = false;
            
            rows.forEach(row => {
                const dateSpan = row.querySelector('[data-date]');
                if (dateSpan) {
                    const rowDate = dateSpan.getAttribute('data-date');
                    if (selectedDate === rowDate) {
                        row.style.display = 'flex';
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
            
            // Add "no bookings" message if no visible rows
            if (!hasVisibleRows) {
                const message = document.createElement('p');
                message.className = 'no-bookings-message';
                message.textContent = 'No bookings found .';
                message.style.color = 'white';
                message.style.textAlign = 'center';
                message.style.padding = '20px';
                section.appendChild(message);
            }
        }
    });
}

// Update the clear all button functionality
document.querySelector('.clear-all').addEventListener('click', () => {
    document.getElementById('category').value = '';
    
    const sections = document.querySelectorAll('.booking-table');
    sections.forEach(section => {
        const existingMessage = section.querySelector('.no-bookings-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Get all types of table rows
        const rows = section.querySelectorAll('[class^="table-row"]');
        rows.forEach(row => {
            if (section.style.display !== 'none') {
                row.style.display = 'flex';
            }
        });
    });
});







    </script>

<!--
    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>-->
    <div class="tab-contents">




    <div class="tabs">
        <button class="tab active" id="request-tab" onclick="showContent('request')">Pending Booking</button>
        <button class="tab" id="previous-tab" onclick="showContent('previous')">Accept Bookings</button>
        <button class="tab" id="decline-tab" onclick="showContent('decline')">Paid Booking</button>
        
    </div>
    <!-- Move this div closer to the tabs -->
<div class="header" style="margin-top: 5px; margin-bottom: 15px;">
    <div class="category-filter" style="display: flex; justify-content: flex-end; margin-right: 5%; width: 95%;">
        <label for="category" style="color: white; font-weight: 500; margin-right: 10px;"></label>
        <input type="date" id="category" name="category" onchange="filterByDate()" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        <button class="clear-all" style="padding: 5px 15px; background: transparent; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 8px; text-decoration: underline;">Clear All</button>
    </div>
</div>
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                    
                        
                        
                        <span class="wspan02">Name</span>
                        <span class="wspan02">Contact</span>
                        <span class="span01">Email</span>
                        
                        <span class="span3">Type</span>
                        <span class="wspan1">Date</span>
                        <span class="wspan2">Time</span>
                        <span class="wspan02">Amount</span>
                        <span class="span3"></span>
                        <!--<span class="wspan3">Amount</span>-->
                    </div>
                    <!--
                    <div class="table-row">
                    
                        <span class='k1'>1</span>
                        
                        
                        <span class='k3'>kavindu samarasinghe</span>
                        <span class='k4'>Playing Games</span>
                        <span class='k5'>26/07 (Mon)</span>
                        <span class='k6'>3:00pm - 4:00pm</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            
                            <div class="button-container decline-button" >Decline</div>
                        </div>

                        <div class="input-group">
                            <input type="number" class="amount-input" id="input1" required>
                            <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                        </div>
                        
                        <div class="output1"></div>
                        
                    </div>
-->
              
<?php 
$pendingBookingsExist = false;
if (!empty($data['bookings'])):
    foreach ($data['bookings'] as $booking):
        if (strtotime($booking->date) >= strtotime('today') && $booking->status === 'pending'):
            $pendingBookingsExist = true;
?>
            <div class="table-row2">
                <!-- Row content -->
                <span class="k"><?php echo htmlspecialchars($booking->name); ?></span>
                <span class="k"><?php echo htmlspecialchars($booking->contact); ?></span>
                <span class="k"><?php echo htmlspecialchars($booking->email); ?></span>
                
                <span class="k"><?php echo htmlspecialchars($booking->event_type); ?></span>
                <span class="k" data-date="<?php echo htmlspecialchars($booking->date); ?>"><?php echo htmlspecialchars($booking->date); ?></span>

                <span class="k"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></span>
                <span class="k"><?php echo "Rs. " . htmlspecialchars($booking->payment); ?></span>

                <div class="input-group1">
                    <div class="button-container accept-button" data-id="<?php echo htmlspecialchars($booking->eventId); ?>" >Accept</div>
                    <br>
                    <div class="button-container decline-button" data-id="<?php echo htmlspecialchars($booking->eventId); ?>" >Decline</div> 
                </div>
            </div>
<?php 
        endif;
    endforeach;
endif;

if (!$pendingBookingsExist): 
?>
    <p style="color:white; text-align:center; padding:20px;">No pending bookings found.</p>
<?php endif; ?>


                
                    </div>
                </div>
            </form>
        </div>
        <div id="previous-content" class="tab-content">
    <!-- Previous Bookings content -->
    <div class="booking-table">
        <div class="table-header1">
            <span class="span02">Name</span>
            <span class="span03">Contact</span>
            <span class="span04">Email</span>
            <span class="span05">Type</span>
            <span class="span06">Date</span>
            <span class="span07">Time</span>
            <span class="span07">Amount Paid</span>
        </div>
        
        <?php 
        $acceptedBookingsExist = false;
        if (!empty($data['bookings'])):
            foreach ($data['bookings'] as $booking):
                if (strtotime($booking->date) >= strtotime('today') && $booking->status === 'confirmed' && $booking->pay_status === 'pending'):
                    $acceptedBookingsExist = true;
        ?>
                    <div class="table-row1">
                        <span class="k2"><?php echo htmlspecialchars($booking->name); ?></span>
                        <span class="k5"><?php echo htmlspecialchars($booking->contact); ?></span>
                        <span class="k4"><?php echo htmlspecialchars($booking->email); ?></span>
                        <span class="k5"><?php echo htmlspecialchars($booking->event_type); ?></span>
                        <span class="k5" data-date="<?php echo htmlspecialchars($booking->date); ?>">
                            <?php echo htmlspecialchars($booking->date); ?>
                        </span>
                        <span class="k6"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></span>
                        <span class="k5"><?php echo "Rs. " . htmlspecialchars($booking->payment); ?></span>
                    </div>
        <?php 
                endif;
            endforeach;
        endif;
        
        if (!$acceptedBookingsExist): 
        ?>
            <p style="color:white; text-align:center; padding:20px; margin-top:20px;">No accepted bookings found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- For Paid Booking Tab -->
<div id="decline-content" class="tab-content">
    <div class="booking-table">
        <div class="table-header">
            <span class="vspan1">Name</span>
            <span class="vspan2">Contact No</span>
            <span class="vspan3">Email</span>
            <span class="vspan4">Event Type</span>
            <span class="vspan5">Date</span>
            <span class="vspan6">Time</span>
            <span class="span3">Amount Paid</span>
        </div>
        
        <?php 
        $paidBookingsExist = false;
        if (!empty($data['bookings'])):
            foreach ($data['bookings'] as $booking):
                if (strtotime($booking->date) >= strtotime('today') && $booking->pay_status === 'paid'):
                    $paidBookingsExist = true;
        ?>
                    <div class="table-row1">
                        <span><?php echo htmlspecialchars($booking->name); ?></span>
                        <span><?php echo htmlspecialchars($booking->contact); ?></span>
                        <span><?php echo htmlspecialchars($booking->email); ?></span>
                        <span><?php echo htmlspecialchars($booking->event_type); ?></span>
                        <span data-date="<?php echo htmlspecialchars($booking->date); ?>">
                            <?php echo htmlspecialchars($booking->date); ?>
                        </span>
                        <span><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></span>
                        <span><?php echo "Rs. " . htmlspecialchars($booking->payment); ?></span>
                    </div>
        <?php 
                endif;
            endforeach;
        endif;
        
        if (!$paidBookingsExist): 
        ?>
            <p style="color:white; text-align:center; padding:20px; margin-top:20px;">No paid bookings found.</p>
        <?php endif; ?>
    </div>
</div>


    <!-- Popup Modal -->
    <div id="confirmationModal" class="modal">
        <div id="modal-content">
            <p>Are you sure you want to accept <span id="event-id2"></span>?</p>
            <div class="modal-buttons">
                
                <button id="confirmYes" class="confirm-button yes-button">Yes</button>

                <button id="confirmNo" class="confirm-button no-button">No</button>
                
            </div>
        </div>
    </div>

    <!-- Popup Modal2 -->
    <div id="confirmationModal2" class="modal2">
        <div id="modal-content2">
            <p>Are you sure you want to decline <span id="event-id"></span>?</p>
            <div class="reason-input-container" style="margin-top: 15px;">
            <label for="decline-reason" style="color: white; display: block; margin-bottom: 5px; text-align: left;">Reason for declining:</label>
            <textarea id="decline-reason" placeholder="Enter reason for declining" style="width: 100%; padding: 8px; border-radius: 5px; background-color: #333; color: white; border: 1px solid #444; min-height: 80px;"></textarea>
        </div>
            <div class="modal-buttons2">
                <button id="confirmYes2" class="confirm-button yes-button2">Yes</button>
                <button id="confirmNo2" class="confirm-button no-button2">No</button>
            </div>
        </div>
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
            
            // Get all booking tables
            const sections = document.querySelectorAll('.booking-table');
            
            sections.forEach(section => {
                if (section.style.display !== 'none') {
                    // Remove any existing "no bookings" message
                    const existingMessage = section.querySelector('p');
                    if (existingMessage && existingMessage.textContent.includes('No bookings found')) {
                        existingMessage.remove();
                    }
                    
                    // Show all rows again - both table-row1 and table-row2
                    const rows = section.querySelectorAll('.table-row1, .table-row2');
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



    <script src="/GPA-FrontEnd/public/js/manager/events/page1/page1.js"></script>
   
</body>
</html>