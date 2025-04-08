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
            #upcoming-section{
        
        table-layout: fixed;
        gap:5%;
        width:100%;
        padding-left: 1%;
    }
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

            const rows = section.querySelectorAll('.table-row2');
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
            <button class="tab-button active" id="upcoming-button">Pending</button>
            <button class="tab-button" id="completed-button">Upcoming</button>
            <button class="tab-button" id="complet-button">Completed</button>
        </div>
        <div class="header">
            <div class="category-filter">
            <label for="category">Select Date:</label>
<input type="date" id="category" name="category" onchange="filterByDate()">

                <button class="clear-all">Clear All</button>
            </div>
        </div>
        
        <!-- Pending Section -->
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row1">
                <div class="table-cell head3">Name</div>
                <div class="table-cell head4">Date</div>
                <div class="table-cell head5">Time</div>
                
                <div class="table-cell head7">Type</div>
                
                <div class="table-cell head9">Status</div>
                <div class="table-cell head10">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head"></div>
            </div>

            <?php 
            $hasPendingBookings = false;
            if (!empty($data['bookings'])): 
                foreach ($data['bookings'] as $booking):
                    if ($booking->pay_status !== 'paid' && $booking->status !== 'confirmed'):
                        $hasPendingBookings = true;
            ?>
                        <div class="table-row2">
                            <div class="table-cell head1 name"><?php echo htmlspecialchars($booking->name); ?></div>
                            <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                            <div class="table-cell head1 time"><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></div>
                            <div class="table-cell head1 email" style="display: none;"><?php echo htmlspecialchars($booking->email); ?></div>
                            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
                            <div class="table-cell head2 venue" style="display: none;"><?php echo htmlspecialchars($booking->contact); ?></div>
                            <div class="table-cell head2 status"><?php echo htmlspecialchars($booking->status); ?></div>
                            <div class="table-cell head2 payment"><?php echo htmlspecialchars($booking->pay_status); ?></div>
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
                <div class="table-cell head3">Name</div>
                <div class="table-cell head4">Date</div>
                <div class="table-cell head5">Time</div>
                <!--<div class="table-cell head">Email</div>-->
                <div class="table-cell head7">Type</div>
                <!--<div class="table-cell head8">Contact no</div>-->
                <div class="table-cell head9">Status</div>
                <div class="table-cell head10">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head"></div>
            </div>

            <?php 
            $hasUpcomingBookings = false;
            if (!empty($data['bookings'])): 
                foreach ($data['bookings'] as $booking):
                    if (strtotime($booking->date) >= strtotime('today') && ($booking->pay_status == 'paid' || $booking->status == 'confirmed')):
                        $hasUpcomingBookings = true;
            ?>
                        <div class="table-row2">
                            <div class="table-cell head1 name"><?php echo htmlspecialchars($booking->name); ?></div>
                            <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                            <div class="table-cell head1 time"><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></div>
                            <div class="table-cell head1 email" style="display: none;"><?php echo htmlspecialchars($booking->email); ?></div>
                            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
                            <div class="table-cell head2 venue" style="display: none;"><?php echo htmlspecialchars($booking->contact); ?></div>
                            <div class="table-cell head2 status"><?php echo htmlspecialchars($booking->status); ?></div>
                            <div class="table-cell head2 payment"><?php echo htmlspecialchars($booking->pay_status); ?></div>
                            <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                            <div class="button-container">
                            <button class="button-primary1" id='<?php echo $booking->eventId; ?>' onclick="showPopup(event)">Payment</button>
                                <?php if ($booking->status !== 'refunded' ): ?>
        <button class="cancel-button" id="openPopup" onclick="showPopup1(event, '<?php echo $booking->eventId; ?>')" data-event-id="<?php echo $booking->eventId; ?>">Cancel</button>
    <?php else: ?>
        <button class="cancel-button" id="openPopup" style="visibility: hidden;" ></button>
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
<!-- Completed Section -->
<div class="tournament-table" id="completed-section2" style="display:none;">
    <div class="table-row1">
        <div class="table-cell head3">Name</div>
        <div class="table-cell head4">Date</div>
        <div class="table-cell head5">Time</div>
       <!-- <div class="table-cell head">Email</div>-->
        <div class="table-cell head7">Type</div>
        <!--<div class="table-cell head8">Contact no</div>-->
        <div class="table-cell head9">Status</div>
        <div class="table-cell head10">Pay Status</div>
        <div class="table-cell head">Payment</div>
    </div>

    <?php
    $hasCompletedBookings = false;
    if (!empty($data['bookings'])):
        foreach ($data['bookings'] as $booking):
            if (strtotime($booking->date) <= strtotime('today') && $booking->status == 'confirmed' && $booking->pay_status == 'paid'):
                $hasCompletedBookings = true;
    ?>
                <div class="table-row2">
                    <div class="table-cell head1 name"><?php echo htmlspecialchars($booking->name); ?></div>
                    <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
                    <div class="table-cell head1 time"><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></div>

                    <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>

                    <div class="table-cell head2 status"><?php echo htmlspecialchars($booking->status); ?></div>
                    <div class="table-cell head2 payment"><?php echo htmlspecialchars($booking->pay_status); ?></div>
                    <div class="table-cell head2 pay"><?php echo htmlspecialchars($booking->payment); ?></div>
                </div>
    <?php
            endif;
        endforeach;
    endif;
    
    if (!$hasCompletedBookings): ?>
        <p class="no-bookings-message">No bookings found.</p>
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
                        <span class="text">Request Confirmed!</span>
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
        
                
                <div class="button-container">
                    <!--<div class="button-data paying " data-text="Payment process" data-variant="primary" id="paying"></div>-->
                    <button class="paying " >payment process</button>
                    <button class="close-btn" onclick="closePopup(event)">Close</button>
                    

                   

                </div>
            </div>
        </div>
    </div>


    <!--second popup message-->

    <div class="popup-overlay" id="popupOverlay">
  <div class="popup-container">
    <div class="event-details">
      <div class="event-row">
        <span class="label">Event Name</span>
        
        <span class="typing"></span>

      </div><p></p>
      <br><br><br><br>
      <div class="event-row">
        <span class="label">Booking Date</span>
        <span class="dating"></span>
      </div>
      <br><br><br><br>
      <div class="event-row">
        <span class="label">Price</span>
        <span class="price"></span>
      </div>
    </div>

    <div class="booking-details">
      <h3>BOOKING DETAILS</h3>
      <table>
        <thead>
          <tr>
            <th>Booking Venue</th>
            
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
    <p>Are you sure you want to decline <span id="event-id"></span>?</p>
    
    <div class="button-container" id="clicking2">
                <div class="button-data" data-text="Cancel Request" data-variant="alt"  > </div>
            </div>
           <!-- <button id="clicking2" type="submit"> </button>-->
   <!-- 

    <button class="close-btn1" id="closePopup">Close</button>
  </div>-->
  <div class="button-container" id="closePopup">
                <div class="button-data" data-text="Cancel" data-variant="secondary" > </div>
            </div>   
</div>

 <!--background color of popup-overlay  is affect to the black color of the backgrounf of popup message-->
    


<!--3rd popup message-->
<!--
<div class="cancelationModal"  >
    <div class="cancelationContainer">
        <h2 class="cancelTitle">Confirm Cancellation!</h2>
        <p class="cancelSubtitle">Are you sure you want to permanently cancel this session?</p>



   



        <label for="cancelReason" class="reasonLabel">Please let us know why you're cancelling?</label>
        <textarea id="cancelReason" class="cancelReasonInput" rows="2"></textarea>

        <p class="policyDetails">
            <small>* Cancellations made at least 2 days in advance will be fully refunded. If cancelled less than 2 days before the session, a 30% fee will apply.</small>
        </p>

        <div class="cancelButtons">
            <button class="backButton" onclick="hideModal()">Back</button>
            
            <button class="confirmCancelButton" id="12345">Cancel</button>
        
        </div>
    </div>
</div>

    --> 

    </div>



    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time();?>"></script>
    <script src="/GPA-FrontEnd/public/js/general-player/events/page3/page3.js?v=<?php echo time();?>"></script>
    <!--<script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>-->
</body>


</html>
