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
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page3/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page3-copy/page3-copy.css">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page3/popup2.css">
</head>
<body>


<?php include '../../components/navbar.php' ?>
<!-- <script>
        localStorage.setItem('userRole', 'genaral-player'); 
    </script> -->
    

    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
        </div>
        <div class="header">
            <div class="category-filter">
            <label for="category">Select Date:</label>
<input type="date" id="category" name="category" onchange="filterByDate()">

                <button class="clear-all">Clear All</button>
            </div>
        </div>
        
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row1">
<!--new one -->
                <div class="table-cell head3">Name</div>
                <div class="table-cell head4">Date</div>
                <div class="table-cell head5">Time</div>
                <div class="table-cell head">Email</div>
                
                <div class="table-cell head7">Type</div>
                <div class="table-cell head8">Contact no</div>
                <div class="table-cell head9">Status</div>
                <div class="table-cell head10">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head">Action</div>
            </div>
            
            <div class="table-row2">
                <div class="table-cell head1 name">Nimal </div>
                <div class="table-cell head1 date">26 Jul 2024 </div>
                <div class="table-cell head1 time"> 15:00-16:00</div>
                <div class="table-cell head1 email">Nimal8@gmail.com</div>
                
                <div class="table-cell head1 type">sport meet</div>
                <div class="table-cell head2 venue">0772972731</div>
                <div class="table-cell head2 status" >pending</div>
                <div class="table-cell head2 payment">Pending</div>
                <div class="table-cell head2 pay">Rs. 15000</div>
                <div class="button-container">
                  
                    <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                   
                    <button class="cancel-button" id="openPopup" onclick="showPopup1(event)" >Cancel</button>
                    
                </div>
            </div>

<!-- if i delete this php lines then filter out thing work perfectly-->
            <div class="table-row2">
            <?php if (!empty($data['bookings'])): ?>    
    <?php foreach ($data['bookings'] as $booking): ?>
        <div class="table-row2">
            <div class="table-cell head1 name"><?php echo htmlspecialchars($booking->name); ?></div>
            <div class="table-cell head1 date"><?php echo htmlspecialchars($booking->date); ?></div>
            <div class="table-cell head1 time"><?php echo htmlspecialchars($booking->time_from) . " - " . htmlspecialchars($booking->time_to); ?></div>
            <div class="table-cell head1 email"><?php echo htmlspecialchars($booking->email); ?></div>
            <div class="table-cell head1 type"><?php echo htmlspecialchars($booking->event_type); ?></div>
            <div class="table-cell head2 venue"><?php echo htmlspecialchars($booking->contact); ?></div>
            <div class="table-cell head2 status"><?php echo htmlspecialchars($booking->status); ?></div>
            <div class="table-cell head2 payment"><?php echo htmlspecialchars($booking->payment); ?></div>
            <div class="table-cell head2 pay"><?php echo "Rs. " . htmlspecialchars($booking->amount); ?></div>

            <div class="button-container">
                <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                <button class="cancel-button" id="openPopup" onclick="showPopup1(event,<?php echo $booking->eventId; ?>)">Cancel</button>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No bookings found.</p>
<?php endif; ?>
            </div>
    
          
            <div class="table-row2">
                <div class="table-cell head1 name">Nimal </div>
                <div class="table-cell head1 date">29 Jul 2024  </div>
                <div class="table-cell head1 time">10:00-11:00</div>
                <div class="table-cell head1 email">Nimal@gmail.com</div>
                
                <div class="table-cell head1 type">sportmeet</div>
                <div class="table-cell head2 venue">0716721718</div>
                <div class="table-cell head2 status">Confirmed</div>
                <div class="table-cell head2 payment ">Paid</div>
                <div class="table-cell head2 pay">Rs. 20000</div>
                <div class="button-container">
                    
                    <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                   
                     <button class="cancel-button" id="openPopup" onclick="showPopup1(event)" >Cancel</button>
                    
                </div>
            </div>

            <div class="table-row2">
                <div class="table-cell head1 name">Nimal </div>
                <div class="table-cell head1 date">30 Jul 2024 </div> 
                <div class="table-cell head1 time"> 12:00-13:00</div>
                <div class="table-cell head1 email">Nimal@gmail.com</div>
    
                <div class="table-cell head1 type">sportmeet</div>
                <div class="table-cell head2 venue">0703254035</div>
                <div class="table-cell head2 status">Confirmed</div>
                <div class="table-cell head2 payment">Pending</div>
                <div class="table-cell head2 pay">Rs. 25000</div>
               
                <div class="button-container" >
                   
                    <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                  
                    
                   <button class="cancel-button" id="openPopup" onclick="showPopup1(event)" >Cancel</button>
                    
                </div>   
            </div>

            <div class="table-row2">
                <div class="table-cell head1 name">Nimal </div>
                <div class="table-cell head1 date">30 Jul 2024 </div> 
                <div class="table-cell head1 time"> 12:00-13:00</div>
                <div class="table-cell head1 email">knavod8984@gmail.com</div>
    
                <div class="table-cell head1 type">sportmeet</div>
                <div class="table-cell head2 venue">0703254035</div>
                <div class="table-cell head2 status">Confirmed</div>
                <div class="table-cell head2 payment">Pending</div>
                <div class="table-cell head2 pay">Rs. 25000</div>
               
                <div class="button-container" >
                   
                    <button class="button-primary1" onclick="showPopup(event)">Payment</button>
                  
                    
                   <button class="cancel-button" id="openPopup" onclick="showPopup1(event)" >Cancel</button>
                    
                </div>   
            </div>
        </div>
        

        <div class="tournament-table" id="completed-section" style="display:none;">
            <!-- Completed section content -->
             
            <div class="table-row3">
                <div class="table-cell head01">Name</div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Email</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">contact no</div>
                <div class="table-cell head">Status</div>
                <div class="table-cell head">Pay status</div>
                <div class="table-cell head">Payment</div>
                <!--<div class="table-cell head">Action</div>-->
            </div>
            
            <div class="table-row4">
                <div class="table-cell head1 name">Nimal</div>
                <div class="table-cell head1 date">26 Jul 2024</div>
                <div class="table-cell head1 time">15:00-16:00</div>
                <div class="table-cell head1 email">Nimal@gmail.com</div>
                <div class="table-cell head1 type">Singing Event</div>
                <div class="table-cell head2 venue">0772972731</div>
                <div class="table-cell head2 status">Confirmed</div>
                <div class="table-cell head2 payment">Pending</div>
                <div class="table-cell head2 pay">Rs. 12500</div>
                
                <div class="button-container">
                    <!--
                    <div class="button-data payment-btn" data-text="Payment" data-variant="primary" id="one"></div>
                    <button class="button-primary1">Payment</button>
                    <div class="button-data" data-text="Cancel" data-variant="secondary"></div>
                    <button class="cancel-button">Cancel</button>
                    -->
                </div>
        
            </div>
        
            <!-- Additional rows from your previous table -->
            <div class="table-row4">
                <div class="table-cell head1 name">Nimal</div>
                <div class="table-cell head1 date">29 Jul 2024 </div>
                <div class="table-cell head1 time"> 10:00-11:00</div>
                <div class="table-cell head1 email">Nimal@gmail.com</div>
                <div class="table-cell head1 type">Dancing Event</div>
                <div class="table-cell head2 venue">0772972731</div>
                <div class="table-cell head2 status">Confirmed</div>
                <div class="table-cell head2 payment">Paid</div>
                <div class="table-cell head2 pay">Rs. 15000</div>
                
                <div class="button-container">
                    <!--
                    <div class="button-data payment-btn" data-text="Payment" data-variant="primary" id="one"></div>
                    <button class="button-primary1">Payment</button>
                    <div class="button-data cancel-button" data-text="Cancel" data-variant="secondary"></div> 
                    <button class="cancel-button">Cancel</button>

                -->
                </div>
            </div>
            

        </div>
        </div>
    </div>
    

    <!-- Popup message -->
    <div id="popup" class="popup-overlay">
        <div class="popup-message">
            <div class="container">
                <div class="request-sent">
                    <div class="success-message">
                        <span class="icon">&#10004;</span>
                        <span class="text">Request Sent!</span>
                    </div>
                    <p class="info-text">Your request for Event has been sent successfully. <br>We will notify you once the manager confirms availability.</p>
                </div>
        
                <div class="event-details">
                    <div class="detail-item">
                        <span class="day"></span>
                        <span class="month-year"></span>
                    </div>

                    <div class="detail-item">
                        <span class="icon"><img src="../../../../public/images/location.png"></span>
                        <span class="location"></span>
                    </div>
                    <div class="detail-item">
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

    <div class="button-container" id="clicking">
                <div class="button-data" data-text="Cancel Request" data-variant="alt"> </div>
            </div>
   <!-- 

    <button class="close-btn1" id="closePopup">Close</button>
  </div>-->
  <div class="button-container" id="closePopup">
                <div class="button-data" data-text="Cancel" data-variant="secondary"> </div>
            </div>   
</div>

 <!--background color of popup-overlay  is affect to the black color of the backgrounf of popup message-->
    


<!--3rd popup message-->
<!--
<div class="cancelationModal"  >
    <div class="cancelationContainer">
        <h2 class="cancelTitle">Confirm Cancellation!</h2>
        <p class="cancelSubtitle">Are you sure you want to permanently cancel this session?</p>

        <div class="sessionDetails">
            <div class="sessionDate">Sunday <br> 11 Aug 24</div>
            <div class="sessionTime">10:00 - 11:00</div>
            <div class="sessionVenue">Net A</div>
            <div class="sessionInstructor">Vajira Sampath</div>
        </div>

        <p class="cancelPolicy">
            Once cancelled, this time slot will be made available to others. Depending on our cancellation policy, charges may apply.
        </p>

        <div class="paymentInfo">
            <div class="amountPaid">Amount Paid: <span class="amountValue">Rs. 3000.00</span></div>
            <div class="refundableAmount">Refundable Amount: <span class="amountValue">Rs. 3000.00</span></div>
        </div>

        <label for="cancelReason" class="reasonLabel">Please let us know why you're cancelling?</label>
        <textarea id="cancelReason" class="cancelReasonInput" rows="2"></textarea>

        <p class="policyDetails">
            <small>* Cancellations made at least 2 days in advance will be fully refunded. If cancelled less than 2 days before the session, a 30% fee will apply.</small>
        </p>

        <div class="cancelButtons">
            <button class="backButton" onclick="closeModal()">Back</button>
            <button class="confirmCancelButton">Cancel</button>
        </div>
    </div>
</div>
-->





    <script src="../../../../public/js/components/buttons.js"></script>
    <script src="../../../../public/js/general-player/events/page3/page3.js"></script>
    <script src="../../../../public/js/components/navbar.js"></script>
</body>
</html>