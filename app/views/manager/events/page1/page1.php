<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="../../../../../public/css/manager/events/page1/page1.css">
    <link rel="stylesheet" href="../../../components/buttons/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../../public/css/components/buttons.css">
</head>
<body>
    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>
    <div class="tabs">
        <button class="tab active" id="request-tab" onclick="showContent('request')">Request Booking</button>
        <button class="tab" id="previous-tab" onclick="showContent('previous')">Previous Bookings</button>
    </div>
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content goes here -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                        <span id="wspan01">Name</span>
                        <span id="wspan02">Booking Event Type</span>
                        <span id="wspan1">Date</span>
                        <span id="wspan2">Time</span>
                        <span id="wspan3">Action</span>
                    </div>
                    <div class="table-row">
                        <span>kavindu</span>
                        <span>Playing Games</span>
                        <span>26/07 (Mon)</span>
                        <span>3:00pm - 4:00pm</span>
                        <!--
                        <div class="action-buttons">
                            <button type="button" class="accept-button">Accept</button>
                            <button type="button" class="decline-button">Decline</button>
                        </div>
                        <span>
-->   
<div class="action-buttons">
<div class="button-container" id="button-container2">
                <div class="button-data" data-text="accept" data-variant="primary"> </div>
                
            </div> 
            <br>
        <div class="button-container" id="button-container3">
                <div class="button-data" data-text="declene" data-variant="secondary"> </div>
        </div>             
            </div>
                        <div class="input-group">
                            <!--<input type="number" class="amount-input" id="input1" required>-->
                            <!--<button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>-->
                        </div>
                        <div class="output1"></div>
                        <button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>
                    </div>
                    
                </span>
                <div class="table-row">
                        <span>kavindu</span>
                        <span>Playing Games</span>
                        <span>26/07 (Mon)</span>
                        <span>3:00pm - 4:00pm</span>
                        <!--
                        <div class="action-buttons">
                            <button type="button" class="accept-button">Accept</button>
                            <button type="button" class="decline-button">Decline</button>
                        </div>
                        <span>
-->   
<div class="action-buttons">
<div class="button-container" id="button-container2">
                <div class="button-data" data-text="accept" data-variant="primary"> </div>
                
            </div> 
            <br>
        <div class="button-container" id="button-container3">
                <div class="button-data" data-text="declene" data-variant="secondary"> </div>
        </div>             
            </div>
                        <div class="input-group">
                            <!--<input type="number" class="amount-input" id="input1" required>-->
                            <!--<button type="button" class="accept-button1" onclick="validateRow(this)">Set</button>-->
                        </div>
                        <div class="output1"></div>
                        <button type="button" class="edit-button" style="display: none;" onclick="editRow(this)">Edit</button>
                    </div>
                    
                </span>
                    
                     
                
                </div>
            </form>
        </div>
        <div id="previous-content" class="tab-content">
            <!-- Previous Bookings content goes here -->
            <div class="booking-table">
                <div class="table-header">
                    <span id="span01">Name</span>
                    <span id="span02">Booking Event Type</span>
                    <span id="span1">Date</span>
                    <span id="span2">Time</span>
                    <span id="span3">Amount Paid</span>
                </div>
                <div class="table-row">
                    <span>kavindu</span>
                    <span>Playing Games</span>
                    <span>26/14 (Mon)</span>
                    <span>3:00pm - 4:00pm</span>
                    <div class="action-buttons">
                        <button type="button" class="accept-button">Accept</button>
                        <button type="button" class="decline-button">Decline</button>
                    </div>
                    <span>25000</span>
                </div>
            </div>
        </div>
    </div>

    <script src="../../../../../public/js/manager/events/page1/page1.js"></script>
    <script type="module" src="../../../../../public/js/components/buttons.js"></script>
</body>
</html>
