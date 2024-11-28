<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Net Booking Confirmation</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/netBookingConfirmation.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'coach'); 
    </script> -->

    
    <div class="confirmation-container">
        <div class="confirmation-header">
            <div class="date-booked">Date Booked: 24 Jun 2024</div>
            <div class="confirmation-message">
            <i class="fas fa-check-circle" style="color: green;"></i> Booking Confirmed!
            </div>
            <div class="confirmation-text">Thank you for your booking!<br>Your session(s) have been successfully reserved.</div>
            <div class="booking-id">PC000033</div>
        </div>

        <div class="booking-details">
            <div class="session">
                <div class="session-info">
                    <span class="session-date">Sunday, 11 Aug 24</span>
                    <span class="session-time">10:00 - 11:00</span>
                    <span class="session-location">Net A</span>
                    <span class="session-coach">Vajira Sampath</span>
                    <span class="session-price">Rs. 1500.00</span>
                </div>
                <hr>
                <div class="session-info">
                    <span class="session-date">Sunday, 06 Jul 24</span>
                    <span class="session-time">10:00 - 11:00</span>
                    <span class="session-location">Net A </span>
                    <span class="session-coach">Vajira Sampath</span>
                    <span class="session-price">Rs. 1500.00</span>
                </div>
            </div>
        </div>

        <div class="payment-summary">
            <div class="amount-row"><span>Total Amount :</span> <span>Rs. 6000.00</span></div>
            <div class="amount-row"><span>Amount Paid :</span> <span>Rs. 3000.00</span></div>
            <div class="amount-row"><span>Remaining Balance :</span> <span>Rs. 3000.00</span></div>
        </div>

        <div class="policies">
            <ul>
                <li>You can pay the remaining balance on the day of your session with the office, or pay online before the session.</li>
                <li>Cancellation Policies:
                    <ul>
                        <li>a. To receive a full refund, cancellations must be made at least 2 days in advance. Cancellations made less than 2 days before the session will incur a 20% deduction.</li>
                        <li>b. After canceling, you will need to book a new session. Please note that the original payment cannot be transferred to a new session, and you will need to make a new payment to secure your rescheduled session.</li>
                    </ul>
                </li>
            </ul>
        </div>

        <button class="view-sessions-button">View Your Sessions</button>
    </div>
    
<?php include APPROOT . '/views/components/footer.php'; ?>
</body>
</html>
