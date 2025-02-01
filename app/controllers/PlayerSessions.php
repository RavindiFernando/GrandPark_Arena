<?php
    class PlayerSessions extends Controller{
        private $playerSessionsModel;
        public function __construct(){
            $this->playerSessionsModel = $this->model('M_PlayerSessions');
        }

        public function index(){
            $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            // Fetch all inventory items
            $pendingSessions = $this->playerSessionsModel->getPendingPlayerSessions($playerId);
            $upcomingSessions = $this->playerSessionsModel->getUpcomingPlayerSessions($playerId);
            $completedSessions = $this->playerSessionsModel->getCompletedPlayerSessions($playerId);
            $cancelledSessions = $this->playerSessionsModel->getCancelledPlayerSessions($playerId);

            $data = [
                'pendingSessions' => $pendingSessions,
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];
 
            // Load the view
            $this->view('general-player/sessions/bookingHistory', $data);
        }
        
        public function cancelPending($sessionId)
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
        }
    }