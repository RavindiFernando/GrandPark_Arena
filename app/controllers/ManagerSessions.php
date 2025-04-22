<?php
    class ManagerSessions extends Controller{
        private $managerSessionsModel;
        public function __construct(){
            $this->managerSessionsModel = $this->model('M_ManagerSessions');
        }

        public function index(){
            $upcomingSessions = $this->managerSessionsModel->getUpcomingManagerSessions();
            $completedSessions = $this->managerSessionsModel->getCompletedManagerSessions();
            $cancelledSessions = $this->managerSessionsModel->getCancelledManagerSessions();

            $data = [
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];

            // Load the view
            $this->view('manager/sessions/manager-sessions', $data);
        }
        
        public function complete($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                error_log('Received POST data: ' . print_r($data, true));
                
                // Check if status is valid
                if ($data && isset($data->status) && $data->status === 'Completed') {
                    // Update the session status in the database
                    if ($this->managerSessionsModel->updateSessionStatus($sessionId, 'Completed')) {
                        // Respond with success message
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Session status updated to Completed.',
                            'sessionId' => $sessionId
                        ]);
                        exit();
                    } else {
                        // Handle failure in updating session
                        header('Content-Type: application/json', true, 500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Failed to update session status.'
                        ]);
                        exit();
                    }
                } else {
                    // Invalid status or missing data
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid status or missing data.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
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
                    $result = $this->managerSessionsModel->cancelSessionWithReason($sessionId, $reason, $user_id, $refundRate);
                    
                    if ($result['success']) {
                        // Session was cancelled, now send email notifications
                        $sessionInfo = $this->managerSessionsModel->getSessionById($sessionId);
                        
                        // Only proceed with email if we have session info
                        if ($sessionInfo) {
                            $refundAmount = $sessionInfo->amountPaid * $refundRate;
                            $isPrivateCoaching = property_exists($sessionInfo, 'coachId') && !empty($sessionInfo->coachId);
                            
                            // 1. Send email to player
                            if (property_exists($sessionInfo, 'playerEmail') && !empty($sessionInfo->playerEmail)) {
                                $playerName = $sessionInfo->firstName . ' ' . ($sessionInfo->lastName ?? '');
                                
                                $playerEmailSent = $this->sendPlayerCancellationEmail(
                                    $sessionInfo->playerEmail,
                                    $playerName,
                                    $isPrivateCoaching ? ($sessionInfo->coachName ?? 'Coach') : null,
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason,
                                    $refundRate
                                );
                                
                                if (!$playerEmailSent) {
                                    error_log("Failed to send cancellation email to player: {$sessionInfo->playerEmail}");
                                }
                            }
                            
                            // 2. Send email to coach if it's a private coaching session
                            if ($isPrivateCoaching && 
                                property_exists($sessionInfo, 'coachEmail') && 
                                !empty($sessionInfo->coachEmail)) {
                                
                                $coachEmailSent = $this->sendCoachCancellationEmail(
                                    $sessionInfo->coachEmail,
                                    $sessionInfo->coachName ?? 'Coach',
                                    $sessionInfo->firstName . ' ' . ($sessionInfo->lastName ?? ''),
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason
                                );
                                
                                if (!$coachEmailSent) {
                                    error_log("Failed to send cancellation email to coach: {$sessionInfo->coachEmail}");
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


        private function sendPlayerCancellationEmail($email, $playerName, $coachName, $date, $startTime, $venue, $reason, $refundRate) {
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
                
                // Determine if this is a private coaching session or net booking
                $sessionType = $coachName ? 'Coaching Session' : 'Net Booking';
                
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
                $mail->Subject = 'Grand Park Arena - ' . $sessionType . ' Cancellation Notice';
                
                // Refund message based on refund rate
                $refundMessage = '';
                if ($refundRate == 1) {
                    $refundMessage = 'A full refund will be processed according to our refund policy.';
                } elseif ($refundRate > 0) {
                    $refundMessage = 'A partial refund will be processed according to our refund policy.';
                } else {
                    $refundMessage = 'No refund will be processed for this cancellation as per our refund policy.';
                }
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #e74c3c; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .session-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>' . $sessionType . ' Cancellation Notice</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $playerName . ',</p>
                                <p>We regret to inform you that your scheduled ' . strtolower($sessionType) . ' has been cancelled.</p>
                                
                                <div class="session-details">
                                    <h3>Cancelled ' . $sessionType . ' Details:</h3>
                                    ' . ($coachName ? '<p><strong>Coach:</strong> ' . $coachName . '</p>' : '') . '
                                    <p><strong>Date:</strong> ' . $sessionDate . '</p>
                                    <p><strong>Time:</strong> ' . $sessionTime . '</p>
                                    <p><strong>Venue:</strong> ' . $venue . '</p>
                                    <p><strong>Reason for Cancellation:</strong> ' . $reason . '</p>
                                </div>
                                
                                <p>' . $refundMessage . '</p>
                                
                                <p>We apologize for any inconvenience this may cause. Please feel free to book another session at your convenience.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $coachText = $coachName ? "Coach: " . $coachName . "\n" : "";
                $mail->AltBody = $sessionType . " Cancellation Notice\n\n" .
                                "Dear " . $playerName . ",\n\n" .
                                "We regret to inform you that your scheduled " . strtolower($sessionType) . " has been cancelled.\n\n" .
                                "Cancelled " . $sessionType . " Details:\n" .
                                $coachText .
                                "Date: " . $sessionDate . "\n" .
                                "Time: " . $sessionTime . "\n" .
                                "Venue: " . $venue . "\n" .
                                "Reason for Cancellation: " . $reason . "\n\n" .
                                $refundMessage . "\n\n" .
                                "We apologize for any inconvenience this may cause. Please feel free to book another session at your convenience.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Cancellation Email Error: " . $mail->ErrorInfo);
                return false;
            }
        }
        
        // Email to coach about session cancellation
        private function sendCoachCancellationEmail($email, $coachName, $playerName, $date, $startTime, $venue, $reason) {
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
                $mail->Subject = 'Grand Park Arena - Coaching Session Cancellation Notice';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #e74c3c; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .session-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Coaching Session Cancellation Notice</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $coachName . ',</p>
                                <p>This is to inform you that a coaching session with you has been cancelled by management.</p>
                                
                                <div class="session-details">
                                    <h3>Cancelled Session Details:</h3>
                                    <p><strong>Player:</strong> ' . $playerName . '</p>
                                    <p><strong>Date:</strong> ' . $sessionDate . '</p>
                                    <p><strong>Time:</strong> ' . $sessionTime . '</p>
                                    <p><strong>Venue:</strong> ' . $venue . '</p>
                                    <p><strong>Reason for Cancellation:</strong> ' . $reason . '</p>
                                </div>
                                
                                <p>The player has been notified about this cancellation. Please check your schedule for any further adjustments.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Management</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Coaching Session Cancellation Notice\n\n" .
                                "Dear " . $coachName . ",\n\n" .
                                "This is to inform you that a coaching session with you has been cancelled by management.\n\n" .
                                "Cancelled Session Details:\n" .
                                "Player: " . $playerName . "\n" .
                                "Date: " . $sessionDate . "\n" .
                                "Time: " . $sessionTime . "\n" .
                                "Venue: " . $venue . "\n" .
                                "Reason for Cancellation: " . $reason . "\n\n" .
                                "The player has been notified about this cancellation. Please check your schedule for any further adjustments.\n\n" .
                                "Best regards,\nGrand Park Arena Management";
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Coach Cancellation Email Error: " . $mail->ErrorInfo);
                return false;
            }
        }

        public function markAsPaid($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                
                // Check if the status is valid (this part is not necessary for "mark as paid", so it's removed)
                if ($this->managerSessionsModel->updateAmountPaid($sessionId)) {
                    // Respond with success message
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Session marked as paid.',
                        'sessionId' => $sessionId
                    ]);
                    exit();
                } else {
                    // Handle failure in updating session
                    header('Content-Type: application/json', true, 500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to mark session as paid.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
        }

        public function markAsCollected($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                
                // Check if the status is valid (this part is not necessary for "mark as paid", so it's removed)
                if ($this->managerSessionsModel->updateRefundStatus($sessionId)) {
                    // Respond with success message
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Refund marked as collected.',
                        'sessionId' => $sessionId
                    ]);
                    exit();
                } else {
                    // Handle failure in updating session
                    header('Content-Type: application/json', true, 500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to mark session as paid.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
        }
    }
    