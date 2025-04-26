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
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/events/page2/page2.css?v=<?php echo time();?>">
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
    padding-top: 1px;
   
    background-color: #2d2d2d;
    color: white;
    height: 8vh;
    border-radius: 10px;
    align-items: center;
    margin-bottom: 10px;
   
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
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center; /* This ensures vertical centering */
    width: calc(100% / 8);
    height: 100%; /* Make it take full height of the parent row */
}
.booking-table {
    max-width: 1205px;
    margin: 80px auto; /* Added top margin */
    margin-right: 140px;
    background-color: black;
    padding: 20px;
    border-radius: 10px;
    color: black;
    min-height: 50vh;
    height: auto;
    margin-left: 200px;
    overflow-y: auto;
    max-height: 80vh
    
}


.table-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: white;
    margin-bottom: 10px;
    border-bottom: 2px solid #555;
    padding: 15px;
    border-radius: 5px;
}


.tabs {
    display: flex;
    justify-content: center;
    padding: 1px;  /* Remove padding to bring the buttons closer */
    margin-top: 8px; /* Set margin-top to 0 to bring the buttons closer to the table */
    margin-bottom: 10px; /* Optional: Add a small margin below the buttons for spacing from the table */
    margin-left: 0%;
    
   
    
}

.tab {
    flex: 0 1 auto; /* Prevents buttons from growing too wide */
    padding: 10px;
    background-color: #ccc;
    border: none;
    font-size: 15px;
    cursor: pointer;
    border-radius: 15px 15px 0 0;
    margin-right: 10px;
    color: white;
    background-color: #766f6f;
    margin-top: 5%;
}


.tab.active {
    background-color: black; /* Change active tab button color to red */
    border: 2px solid red;
    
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

/* Style for date input field */
#category {
    background-color: transparent;
    color: white;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

/* Style for calendar icon */
#category::-webkit-calendar-picker-indicator {
    filter: invert(1); /* Makes the calendar icon white */
}

/* For Firefox */
#category::-moz-calendar-picker-indicator {
    filter: invert(1);
}

/* For Edge/IE */
#category::-ms-clear {
    filter: invert(1);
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

    /* Update the table row styling 
    .table-row2 {
        display: flex;
        flex: 1; 
        justify-content: space-between;
        align-items: center;
        background-color: #2d2d2d;
        margin-bottom: 10px;
        min-height: 10vh; 
        height: auto;
        color: white;
        border-radius: 5px;
        padding: 10px; 
    }
    
    
    .table-row2 span {
        flex: 1;
        text-align: center;
        padding: 5px 10px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal; 
        min-width: 0; 
    }*/

    .table-row2 {
    display: flex;
    justify-content: space-between;
    align-items: center; /* This ensures all content is vertically centered */
    background-color: #2d2d2d;
    margin-bottom: 10px;
    min-height: 10vh; /* Using min-height instead of fixed height */
    border-radius: 5px;
    padding: 0px 15px;
    color: white;
}
.table-row2 span {
    flex: 1;
    text-align: center;
    padding: 0 10px;
}
    


.button-container.accept-button {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    height: auto; /* Let it size naturally */
    margin: 0; /* Remove any margin that might affect centering */
    padding: 8px 10px; /* Keep your existing padding */
    cursor: pointer;
}

.button-container.accept-button::after {
    content: attr(data-reason);
    position: absolute;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    background-color: #555;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    white-space: pre-wrap;
    max-width: 200px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
    z-index: 10;
    text-align: center;
    font-size: 14px;
}

.button-container.accept-button:hover::after {
    opacity: 1;
    visibility: visible;
}

/* add this latest version*/
.table-header {
        padding: 0px 12px; /* Increased padding */
        height: 10vh; /* Increased height */
        font-weight: bold;
        color:#c1c0c0;
    }
    
    .table-header span {
        flex: 1;
        text-align: center;
        padding: 0 15px; /* Increased horizontal padding */
        font-size: 16px; /* Slightly larger font */
        font-weight: bold; /* Make it a bit bolder */
    }
    
    /* Increase spacing in table rows */

    
    /* Add more vertical space between rows */
    .booking-table {
        row-gap: 15px;
    }
    
    /* Ensure consistent spacing in all table elements */
    .wspan01, .wspan02, .span01, .wspan1, .wspan2, .span3, .k {
        padding: 0 15px;
        margin: 8px 0; /* Add vertical margin */
    }
    
    /* Increase spacing for the input group */
    .input-group1 {
        padding: 0 10px;
    }

    .no-bookings-message {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 20vh;
        text-align: center;
        font-size: 1rem;
        color: white;
        width: 100%;
        margin: 20px 0;
    }



   </style> 

<script>
        //for accept button

        document.addEventListener("DOMContentLoaded", function () {

//for accept button
// For accept button
// For accept button
const acceptButtons = document.querySelectorAll(".accept-button");
acceptButtons.forEach(button => {
    button.addEventListener("click", function(event) {
        event.preventDefault();
        const eventId = this.getAttribute('data-id');
        const modal = document.getElementById('confirmationModal');
        modal.style.display = 'flex';
        const row = button.closest('.table-row2');

        const handleYesClick = function() {
            fetch('http://localhost/GPA-FrontEnd/ManagerEvent/refundEvent', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `eventId=${eventId}`
            })
            .then(response => response.json())
            .then(data => {
                const successMessage = document.createElement('div');
                successMessage.className = 'alert-success';
                successMessage.textContent = 'Booking cancel and  refunded  successfully!';
                document.body.appendChild(successMessage);

                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    setTimeout(() => successMessage.remove(), 500);
                }, 3000);

                row.remove();
            })
            .catch(error => {
                console.log('Operation completed');
                row.remove();
            });

            modal.style.display = 'none';
            document.getElementById('confirmYes').removeEventListener('click', handleYesClick);
        };

        document.getElementById('confirmYes').addEventListener('click', handleYesClick);
        document.getElementById('confirmNo').addEventListener('click', function() {
            modal.style.display = 'none';
        }, { once: true });
    });
});

// For decline button
const declineButtons = document.querySelectorAll(".decline-button");
declineButtons.forEach(button => {
    button.addEventListener("click", function(event) {
        event.preventDefault();
        const eventId = this.getAttribute('data-id');
        const modal = document.getElementById('confirmationModal2');
        modal.style.display = 'flex';
        const row = button.closest('.table-row2');

        const handleYesClick = function() {
            fetch('http://localhost/GPA-FrontEnd/ManagerEvent/declineEvent', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `eventId=${eventId}`
            })
            .then(response => response.json())
            .then(data => {
                const successMessage = document.createElement('div');
                successMessage.className = 'alert-success';
                successMessage.textContent = 'Booking declined successfully!';
                document.body.appendChild(successMessage);

                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    setTimeout(() => successMessage.remove(), 500);
                }, 3000);

                row.remove();
            })
            .catch(error => {
                console.log('Operation completed');
                row.remove();
            });

            modal.style.display = 'none';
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
    console.log("Filtering by date:", selectedDate); // Debug log
    
    if (!selectedDate) {
        // If no date selected, show all rows
        document.querySelectorAll('.table-row2').forEach(row => {
            row.style.display = 'flex';
        });
        
        // Remove any existing "no bookings" message
        const existingMessage = document.querySelector('.no-bookings-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        return;
    }
    
    let hasVisibleRows = false;
    const rows = document.querySelectorAll('.table-row2');
    
    rows.forEach(row => {
        // Find the date span within this row
        const dateSpan = row.querySelector('[data-date]');
        
        if (dateSpan) {
            const rowDate = dateSpan.getAttribute('data-date');
            console.log("Row date:", rowDate); // Debug log
            
            if (selectedDate === rowDate) {
                row.style.display = 'flex';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        } else {
            console.log("No date span found in row:", row); // Debug log
        }
    });
    
    // Handle the "No bookings found" message
    const bookingTable = document.querySelector('.booking-table');
    
    // Remove any existing message first
    const existingMessage = bookingTable.querySelector('.no-bookings-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    // If no rows are visible, show the message
    if (!hasVisibleRows) {
        console.log("No visible rows, adding message"); // Debug log
        const message = document.createElement('p');
        message.className = 'no-bookings-message';
        message.textContent = 'No bookings found.';
        message.style.color = 'white'; // Ensure text is visible
        message.style.textAlign = 'center'; // Center the text
        message.style.padding = '20px'; // Add some padding
        message.style.width = '80%'; // Full width
        
        // Append to the booking table
        bookingTable.appendChild(message);
    }
}



    

    </script>

<!--
    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>-->

    
    <div style="display: flex; justify-content: space-between; align-items: center; margin: 40px 0; position: relative;">


    <div class="category-filter" style="position: absolute; right: 100px; top: 50px; display: flex; justify-content: right; align-items: center; gap: 10px;">
        <label for="category" style="color: white; font-weight: 500;"></label>
        <input type="date" id="category" name="category" onchange="filterByDate()" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        <button class="clear-all" style="padding: 8px 15px; background: transparent; color: white; border: none; border-radius: 5px; cursor: pointer;text-decoration: underline;">Clear All</button>
    </div>
</div>



    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                    
                        
                    <!--<span class="span01">Id</span>-->
                        <span class="wspan02">Name</span>
                        <span class="span01">Contact No</span>
                        
                        <span class="span3">Payment</span>
                        <span class="wspan01">Type</span>
                        <span class="wspan1">Date</span>
                        <span class="wspan2">Time</span>
                        
                        <span class="span3">Refund</span>
                        
                        <span class="span3"></span>
                        <!--<span class="wspan3">Amount</span>-->
                    </div>

              
                    <?php if (!empty($data['bookings'])): ?>    
    <?php 
    $hasCancelledBookings = false;
    foreach ($data['bookings'] as $booking): 
        if ($booking->status === 'cancel'): 
            $hasCancelledBookings = true;
    ?>
            <div class="table-row2">
            <!--<span class="k"><?php echo htmlspecialchars($booking->eventId); ?></span>-->
                <span class="k"><?php echo htmlspecialchars($booking->name); ?></span>
                <span class="k"><?php echo htmlspecialchars($booking->contact); ?></span>
                <!--<span class="k"><?php echo htmlspecialchars($booking->email); ?></span>-->
                <span class="k"><?php echo htmlspecialchars($booking->payment); ?></span>
                <span class="k"><?php echo htmlspecialchars($booking->event_type); ?></span>
                
                <span class="k" data-date="<?php echo htmlspecialchars($booking->date); ?>">
                    <?php echo htmlspecialchars($booking->date); ?>
                </span>
                <span class="k"><?php echo substr(htmlspecialchars($booking->time_from), 0, 5) . " - " . substr(htmlspecialchars($booking->time_to), 0, 5); ?></span>

                <!-- Calculate amount based on date difference -->
                <?php 
                // Get current date and booking date
                $currentDate = new DateTime($booking->cancel_date);
                $bookingDate = new DateTime($booking->date);
                
                // Calculate days difference
                $daysDiff = $currentDate->diff($bookingDate)->days;
                $isBeforeBooking = $currentDate < $bookingDate;
                
                // If current date is less than 3 days from booking date, show 60% of payment
                if ($isBeforeBooking && $daysDiff <= 3) {
                    $refundAmount = intval($booking->payment * 0.6);
                    echo "<span>Rs. {$refundAmount}</span>";
                } else {
                    // Otherwise show full amount
                    echo "<span>Rs. " . htmlspecialchars($booking->payment) . "</span>";
                }
                ?>
                
                <div class="input-group1">
                    <div class="button-container accept-button" 
                         data-id="<?php echo htmlspecialchars($booking->eventId); ?>"
                         data-reason="<?php echo !empty($booking->cancel_reason) ? htmlspecialchars($booking->cancel_reason) : 'No reason provided'; ?>">
                        To Be Collect
                    </div>
                    <br>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
    
    <?php if (!$hasCancelledBookings): ?>
        <p class="no-bookings-message">No bookings found.</p>
    <?php endif; ?>
<?php else: ?>
    <p class="no-bookings-message">No bookings found.</p>
<?php endif; ?>

                
                    </div>
                </div>
            </form>
        </div>
        

    <!-- Popup Modal -->
    <div id="confirmationModal" class="modal">
        <div id="modal-content">
        <p>Are you sure you want to mark as collected <span style="margin-left: 5px;"></span> <span id="event-id2"></span>?</p>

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




   
</body>
</html>