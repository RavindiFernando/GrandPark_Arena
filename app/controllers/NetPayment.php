<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';
require_once APPROOT .'/config/emailConfig.php';

class NetPayment extends Controller {

    private $netBookingModel;

    public function __construct() {
        $this->netBookingModel = $this->model('M_NetBooking');
    }
    
    public function index() {
        redirect('netBooking');
    }

    public function createCheckoutSession() {
        header('Content-Type: application/json');
        
        $jsonData = file_get_contents('php://input');
        $bookings = json_decode($jsonData, true);

        if (!isset($bookings['bookings']) || empty($bookings['bookings'])) {
            echo json_encode(['success' => false, 'message' => 'No booking data provided']);
            return;
        }

        // Calculate total amount
        $totalAmount = 0;
        foreach ($bookings['bookings'] as $booking) {
            $totalAmount += $booking['totalAmount'];
        }

        // Store booking data in session for later use
        $_SESSION['pending_net_bookings'] = $bookings['bookings'];

        // Initialize Stripe API
        \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'lkr',
                        'unit_amount' => $totalAmount * 100, // Convert to cents
                        'product_data' => [
                            'name' => 'Net Booking',
                            'description' => 'Grand Park Arena | Net Booking'
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'metadata' => [
                    'user_id' => $_SESSION['user_id'],
                    'session_count' => count($bookings['bookings']),
                    'total_amount' => $totalAmount
                ],
                'success_url' => URLROOT . '/netPayment/paymentSuccess?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => URLROOT . '/netBooking',
            ]);

            echo json_encode(['success' => true, 'id' => $session->id, 'url' => $session->url]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function paymentSuccess() {
        if (!isset($_GET['session_id'])) {
            redirect('netBooking');
            return;
        }
        
        try {
            // Initialize Stripe
            \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');
            
            // Retrieve the session from Stripe
            $session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);
            
            if ($session->payment_status === 'paid') {
                // Check if pending bookings exist in session
                if (!isset($_SESSION['pending_net_bookings']) || empty($_SESSION['pending_net_bookings'])) {
/*                     flash('payment_message', 'Your booking session has expired. Please try booking again.', 'alert alert-danger');
 */                    redirect('netBooking');
                    return;
                }
                
                $bookings = $_SESSION['pending_net_bookings'];
                $transactionId = $session->payment_intent;
                
                $successCount = 0;
                $failedBookings = [];
                $skippedBookings = [];
                $totalCount = count($bookings);
                
                // Process each booking independently
                foreach ($bookings as $index => $booking) {
                    try {
                        // Create a unique transaction ID for each booking
                        $uniqueTransactionId = substr($transactionId, 0, 80) . '-' . ($index + 1);
                        
                        // Check if slot is already booked
                        $db = new Database();
                        $db->query('SELECT COUNT(*) as count FROM privateSession 
                                  WHERE date = :date AND startTime = :startTime 
                                  AND venue = :venue AND status NOT IN ("Completed", "Cancelled")');
                        $db->bind(':date', $booking['date']);
                        $db->bind(':startTime', $booking['startTime']);
                        $db->bind(':venue', $booking['venue']);
                        $db->execute();
                        $result = $db->single();
                        
                        if ($result && isset($result->count) && $result->count > 0) {
                            // Slot is already booked - mark as skipped
                            $skippedBookings[] = $booking;
                            continue;
                        }
                        
                        // Process this booking with its own transaction ID
                        $sessionId = $this->netBookingModel->addNetBooking($booking, $uniqueTransactionId);
                        
                        if ($sessionId) {
                            $successCount++;
                            $this->sendBookingEmails($booking, $sessionId);
                        } else {
                            $failedBookings[] = [
                                'booking' => $booking,
                                'error' => 'Failed to process booking'
                            ];
                        }
                        
                    } catch (Exception $e) {
                        $failedBookings[] = [
                            'booking' => $booking,
                            'error' => $e->getMessage()
                        ];
                    }
                }
                
                // Clear pending bookings from session
                unset($_SESSION['pending_net_bookings']);
                
                // Handle results
                if ($successCount === 0 && count($skippedBookings) === 0) {
                    // All bookings failed - critical error
                    flash('payment_message', 'Your payment was successful, but we encountered an issue processing your bookings. Our team has been notified and will contact you shortly.', 'alert alert-warning');
                    redirect('netBooking');
                    return;
                }
                
                // Show success page with appropriate message
                $viewData = [
                    'transaction_id' => $transactionId,
                    'amount' => $session->amount_total / 100, // Converting from cents
                    'success' => true,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount,
                    'skippedCount' => count($skippedBookings),
                    'booking_type' => 'Net Booking',
                    'email_sent' => true // Add this flag to indicate emails were sent
                ];
                
                // If there were skipped bookings, add a message
                if (!empty($skippedBookings)) {
                    $viewData['skipped_message'] = 'Some of your requested slots were already booked and could not be processed.';
                }
                
                $this->view('general-player/sessions/paymentSuccess', $viewData);
                
            } else {
                flash('payment_message', 'Your payment was not completed. Please try again.', 'alert alert-danger');
                redirect('netBooking');
            }
        } catch (Exception $e) {
            flash('payment_message', 'An error occurred while processing your payment. Please contact support.', 'alert alert-danger');
            redirect('netBooking');
        }

        
    }

    private function sendBookingEmails($booking, $sessionId) {
        // Load required models to get user details
        $playerModel = $this->model('M_Player');
        
        // Get player and coach details
        $player = $playerModel->getPlayerById($booking['playerId']);
        
        if (!$player) {
            return false;
        }
        
        // Format date and time for display
        $bookingDate = date('l, F j, Y', strtotime($booking['date']));
        $startTime = date('g:i A', strtotime($booking['startTime']));
        $endTime = date('g:i A', strtotime($booking['startTime'] . ' + 1 hour'));
        
        // Send email to player
        $playerEmailSent = $this->sendPlayerBookingEmail(
            $player->email,
            $player->firstName,
            $sessionId,
            $bookingDate,
            $startTime,
            $endTime,
            $booking['venue'],
            $booking['totalAmount']
        );
        
        return $playerEmailSent;
    }
    

    private function sendPlayerBookingEmail($email, $playerName, $sessionId, $date, $startTime, $endTime, $venue, $amount) {
        // Load PHPMailer
        require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
        require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';
        require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
        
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
            
            // Disable SSL certificate verification (for development only)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Recipients
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($email);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Grand Park Arena - Net Booking Confirmation';
            
            $mail->Body = '
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
                        .content { padding: 20px; border: 1px solid #ddd; }
                        .booking-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h2>Booking Confirmation</h2>
                        </div>
                        <div class="content">
                            <p>Dear ' . $playerName . ',</p>
                            <p>Thank you for booking a private coaching session at Grand Park Arena. Your booking has been confirmed!</p>
                            
                            <div class="booking-details">
                                <h3>Session Details:</h3>
                                <p><strong>Session ID:</strong> ' . $sessionId . '</p>
                                <p><strong>Date:</strong> ' . $date . '</p>
                                <p><strong>Time:</strong> ' . $startTime . ' - ' . $endTime . '</p>
                                <p><strong>Venue:</strong> ' . $venue . '</p>
                                <p><strong>Amount Paid:</strong> Rs. ' . number_format($amount, 2) . '</p>
                            </div>
                            
                            <p>Please arrive 10 minutes before your session starts. Don\'t forget to bring appropriate cricket gear for your training.</p>
                            
                            <p>A full refund is available if cancelled more than 48 hours before the session; otherwise, 60% refund applies.</p>
                            
                            <p>We look forward to seeing you!</p>
                            
                            <p>Best regards,<br>Grand Park Arena Team</p>
                        </div>
                        <div class="footer">
                            <p>© 2024 Grand Park Arena. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            ';
            
            $mail->AltBody = "Booking Confirmation\n\n" .
                            "Dear " . $playerName . ",\n\n" .
                            "Thank you for booking an indoor net at Grand Park Arena. Your booking has been confirmed!\n\n" .
                            "Session Details:\n" .
                            "Session ID: " . $sessionId . "\n" .
                            "Date: " . $date . "\n" .
                            "Time: " . $startTime . " - " . $endTime . "\n" .
                            "Venue: " . $venue . "\n" .
                            "Amount Paid: Rs. " . number_format($amount, 2) . "\n\n" .
                            "Please arrive 10 minutes before your session starts. Don't forget to bring appropriate cricket gear for your training.\n\n" .
                            "We look forward to seeing you!\n\n" .
                            "Best regards,\nGrand Park Arena Team";
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Player Email Error: " . $mail->ErrorInfo);
            return false;
        }
    }
}