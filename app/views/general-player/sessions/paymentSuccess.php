<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .success-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background-color:rgb(49, 49, 49);
            color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 30px;
            color: #4CAF50;
        }
        
        .success-title {
            color:rgb(255, 255, 255);
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .success-details {
            margin: 30px 0;
            text-align: left;
        }
        
        .success-details p {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        
        .success-details .label {
            font-weight: bold;
        }
        
        .success-button {
            background-color:rgb(86, 87, 86);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .success-button:hover {
            background-color:rgb(67, 67, 67);
        }
        .refund-details {
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    padding: 12px 10px;
    margin: 15px 0;
    border-left: 2px solid #555;
  }
  
  .refund-details ul {
    margin: 0;
    padding: 0 0 0 20px;
    color: #d8d6d6;
    font-size: 13px;
    list-style-position: inside;
    text-align: left;
  }
  
  .refund-details li {
    margin-bottom: 8px;
    line-height: 1.4;
  }
  
  .refund-details li:last-child {
    margin-bottom: 0;
  }

    </style>
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    
    <div class="success-container">
        <i class="fas fa-check-circle success-icon"></i>
        <h2 class="success-title">Payment Successful!</h2>
        <p>Your session(s) have been successfully booked.</p>
        
        <div class="success-details">
            
            <p>
                <span class="label">Transaction ID:</span>
                <span><?php echo $data['transaction_id']; ?></span>
            </p>
            <p>
                <span class="label">Amount Paid:</span>
                <span>Rs. <?php echo number_format($data['amount'], 2); ?></span>
            </p>
            <p>
                <span class="label">Date:</span>
                <span><?php echo date('F j, Y, g:i a'); ?></span>
            </p>
        </div>
        <div class="refund-details">
                <ul>
                    <li>For cancellations, a full refund is available if cancelled more than 48 hours before the session; otherwise, 60% refund applies.</li>
                    <li>Refunds can be collected at the Grand Park Arena office during working hours.</li>
                </ul>
            </div>
        <br>
            <?php if (isset($data['email_sent']) && $data['email_sent']): ?>
                A confirmation has been sent to your email. </br>
            <?php endif; ?>
            You can view your booked sessions in your account.
        </p>
        
        <a href="<?php echo URLROOT; ?>/playerSessions" class="success-button">View Sessions</a>
    </div>
    
    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
</body>
</html>