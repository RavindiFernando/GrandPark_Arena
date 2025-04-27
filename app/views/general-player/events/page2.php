<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page2/style.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page2/booking.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time();?>">
    <title>Booking Event Form</title>
</head>
<body>
<style>
    #main-footer {
    
    bottom: 0;
    width: 100%;
    
}

.error-message {
    color: red;
    font-weight: bold;
    margin-bottom: 10px;
    padding: 1px;
    background-color: #1a1a1a;
    
    border-radius: 5px;
}

.request1 {
        background-color: #2d2d2d; 
        color: white; 
        padding: 8px 15px;
        margin-top: 20px;
        border: none; 
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        transition: background-color 0.3s, box-shadow 0.3s;
        align-items: center;
    }
    
    
    .request1:hover {
        background-color: #cc0000; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4);
    }
    
    
    .request1:active {
        background-color: #b30000; 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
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

.restricted-date {
    background-color: rgba(255, 255, 0, 0.2) !important;
    pointer-events: none !important;
    color: #999 !important;
    cursor: not-allowed !important;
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





    
    .form-group input, 
    .form-group select,
    .time-selects select {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #333; 
        border-radius: 5px;
        box-sizing: border-box;
        background-color: #000000; 
        color: white; 
    }
    
   
    .form-group input:focus, 
    .form-group select:focus,
    .time-selects select:focus {
        outline: none;
        border-color: #555; 
        box-shadow: 0 0 3px rgba(85, 85, 85, 0.5);
    }
    
   
    .form-group select option,
    .time-selects select option {
        background-color: #000000; 
        color: white; 
    }
    
    .form-group input::placeholder {
        color: #aaa; 
    }
    
   
    #date {
        background-color: #000000; 
        color: white;
        border: 1px solid #333;
    }
    
   
    #time-from, #time-to {
        background-color: #000000; 
        color: white; 
        border: 1px solid #333;
    }
    
  
    #contact {
        background-color: #000000;
        color: white; 
        border: 1px solid #333;
    }
    
    
    #event-type {
        background-color: #000000; 
        color: white; 
        border: 1px solid #333;
    }



      
        input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); 
    }
    
    input[type="date"]::-moz-calendar-picker-indicator {
        filter: invert(1);
    }
    
    
    input[type="date"]::-ms-calendar-picker-indicator {
        filter: invert(1);
    }



   
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); 
    }
    
  
    input[type="date"]::-moz-calendar-picker-indicator {
        filter: invert(1);
    }
    
    
    input[type="date"]::-ms-calendar-picker-indicator {
        filter: invert(1);
    }
    
    
    .form-group input:-webkit-autofill,
    .form-group input:-webkit-autofill:hover, 
    .form-group input:-webkit-autofill:focus,
    .form-group input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px black inset !important;
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }
    
 
    .form-group input,
    .form-group select,
    .time-selects select {
        background-color: #000000 !important;
        color: white !important;
    }
    
   
    .form-group input:focus,
    .form-group select:focus,
    .time-selects select:focus {
        background-color: #000000 !important;
        color: white !important;
    }
    
   
    .form-group input:not(:placeholder-shown),
    .form-group select:not([value=""]) {
        background-color: #000000 !important;
        color: white !important;
    }

        
    
        .calendar-grid .calendar-day {
        font-size: 16px; 
        width: 40px; 
        height: 35px; 
        line-height: 40px; 
    }


    .venue-select-container {
        text-align: center;
        margin: 30px 0;
        padding-left: 10%;
    }
    
    
    #venue-select {
        display: inline-block;
        padding: 10px 20px;
        background-color: #2e2e2e; 
        color: white; 
        font-weight: bold;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        
        
    }
    #main-footer {
        bottom: 0;
        width: 100%;
    }


        
        .rate-information {
        display: flex;
        justify-content: center;
        margin: 20px auto;
        max-width: 600px;
    }
    

.rate-card {
    background-color: #2e2e2e;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    width: 100%; 
    overflow: hidden;
    transition: transform 0.3s ease;
    min-width: 400px;
    height: 18vh;
}

    
    .rate-card:hover {
        transform: translateY(-5px);
    }
    
    .rate-header {
    background-color: #222;
    color: white;
    padding: 10px; 
    text-align: center;
    border-bottom: 1px solid #444;
}
    
    .rate-header i {
        margin-right: 10px;
        color: #f8f8f8;
    }
    
    .rate-header h3 {
        margin: 0;
        font-size: 18px;
        display: inline-block;
    }
    
    .rate-details {
    padding: 10px;
}
    
    .rate-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0; 
    border-bottom: 1px solid #444;
}
    
    .rate-item:last-child {
        border-bottom: none;
    }
    
    .time-range {
        display: flex;
        flex-direction: column;
    }
    
    .time {
        font-size: 16px;
        font-weight: bold;
        color: white;
    }
    
    .day-label {
        font-size: 12px;
        color: #aaa;
        margin-top: 4px;
    }
    
    .price {
        font-size: 18px;
        font-weight: bold;
        color: white;
    }
    
    .per-hour {
        font-size: 12px;
        color: #aaa;
        font-weight: normal;
    }
    
   
    @media (max-width: 768px) {
        .rate-information {
            padding: 0 15px;
        }
        
        .time {
            font-size: 14px;
        }
        
        .price {
            font-size: 16px;
        }
    }

        
.rate-information {
    display: flex;
    justify-content: center;
    margin: -10px auto 20px; 
    max-width: 500px; 
    margin-top: -15.5%;
    margin-left: 60%;
}


.rate-card {
    background-color: #2e2e2e;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    width: 50%; 
    overflow: hidden;
    transition: transform 0.3s ease;
    min-width: 400px; 
    height: 20vh;
}


.rate-header h3 {
    margin: 0;
    font-size: 16px; 
    display: inline-block;
}

.time {
    font-size: 14px; 
    font-weight: bold;
    color: white;
}

.day-label {
    font-size: 11px; 
    color: #aaa;
    margin-top: 3px;
}

.price {
    font-size: 16px; 
    font-weight: bold;
    color: white;
}

.per-hour {
    font-size: 10px; 
    color: #aaa;
    font-weight: normal;
}


      
.booking-tooltip::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 10px;
    width: 0;
    height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 5px solid rgba(0, 0, 0, 0.8);
}


.booking-tooltip.below::after {
    bottom: auto;
    top: -5px;
    border-top: none;
    border-bottom: 5px solid rgba(0, 0, 0, 0.8);
}

.booking-form {
        margin-top: 30px; 
        padding: 20px; 
    }
    
    .booking-form h2 {
        margin-top: 0;
        margin-bottom: 10px;
        font-size: 18px; 
    }
    
    
    .form-group {
        margin-bottom: 10px; 
    }
    
   
    .form-group input, 
    .form-group select,
    .time-selects select {
        padding: 6px 10px;
        font-size: 13px; 
        height: 32px; 
    }
    
  
    .form-group label {
        margin-bottom: 3px;
        display: inline-block;
        font-size: 13px;
    }
    
    
    .time-selects {
        display: flex;
        gap: 5px; 
    }
    
  
    .form-group.time-group {
        margin-bottom: 10px;
    }
    
    
    .form-group.time-group label {
        margin-bottom: 3px;
    }
    
    
    .error-message {
        margin-bottom: 5px;
        padding: 0px;
        font-size: 13px;
    }
    
 
    .request1 {
        padding: 6px 12px;
        margin-top: 10px; 
        font-size: 13px;
    }
    
    
    .form-group br {
        display: none;
    }

   


.regulations-information {
    display: flex;
    justify-content: center;
    margin: 30px auto;
    max-width: 600px;
   
}

.regulations-card {
    background-color: #2e2e2e;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    width: 85%;
    overflow: hidden;
    transition: transform 0.3s ease;
    min-width: 400px;
    margin-left:-100% ;
    margin-top: -37%;
    
    
}

.regulations-card:hover {
    transform: translateY(-5px);
}

.regulations-header {
    background-color: #222;
    color: white;
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #444;
}

.regulations-header i {
    margin-right: 10px;
    color: #f8f8f8;
}

.regulations-header h3 {
    margin: 0;
    font-size: 18px;
    display: inline-block;
}

.regulations-details {
    padding: 15px;
}

.regulation-item {
    display: flex;
    align-items: center;
    padding: 8px 0;
    
}

.regulation-item:last-child {
    border-bottom: none;
}

.regulation-icon {
    margin-right: 15px;
    font-size: 18px;
    color: #ff4d4d; 
}

.regulation-text {
    flex: 1;
}

.regulation-text span {
    font-size: 12px;
    line-height: 1.4;
    color: grey; 
}


.regulation-item:nth-child(2) .regulation-icon {
    color: #ffcc00; 
}

.regulation-item:nth-child(2) .regulation-text span {
    color: grey;
}


@media (max-width: 768px) {
    .regulations-information {
        padding: 0 15px;
    }
    
    .regulation-text span {
        font-size: 13px;
    }
}




</style>

<?php include APPROOT. '/views/components/navbar.php'; ?>



    </div>
    <div class="calendar">
    <div class="booking-container">
       
        
            <?php include APPROOT.'/views/components/calendar.php'; ?>

     
         
        <div class="booking-details-section" style="visibility: hidden;">
            
        <ul id="booking-details-list" style="display: none;"></ul>
            <div class="total-price">
 
            </div>

        </div>
    </div>
    </div>


    

    
    

    <div class="booking-form-container">
        <div class="booking-form">
            <h2>Request for Outdoor Reservations</h2>

                   

            <form id="booking-form" action="<?php echo URLROOT;?>/EventController/bookEvent" method="POST">
    <div class="form-group">
        <label for="event-type">Type Of The Event</label>
        <input type="text" id="event-type" placeholder="Type of The event" name="event_type" value="<?php echo isset($data['event_type']) ? $data['event_type'] : ''; ?>" required>
    </div>
    <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="<?php echo isset($data['date']) ? $data['date'] : ''; ?>" required>
        <div class="error-message">
            <p><?php echo isset($data['date_err']) ? $data['date_err'] : ''; ?></p>
        </div>
    </div>
    <br>
    <div class="form-group time-group">
        <label for="time-from">Time *</label>
        <div class="time-selects">
            <select id="time-from" name="time_from" required>
                <option value="" disabled <?php echo !isset($data['time_from']) ? 'selected' : ''; ?>>From</option> 
                <option value="08:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '08:00') ? 'selected' : ''; ?>>8.00 </option>
                <option value="09:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '09:00') ? 'selected' : ''; ?>>9.00</option>
                <option value="10:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '10:00') ? 'selected' : ''; ?>>10.00</option>
                <option value="11:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '11:00') ? 'selected' : ''; ?>>11.00</option>
                <option value="12:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '12:00') ? 'selected' : ''; ?>>12.00</option>
                <option value="13:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '13:00') ? 'selected' : ''; ?>>13.00</option>
                <option value="14:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '14:00') ? 'selected' : ''; ?>>14.00</option>
                <option value="15:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '15:00') ? 'selected' : ''; ?>>15.00</option>
                <option value="16:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '16:00') ? 'selected' : ''; ?>>16.00</option>
                <option value="17:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '17:00') ? 'selected' : ''; ?>>17.00</option>
                <option value="18:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '18:00') ? 'selected' : ''; ?>>18.00</option>
                <option value="19:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '19:00') ? 'selected' : ''; ?>>19.00</option>
                <option value="20:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '20:00') ? 'selected' : ''; ?>>20.00</option>
                <option value="21:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '21:00') ? 'selected' : ''; ?>>21.00</option>
                <option value="22:00" <?php echo (isset($data['time_from']) && $data['time_from'] == '22:00') ? 'selected' : ''; ?>>22.00</option>
            </select>
            <select id="time-to" name="time_to" required>
                <option value="" disabled <?php echo !isset($data['time_to']) ? 'selected' : ''; ?>>To</option> 
                <option value="08:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '08:00') ? 'selected' : ''; ?>>8.00 </option>
                <option value="09:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '09:00') ? 'selected' : ''; ?>>9.00</option>
                <option value="10:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '10:00') ? 'selected' : ''; ?>>10.00</option>
                <option value="11:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '11:00') ? 'selected' : ''; ?>>11.00</option>
                <option value="12:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '12:00') ? 'selected' : ''; ?>>12.00</option>
                <option value="13:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '13:00') ? 'selected' : ''; ?>>13.00</option>
                <option value="14:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '14:00') ? 'selected' : ''; ?>>14.00</option>
                <option value="15:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '15:00') ? 'selected' : ''; ?>>15.00</option>
                <option value="16:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '16:00') ? 'selected' : ''; ?>>16.00</option>
                <option value="17:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '17:00') ? 'selected' : ''; ?>>17.00</option>
                <option value="18:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '18:00') ? 'selected' : ''; ?>>18.00</option>
                <option value="19:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '19:00') ? 'selected' : ''; ?>>19.00</option>
                <option value="20:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '20:00') ? 'selected' : ''; ?>>20.00</option>
                <option value="21:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '21:00') ? 'selected' : ''; ?>>21.00</option>
                <option value="22:00" <?php echo (isset($data['time_to']) && $data['time_to'] == '22:00') ? 'selected' : ''; ?>>22.00</option>
            </select>
        </div>
        <div class="error-message">
            <p><?php echo isset($data['time_err']) ? $data['time_err'] : ''; ?></p>
            <p><?php echo isset($data['timeslot_err']) ? $data['timeslot_err'] : ''; ?></p>
        </div>
    </div>
    
    <div class="form-group">
        <label for="contact">Contact no</label>
        <input type="tel" id="contact" placeholder="Contact No" name="contact" maxlength="10" value="<?php echo isset($data['contact']) ? $data['contact'] : ''; ?>" required>
        <div class="error-message">
            <p><?php echo isset($data['contact_err']) ? $data['contact_err'] : ''; ?></p>
        </div>
    </div>
    <div class="form-group">
        <div class="error-message">
            <p><?php echo isset($data['all_err']) ? $data['all_err'] : ''; ?></p>
            <p><?php echo isset($data['book_err']) ? $data['book_err'] : ''; ?></p>
        </div>
    </div>

    <button type="submit" name="submit" class="request1">Send Request</button>
</form>



        </div>
    </div>

    <div class="rate-information">
    <div class="rate-card">
        <div class="rate-header">
            <i class="fas fa-clock"></i>
            <h3>Hourly Rates For The Outdoor Space</h3>
        </div>
        <div class="rate-details">
            <div class="rate-item">
                <div class="time-range">
                    <span class="time">8:00 AM - 6:00 PM</span>
                    <span class="day-label">Day Rate</span>
                </div>
                <div class="price">Rs. <?= number_format($data['normalRate'] ?? 1000) ?><span class="per-hour">/hour</span></div>
            </div>
            <div class="rate-item">
                <div class="time-range">
                    <span class="time">6:00 PM - 10:00 PM</span>
                    <span class="day-label">Evening Rate</span>
                </div>
                <div class="price">Rs. <?= number_format($data['executiveRate'] ?? 2000) ?><span class="per-hour">/hour</span></div>
            </div>
        </div>
    </div>
</div>

    
<div class="regulations-information">
    <div class="regulations-card">
        <div class="regulations-header">
            <i class="fas fa-exclamation-circle"></i>
            <h3>Terms & Conditions</h3>
        </div>
        <div class="regulations-details">
            <div class="regulation-item">
                <div class="regulation-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <div class="regulation-text">
                    <span>Red Dates Has already Booked Time Slots & Yellow Date Is Completely Preseved. You Cannot Make a Request During These Periods.</span>
                </div>
            </div>
            <div class="regulation-item">
                <div class="regulation-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="regulation-text">
                    <span>After Accept the Request You Should Pay Within 2 days Otherwise Automatically Remove Your Request.</span>
                    <br>
                    <span>You Can Only Allocated What You Request No More Given</span>
                    <br>
                </div>
                
            </div>
        </div>
    </div>
</div>


     

    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/page2.js?v=<?php echo time();?>"></script>
   
   
    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/booking.js?v=<?php echo time();?>"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js?v=<?php echo time();?>"></script>
    

</body>



</html>