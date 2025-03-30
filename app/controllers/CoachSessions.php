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
        
    }