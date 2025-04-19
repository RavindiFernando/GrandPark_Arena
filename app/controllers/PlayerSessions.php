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
        
                if ($data && isset($data->status) && $data->status === 'Cancelled' && isset($data->reason) && isset($data->refundAmount) && isset($data->cancelledAt)) {
                    $reason = $data->reason;
                    $refundAmount = $data->refundRate; 
                    // Use a transaction to ensure both operations succeed together
                    $result = $this->playerSessionsModel->cancelSessionWithReason($sessionId, $reason, $user_id, $refundAmount);
                    
                    if ($result['success']) {
                        // Session was cancelled, now send email notification to the coach
                        $sessionInfo = $this->playerSessionsModel->getSessionById($sessionId);
                        
                        // Only proceed with email if we have session info
                        if ($sessionInfo) {
                            // Send notification email to coach
                            if (property_exists($sessionInfo, 'email') && !empty($sessionInfo->email)) {
                                $emailSent = $this->sendCancellationEmail(
                                    $sessionInfo->email,
                                    $sessionInfo->name ?? 'Coach',
                                    $sessionInfo->firstName . ' ' . ($sessionInfo->lastName ?? ''),
                                    $sessionInfo->date,
                                    $sessionInfo->startTime,
                                    $sessionInfo->venue,
                                    $reason
                                );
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

        private function sendCancellationEmail($email, $coachName, $playerName, $date, $startTime, $venue, $reason) {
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
    }