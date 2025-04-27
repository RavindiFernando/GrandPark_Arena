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
        background-color: #2d2d2d; /* Red background */
        color: white; /* White text */
        padding: 8px 15px;
        margin-top: 20px;
        border: none; /* Remove border for cleaner look */
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        transition: background-color 0.3s, box-shadow 0.3s;
        align-items: center;
    }
    
    /* Hover state - slightly darker red */
    .request1:hover {
        background-color: #cc0000; /* Darker red on hover */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4);
    }
    
    /* Active/pressed state */
    .request1:active {
        background-color: #b30000; /* Even darker red when clicked */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }


/* calander css*/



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





    /* Style form inputs and selects with black background */
    .form-group input, 
    .form-group select,
    .time-selects select {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #333; /* Dark border */
        border-radius: 5px;
        box-sizing: border-box;
        background-color: #000000; /* Black background */
        color: white; /* White text */
    }
    
    /* Style input focus state */
    .form-group input:focus, 
    .form-group select:focus,
    .time-selects select:focus {
        outline: none;
        border-color: #555; /* Slightly lighter border on focus */
        box-shadow: 0 0 3px rgba(85, 85, 85, 0.5);
    }
    
    /* Style select dropdown options */
    .form-group select option,
    .time-selects select option {
        background-color: #000000; /* Black background */
        color: white; /* White text */
    }
    
    /* Style placeholders */
    .form-group input::placeholder {
        color: #aaa; /* Light gray placeholder text */
    }
    
    /* Style the date input specifically */
    #date {
        background-color: #000000; /* Black background */
        color: white; /* White text */
        border: 1px solid #333;
    }
    
    /* Style the time selects specifically */
    #time-from, #time-to {
        background-color: #000000; /* Black background */
        color: white; /* White text */
        border: 1px solid #333;
    }
    
    /* Style the contact input specifically */
    #contact {
        background-color: #000000; /* Black background */
        color: white; /* White text */
        border: 1px solid #333;
    }
    
    /* Style the event-type input specifically */
    #event-type {
        background-color: #000000; /* Black background */
        color: white; /* White text */
        border: 1px solid #333;
    }



        /* Make the calendar icon in the date field white */
        input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); /* This inverts the color, making it white */
    }
    
    /* For Firefox */
    input[type="date"]::-moz-calendar-picker-indicator {
        filter: invert(1);
    }
    
    /* For other browsers */
    input[type="date"]::-ms-calendar-picker-indicator {
        filter: invert(1);
    }



    /* Make the calendar icon in the date field white */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); /* This inverts the color, making it white */
    }
    
    /* For Firefox */
    input[type="date"]::-moz-calendar-picker-indicator {
        filter: invert(1);
    }
    
    /* For other browsers */
    input[type="date"]::-ms-calendar-picker-indicator {
        filter: invert(1);
    }
    
    /* Ensure input fields remain black even after being filled */
    .form-group input:-webkit-autofill,
    .form-group input:-webkit-autofill:hover, 
    .form-group input:-webkit-autofill:focus,
    .form-group input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px black inset !important;
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }
    
    /* Additional styles to ensure inputs remain black */
    .form-group input,
    .form-group select,
    .time-selects select {
        background-color: #000000 !important;
        color: white !important;
    }
    
    /* Ensure focus state also maintains black background */
    .form-group input:focus,
    .form-group select:focus,
    .time-selects select:focus {
        background-color: #000000 !important;
        color: white !important;
    }
    
    /* Ensure filled state also maintains black background */
    .form-group input:not(:placeholder-shown),
    .form-group select:not([value=""]) {
        background-color: #000000 !important;
        color: white !important;
    }

        /* Add this to your existing styles */
    
        .calendar-grid .calendar-day {
        font-size: 16px; /* Larger font size */
        width: 40px; /* Larger width */
        height: 35px; /* Larger height */
        line-height: 40px; /* Match height for vertical centering */
    }


    .venue-select-container {
        text-align: center;
        margin: 30px 0;
        padding-left: 10%;
    }
    
    /* Style the venue select element */
    #venue-select {
        display: inline-block;
        padding: 10px 20px;
        background-color: #2e2e2e; /* Dark gray background as requested */
        color: white; /* White text as requested */
        font-weight: bold;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        
        
    }
    #main-footer {
        bottom: 0;
        width: 100%;
    }


        /* Rate Information Styling */
        .rate-information {
        display: flex;
        justify-content: center;
        margin: 20px auto;
        max-width: 600px;
    }
    
/* Modify the rate-card class to ensure it fills the container */
.rate-card {
    background-color: #2e2e2e;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    width: 100%; /* This ensures it takes full width of parent */
    overflow: hidden;
    transition: transform 0.3s ease;
    min-width: 400px; /* Add minimum width to ensure it's not too narrow */
    height: 18vh; /* Reduced from 25vh to 18vh */
}

    
    .rate-card:hover {
        transform: translateY(-5px);
    }
    
    .rate-header {
    background-color: #222;
    color: white;
    padding: 10px; /* Reduced from 15px */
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
    padding: 10px; /* Reduced from 15px */
}
    
    .rate-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0; /* Reduced from 12px */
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
    
    /* Responsive adjustments */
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

        /* Rate Information Styling */
/* Modify the rate-information class to increase width */
.rate-information {
    display: flex;
    justify-content: center;
    margin: -10px auto 20px; /* Keep existing margin */
    max-width: 500px; /* Increase from 600px to 800px */
    margin-top: -15.5%;
    margin-left: 60%;
}

/* Modify the rate-card class to ensure it fills the container */
.rate-card {
    background-color: #2e2e2e;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    width: 50%; /* This ensures it takes full width of parent */
    overflow: hidden;
    transition: transform 0.3s ease;
    min-width: 400px; /* Add minimum width to ensure it's not too narrow */
    height: 20vh;
}

/* Add these styles to reduce font sizes in the rate card */
.rate-header h3 {
    margin: 0;
    font-size: 16px; /* Reduced from 18px */
    display: inline-block;
}

.time {
    font-size: 14px; /* Reduced from 16px */
    font-weight: bold;
    color: white;
}

.day-label {
    font-size: 11px; /* Reduced from 12px */
    color: #aaa;
    margin-top: 3px;
}

.price {
    font-size: 16px; /* Reduced from 18px */
    font-weight: bold;
    color: white;
}

.per-hour {
    font-size: 10px; /* Reduced from 12px */
    color: #aaa;
    font-weight: normal;
}


        /* ... existing styles ... */
    
/* Add this to your existing styles section */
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

/* When tooltip is below the date, flip the arrow */
.booking-tooltip.below::after {
    bottom: auto;
    top: -5px;
    border-top: none;
    border-bottom: 5px solid rgba(0, 0, 0, 0.8);
}

.booking-form {
        margin-top: 30px; /* Reduced from 20px */
        padding: 20px; /* Add compact padding */
    }
    
    .booking-form h2 {
        margin-top: 0;
        margin-bottom: 10px; /* Reduced heading margin */
        font-size: 18px; /* Slightly smaller heading */
    }
    
    /* Make form groups more compact */
    .form-group {
        margin-bottom: 10px; /* Reduced from default */
    }
    
    /* Reduce input field heights */
    .form-group input, 
    .form-group select,
    .time-selects select {
        padding: 6px 10px; /* Reduced padding */
        font-size: 13px; /* Slightly smaller font */
        height: 32px; /* Explicitly set height */
    }
    
    /* Reduce space between label and input */
    .form-group label {
        margin-bottom: 3px;
        display: inline-block;
        font-size: 13px; /* Smaller label text */
    }
    
    /* Make the time selects more compact */
    .time-selects {
        display: flex;
        gap: 5px; /* Reduced gap between selects */
    }
    
    /* Reduce space after time group */
    .form-group.time-group {
        margin-bottom: 10px;
    }
    
    /* Reduce space between time label and selects */
    .form-group.time-group label {
        margin-bottom: 3px;
    }
    
    /* Make error messages more compact */
    .error-message {
        margin-bottom: 5px;
        padding: 0px;
        font-size: 13px;
    }
    
    /* Make the submit button smaller */
    .request1 {
        padding: 6px 12px;
        margin-top: 10px; /* Reduced from 20px */
        font-size: 13px;
    }
    
    /* Remove any extra <br> tags that might be adding space */
    .form-group br {
        display: none;
    }

    /* Add this to your existing <style> section */

/* Regulations Information Styling */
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
    color: #ff4d4d; /* Red color for icons */
}

.regulation-text {
    flex: 1;
}

.regulation-text span {
    font-size: 12px;
    line-height: 1.4;
    color: grey; /* Red color for text */
}

/* Make the second regulation item's icon yellow */
.regulation-item:nth-child(2) .regulation-icon {
    color: #ffcc00; /* Yellow color */
}

.regulation-item:nth-child(2) .regulation-text span {
    color: grey; /* Yellow color */
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .regulations-information {
        padding: 0 15px;
    }
    
    .regulation-text span {
        font-size: 13px;
    }
}




</style>
<!-- hello-->
<?php include APPROOT. '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script>
-->


    </div>
    <div class="calendar">
    <div class="booking-container">
        <!-- Include the calendar component -->
        
            <?php include APPROOT.'/views/components/calendar.php'; ?>

        <!-- Booking Details -->
         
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

    <!-- Add this after the closing </div> of the booking-form-container -->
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
                    <span>Red dates has already booked time Slots & yellow date is completely Preseved. You Cannot Make a Request During These Periods.</span>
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

<!-- yes -->
     

    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/page2.js?v=<?php echo time();?>"></script>
    <!--<script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>-->
   
    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/booking.js?v=<?php echo time();?>"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js?v=<?php echo time();?>"></script>
    

</body>



</html>