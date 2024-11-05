<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="../../../../../public/css/manager/events/page1/page1.css">
    <link rel="stylesheet" href="../../../components/buttons/buttons.css">

    <link rel="stylesheet" href="../../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../../public/css/components/navbar.css"/>
    <link rel="stylesheet" href="../../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<script>
        localStorage.setItem('userRole', 'manager'); 
    </script> 
    <div id="navbar-container"></div>
    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>
    <div class="tabs">
        <button class="tab active" id="request-tab" onclick="showContent('request')">Request Booking</button>
        <button class="tab" id="previous-tab" onclick="showContent('previous')">Previous Bookings</button>
    </div>
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                        <span id="wspan01">Name</span>
                        <span id="wspan01">Contact no</span>
                        <span id="wspan01">Email</span>
                        <span id="wspan01">Event Type</span>
                        <span id="wspan1">Date</span>
                        <span id="wspan2">Time</span>
                        <span id="span3">Action</span>
                        <span id="wspan3">Amount</span>
                    </div>
                    
                    <div class="table-row">
                        <span id='k1'>kavindu</span>
                        
                        <span id='k2'>0772972731</span>
                        <span id='k3'>knavod898@gmail.com</span>
                        <span id='k4'>Playing Games</span>
                        <span id='k5'>26/07 (Mon)</span>
                        <span id='k6'>3:00pm - 4:00pm</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            <br>
                            <div class="button-container decline-button">Decline</div>
                        </div>

                        <div class="input-group">
                            <input type="number" class="amount-input" id="input1" required>
                            <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                        </div>
                        <div class="output1"></div>
                        <button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>
                    </div>

                    <div class="table-row">
                        <span id='k1'>kavindu</span>
                        
                        <span id='k2'>0772972731</span>
                        <span id='k3'>knavod898@gmail.com</span>
                        <span id='k4'>Playing Games</span>
                        <span id='k5'>26/07 (Mon)</span>
                        <span id='k6'>3:00pm - 4:00pm</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            <br>
                            <div class="button-container decline-button">Decline</div>
                        </div>

                        <div class="input-group">
                            <input type="number" class="amount-input" id="input1" required>
                            <button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>
                        </div>
                        <div class="output1"></div>
                        <button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>
                    </div>

                </span>
                    </div>
                </div>
            </form>
        </div>
        <div id="previous-content" class="tab-content">
            <!-- Previous Bookings content -->
            <div class="booking-table">
                <div class="table-header">
                    <span id="span01">Name</span>
                    <span id="span01">Contact No</span>
                    <span id="span01">Email</span>
                    <span id="span02">Event Type</span>
                    <span id="span1">Date</span>
                    <span id="span2">Time</span>
                    <span id="span3">Amount Paid</span>
                </div>
                <div class="table-row">
                    <span id='k11'>kavindu</span>
                    <span id='k22'>0772972731</span>
                    <span id='k33'>knavod898@gmail.com</span>
                    <span id='k44'>Playing Games</span>
                    <span id='k55'>26/14 (Mon)</span>
                    <span id='k66'>3:00pm - 4:00pm</span>
                    <span id='k77'>25000</span>
                </div>
            </div>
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

    <script src="../../../../../public/js/manager/events/page1/page1.js"></script>
    <script src="../../../../../public/js/components/navbar.js"></script>
</body>
</html>
