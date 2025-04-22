<?php
    class PlayerSessions extends Controller{
        private $playerSessionsModel;
        public function __construct(){
            $this->playerSessionsModel = $this->model('M_PlayerSessions');
        }

        public function index(){
            $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            // Fetch all inventory items
            $upcomingSessions = $this->playerSessionsModel->getUpcomingPlayerSessions($playerId);
            $completedSessions = $this->playerSessionsModel->getCompletedPlayerSessions($playerId);
            $cancelledSessions = $this->playerSessionsModel->getCancelledPlayerSessions($playerId);

            $data = [
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];
 
            // Load the view
            $this->view('general-player/sessions/bookingHistory', $data);
        }
        
        public function cancel($sessionId) {
            header('Content-Type: application/json');
        
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!isset($_SESSION['user_id'])) {
                    http_response_code(401); // Unauthorized
                    echo json_encode([
                        'success' => false,
                        'message' => 'User is not logged in.'
                    ]);
                    exit();
                }
        
                $user_id = $_SESSION['user_id']; // Get userId from session
                $data = json_decode(file_get_contents("php://input"));
        
                if ($data && isset($data->status) && $data->status === 'Cancelled' && isset($data->reason) && isset($data->refundRate)) {
                    $reason = $data->reason;
                    $refundRate = $data->refundRate; 
                    
                    // Use a transaction to ensure both operations succeed together
                    $result = $this->playerSessionsModel->cancelSessionWithReason($sessionId, $reason, $user_id, $refundRate);
                    
                    if ($result['success']) {
                        // Session was cancelled, now send email notifications
                        $sessionInfo = $this->playerSessionsModel->getSessionById($sessionId);
                        
                        // Only proceed with email if we have session info
                        if ($sessionInfo) {
                            $refundAmount = $sessionInfo->amountPaid * $refundRate;
                            
                            // 1. Send email to coach if it's a private coaching session
                            if (property_exists($sessionInfo, 'coachId') && !empty($sessionInfo->coachId) && 
                                property_exists($sessionInfo, 'coachEmail') && !empty($sessionInfo->coachEmail)) {
                                
                                $coachEmailSent = $this->sendCancellationEmail(
                                    $sessionInfo->coachEmail,        // Coach's email
                                    $sessionInfo->coachName ?? 'Coach', // Coach name
                                    $sessionInfo->firstName . ' ' . ($sessionInfo->lastName ?? ''), // Player name
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason,
                                    $refundRate
                                );
                                
                                if (!$coachEmailSent) {
                                    error_log("Failed to send cancellation email to coach: {$sessionInfo->coachEmail}");
                                }
                            }
                            
                            // 2. Send confirmation email to player
                            if (property_exists($sessionInfo, 'playerEmail') && !empty($sessionInfo->playerEmail)) {
                                $playerName = $sessionInfo->firstName . ' ' . ($sessionInfo->lastName ?? '');
                                
                                $playerEmailSent = $this->sendPlayerCancellationEmail(
                                    $sessionInfo->playerEmail,
                                    $playerName,
                                    $sessionInfo->type,
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason,
                                    $refundRate,
                                    $refundAmount
                                );
                                
                                if (!$playerEmailSent) {
                                    error_log("Failed to send cancellation confirmation email to player: {$sessionInfo->playerEmail}");
                                }
                            }
                        }
                        
                        echo json_encode([
                            'success' => true,
                            'message' => 'Session cancelled and recorded successfully.',
                            'sessionId' => $sessionId
                        ]);
                    } else {
                        http_response_code(500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Failed to cancel session: ' . ($result['error'] ?? 'Unknown error'),
                            'details' => $result['error'] ?? 'No additional details available'
                        ]);
                    }
                } else {
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid status or missing data.'
                    ]);
                }
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
            }
            exit();
        }
        /* public function cancelPending($sessionId)
        {
            // Call the model function to delete the item
            if ($this->playerSessionsModel->deletePendingSession($sessionId)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Database deletion failed']);
                exit;
            }
        } */

        private function sendCancellationEmail($email, $coachName, $playerName, $date, $startTime, $venue, $reason, $refundRate) {
            // Load PHPMailer
            require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
            require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';
            require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
            require_once APPROOT . '/config/emailConfig.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            try {
                // Format date and time for display
                $sessionDate = date('l, F j, Y', strtotime($date));
                $sessionTime = date('g:i A', strtotime($startTime));
                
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
                $mail->Subject = 'Grand Park Arena - Session Cancellation Notice';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #3498db; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .session-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Session Cancellation Notice</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $coachName . ',</p>
                                <p>We regret to inform you that your scheduled coaching session has been cancelled by the player.</p>
                                
                                <div class="session-details">
                                    <h3>Cancelled Session Details:</h3>
                                    <p><strong>Player:</strong> ' . $playerName . '</p>
                                    <p><strong>Date:</strong> ' . $sessionDate . '</p>
                                    <p><strong>Time:</strong> ' . $sessionTime . '</p>
                                    <p><strong>Venue:</strong> ' . $venue . '</p>
                                    <p><strong>Reason for Cancellation:</strong> ' . $reason . '</p>
                                </div>
                                
                                <p>Your schedule has been updated accordingly. This time slot is now available for other bookings.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Session Cancellation Notice\n\n" .
                                "Dear " . $coachName . ",\n\n" .
                                "We regret to inform you that your scheduled coaching session has been cancelled by the player.\n\n" .
                                "Cancelled Session Details:\n" .
                                "Player: " . $playerName . "\n" .
                                "Date: " . $sessionDate . "\n" .
                                "Time: " . $sessionTime . "\n" .
                                "Venue: " . $venue . "\n" .
                                "Reason for Cancellation: " . $reason . "\n\n" .
                                "Your schedule has been updated accordingly. This time slot is now available for other bookings.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Cancellation Email Error: " . $mail->ErrorInfo);
                return false;
            }
        }

        private function sendPlayerCancellationEmail($email, $playerName, $sessionType, $date, $startTime, $venue, $reason, $refundRate, $refundAmount) {
            // Load PHPMailer
            require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
            require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';
            require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
            require_once APPROOT . '/config/emailConfig.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            try {
                // Format date and time for display
                $sessionDate = date('l, F j, Y', strtotime($date));
                $sessionTime = date('g:i A', strtotime($startTime));
                
                // Determine session type for display
                $sessionTypeDisplay = $sessionType;
                if (strpos(strtolower($sessionType), 'coaching') !== false) {
                    $sessionTypeText = "Private Coaching Session";
                } else {
                    $sessionTypeText = "Net Booking";
                }
                
                // Refund information
                $refundText = "";
                if ($refundRate > 0) {
                    $refundText = "<p><strong>Refund Amount:</strong> Rs." . number_format($refundAmount, 2) . " (" . ($refundRate * 100) . "% of your payment)</p>
                                   <p>Your refund will be processed according to our policy. </p>";
                } else {
                    $refundText = "<p><strong>Refund:</strong> No refund is applicable as per our cancellation policy.</p>";
                }
                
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
                $mail->Subject = 'Grand Park Arena - Your Session Cancellation Confirmation';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #3498db; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .session-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Session Cancellation Confirmation</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $playerName . ',</p>
                                <p>This email confirms that you have successfully cancelled your ' . $sessionTypeText . ' at Grand Park Arena.</p>
                                
                                <div class="session-details">
                                    <h3>Cancelled Session Details:</h3>
                                    <p><strong>Date:</strong> ' . $sessionDate . '</p>
                                    <p><strong>Time:</strong> ' . $sessionTime . '</p>
                                    <p><strong>Venue:</strong> ' . $venue . '</p>
                                    <p><strong>Type:</strong> ' . $sessionTypeDisplay . '</p>
                                    <p><strong>Cancellation Reason:</strong> ' . $reason . '</p>
                                    ' . $refundText . '
                                </div>
                                
                                <p>If you have any questions or need further assistance, please contact our support team.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Session Cancellation Confirmation\n\n" .
                                "Dear " . $playerName . ",\n\n" .
                                "This email confirms that you have successfully cancelled your " . $sessionTypeText . " at Grand Park Arena.\n\n" .
                                "Cancelled Session Details:\n" .
                                "Date: " . $sessionDate . "\n" .
                                "Time: " . $sessionTime . "\n" .
                                "Venue: " . $venue . "\n" .
                                "Type: " . $sessionTypeDisplay . "\n" .
                                "Cancellation Reason: " . $reason . "\n\n" .
                                "If you have any questions or need further assistance, please contact our support team.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Player Cancellation Email Error: " . $mail->ErrorInfo);
                return false;
            }
        }
    }