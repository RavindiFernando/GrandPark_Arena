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
    }