<?php
class MailHelper {
    public static function sendOrderConfirmationEmail($userId, $orderId, $totalAmount, $items) {
        // Get user details
        $db = new Database;
        $db->query('SELECT u.email, p.firstName, p.lastName FROM users u JOIN player p ON u.userId = p.playerId WHERE u.userId = :userId');
        $db->bind(':userId', $userId);
        $user = $db->single();
        
        if (!$user) {
            error_log('User not found for email notification');
            return false;
        }
        
        // Set up PHPMailer
        require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
        require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
        require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';

        require_once APPROOT . '/config/emailConfig.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST; // Use SMTP config from emailConfig.php
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME; // Use SMTP config from emailConfig.php
            $mail->Password = SMTP_PASSWORD; // Use SMTP config from emailConfig.php
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT; // Use SMTP config from emailConfig.php
            
            // Recipients
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($user->email, $user->firstName . ' ' . $user->lastName);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'GPA Academy Store - Order Confirmation #' . $orderId;
            
            // Email body
            $body = "<html><body>";
            $body .= "<h2>Order Confirmation</h2>";
            $body .= "<p>Dear " . htmlspecialchars($user->firstName) . " " . htmlspecialchars($user->lastName) . ",</p>";
            $body .= "<p>Thank you for your order. Your order has been received and is being processed.</p>";
            $body .= "<p><strong>Order ID:</strong> " . htmlspecialchars($orderId) . "</p>";
            $body .= "<p><strong>Order Date:</strong> " . date('F j, Y, g:i a') . "</p>";
            $body .= "<p><strong>Order Total:</strong> Rs. " . number_format($totalAmount, 2) . "</p>";
            
            $body .= "<h3>Order Details:</h3>";
            $body .= "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
            $body .= "<tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th></tr>";
            
            foreach ($items as $item) {
                $body .= "<tr>";
                $body .= "<td>" . htmlspecialchars($item->name) . "</td>";
                $body .= "<td>" . htmlspecialchars($item->quantity) . "</td>";
                $body .= "<td>Rs. " . number_format($item->price, 2) . "</td>";
                $body .= "<td>Rs. " . number_format($item->quantity * $item->price, 2) . "</td>";
                $body .= "</tr>";
            }
            
            $body .= "</table>";
            $body .= "<p>If you have any questions about your order, please contact our support team.</p>";
            $body .= "<p>Thank you for shopping with GPA Academy Store!</p>";
            $body .= "</body></html>";
            
            $mail->Body = $body;
            
            $mail->send();
            error_log('Order confirmation email sent to ' . $user->email);
            return true;
        } catch (Exception $e) {
            error_log('Error sending email: ' . $mail->ErrorInfo);
            return false;
        }
    }

    public static function sendApprovalNotificationEmail($email, $firstName, $lastName, $status) {
        // Set up PHPMailer
        require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
        require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
        require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';

        require_once APPROOT . '/config/emailConfig.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;

            // Recipients
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($email, $firstName . ' ' . $lastName);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Academy Player Request ' . ucfirst($status);

            $body = "<html><body>";
            $body .= "<h2>Academy Player Request " . ucfirst($status) . "</h2>";
            $body .= "<p>Dear " . htmlspecialchars($firstName) . " " . htmlspecialchars($lastName) . ",</p>";

            if ($status === 'approved') {
                $body .= "<p>Congratulations! Your academy player request has been approved.</p>";
                $body .= "<p>You can now log in and access the academy features.</p>";
            } elseif ($status === 'declined') {
                $body .= "<p>We regret to inform you that your academy player request has been declined.</p>";
                $body .= "<p>If you have any questions, please contact our support team.</p>";
            } else {
                $body .= "<p>Your academy player request status has been updated to: " . htmlspecialchars($status) . ".</p>";
            }

            $body .= "<p>Thank you for your interest in our academy.</p>";
            $body .= "</body></html>";

            $mail->Body = $body;

            $mail->send();
            error_log('Approval notification email sent to ' . $email);
            return true;
        } catch (Exception $e) {
            error_log('Error sending approval notification email: ' . $mail->ErrorInfo);
            return false;
        }
    }
}

