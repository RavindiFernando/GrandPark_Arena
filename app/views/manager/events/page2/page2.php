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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css"/>
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'manager'); 
    </script> 
    <div class="navbar">
        <h3 class="text1" >PREPAID BOOKING CANCELLATIONS</h3>
    </div>
    
    <div class="tabs">
        <!--<button class="tab active" id="request-tab" onclick="showContent('request')">Request Booking</button>
        <button class="tab" id="previous-tab" onclick="showContent('previous')">Previous Bookings</button>-->
    </div>
    
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content goes here -->
            <form id="booking-form">
                <div class="booking-table">
                    
                    <div class="table-header">
                        <span id="span01">Name</span>
                        <span id="span02">Type</span>
                        <span id="span1">Date</span>
                        <span id="span2">Time</span>
                        <span id="span2">Amount</span>
                    </div>


                    <div class="table-row">
                        <span>kavindu navod</span>
                        <span>Playing Games</span>
                        <span>26/07 (Mon)</span>
                        <span>3:00pm - 4:00pm</span>
                        <span>10000</span>
                       <!-- <div class="action-buttons">
                        <div class="button-container" id="button-container2">
                <div class="button-data" data-text="Refund" data-variant="alt"> </div>
                        </div>-->
            </div> 
                        <span>
                            

                </span>

                    
                    
                    
                
                </div>
            </form>
        </div>
        
    </div>
   
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="./GPA-FrontEnd/public/js/manager/events/page2/ page2.js"></script>
</body>
</html>
