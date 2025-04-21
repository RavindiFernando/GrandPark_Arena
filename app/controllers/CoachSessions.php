<?php
    class CoachSessions extends Controller{
        private $coachSessionsModel;
        public function __construct(){
            $this->coachSessionsModel = $this->model('M_CoachSessions');
        }

        public function index(){
            $coachId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            // Fetch all inventory items
            $pendingSessions = $this->coachSessionsModel->getPendingCoachSessions($coachId);
            $upcomingSessions = $this->coachSessionsModel->getUpcomingCoachSessions($coachId);
            $completedSessions = $this->coachSessionsModel->getCompletedCoachSessions($coachId);
            $cancelledSessions = $this->coachSessionsModel->getCancelledCoachSessions($coachId);

            $data = [
                'pendingSessions' => $pendingSessions,
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];

            // Load the view
            $this->view('coach/sessions/coach-sessions', $data);
        }
        
        /* public function accept($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                error_log('Received POST data: ' . print_r($data, true));
                
                // Check if status is valid
                if ($data && isset($data->status) && $data->status === 'Unpaid') {
                    // Update the session status in the database
                    if ($this->coachSessionsModel->updateSessionStatus($sessionId, 'Unpaid')) {
                        // Respond with success message
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Session status updated to Unpaid.',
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
        } */
        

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
        
                if ($data && isset($data->status) && $data->status === 'Cancelled' && isset($data->reason)  ) {
                    $reason = $data->reason;
                    // Use a transaction to ensure both operations succeed together
                    $result = $this->coachSessionsModel->cancelSessionWithReason($sessionId, $reason, $user_id);
                    
                    if ($result['success']) {
                        // Session was cancelled, now send email notification to the player
                        $sessionInfo = $this->coachSessionsModel->getSessionById($sessionId);
                        
                        // Only proceed with email if we have session info
                        if ($sessionInfo) {

                            
                            // Send cancellation email if session has email
                            if (property_exists($sessionInfo, 'email') && !empty($sessionInfo->email)) {
                                $emailSent = $this->sendCancellationEmail(
                                    $sessionInfo->email,
                                    $sessionInfo->firstName,
                                    $sessionInfo->name ?? 'Your Coach',
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason
                                );
                                
                                if (!$emailSent) {
                                    // Log the error but don't fail the request
                                    error_log("Failed to send cancellation email to player: {$sessionInfo->email}");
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
        
        private function sendCancellationEmail($email, $playerName, $coachName, $date, $startTime, $venue, $reason) {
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
                            .header { background-color: #e74c3c; color: white; padding: 15px; text-align: center; }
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
                                <p>Dear ' . $playerName . ',</p>
                                <p>We regret to inform you that your scheduled coaching session has been cancelled.</p>
                                
                                <div class="session-details">
                                    <h3>Cancelled Session Details:</h3>
                                    <p><strong>Coach:</strong> ' . $coachName . '</p>
                                    <p><strong>Date:</strong> ' . $sessionDate . '</p>
                                    <p><strong>Time:</strong> ' . $sessionTime . '</p>
                                    <p><strong>Venue:</strong> ' . $venue . '</p>
                                    <p><strong>Reason for Cancellation:</strong> ' . $reason . '</p>
                                </div>
                                
                                <p>If you have made a payment for this session, a refund will be processed according to our refund policy.</p>
                                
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
                
                $mail->AltBody = "Session Cancellation Notice\n\n" .
                                "Dear " . $playerName . ",\n\n" .
                                "We regret to inform you that your scheduled coaching session has been cancelled.\n\n" .
                                "Cancelled Session Details:\n" .
                                "Coach: " . $coachName . "\n" .
                                "Date: " . $sessionDate . "\n" .
                                "Time: " . $sessionTime . "\n" .
                                "Venue: " . $venue . "\n" .
                                "Reason for Cancellation: " . $reason . "\n\n" .
                                "If you have made a payment for this session, a refund will be processed according to our refund policy.\n\n" .
                                "We apologize for any inconvenience this may cause. Please feel free to book another session at your convenience.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Cancellation Email Error: " . $mail->ErrorInfo);
                return false;
            }
        }
    }