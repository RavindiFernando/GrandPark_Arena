<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="../../../../public/css/admin/academy/page2.css">
    <link rel="stylesheet" href="../../../components/buttons/buttons.css">

    <link rel="stylesheet" href="../../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="../../../../../public/css/components/navbar.css"/>
    <link rel="stylesheet" href="../../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<!-- <script>
        localStorage.setItem('userRole', 'admin'); 
    </script>  -->
    <div id="navbar-container"></div>
    <div class="navbar">
        <h1 class="text1">BOOKINGS</h1>
    </div>
    <div class="tabs">
        <button class="tab active" id="request-tab">Request to be Academy Player</button>
        
    </div>
    <div class="tab-contents">
        <div id="request-content" class="tab-content active-content">
            <!-- Request Booking content -->
            <form id="booking-form">
                <div class="booking-table">
                    <div class="table-header">
                        <span id="wspan01">First Name</span>
                        <span id="wspan02">Last Name</span>
                        <span id="wspan03">DOB</span>
                        <span id="wspan04">Gender</span>
                        <span id="wspan1">Contact NO</span>
                        <span id="wspan2">Parent Name</span>
                        <span id="wspan3">Medical issue</span>
                        <span id="wspan4">Age Category</span>
                        <span id="wspan5">Action</span>
                    </div>
                    
                    <div class="table-row">
                        <span id='k1'>kavindu</span>
                        
                        <span id='k2'>Navod</span>
                        <span id='k3'>2001/05/08</span>
                        <span id='k4'>Male</span>
                        <span id='k5'>0772972731</span>
                        <span id='k6'>Saman</span>
                        <span id='k6'>coughf</span>
                        <span id='k6'>25</span>

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            <br>
                            <div class="button-container decline-button">Decline</div>
                        </div>

                        
                    </div>

                    <div class="table-row">
                        <span id='k1'>Samaru</span>
                        
                        <span id='k2'>Sahas</span>
                        <span id='k3'>2001/03/06</span>
                        <span id='k4'>Male</span>
                        <span id='k5'>0716721718</span>
                        <span id='k6'>waruna</span>
                        <span id='k6'>cough</span>
                        <span id='k6'>30</span>

                        

                        <div class="action-buttons">
                            <div class="button-container accept-button">Accept</div>
                            <br>
                            <div class="button-container decline-button">Decline</div>
                        </div>

                        

                </span>
                    </div>
                </div>
            </form>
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

    <script src="../../../../public/js/admin/academy/page2.js"></script>
    <script src="../../../../public/js/components/navbar.js"></script>
</body>
</html>
