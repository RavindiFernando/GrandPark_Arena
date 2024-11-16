<?php
    class CoachSessions extends Controller{
        public function __construct(){
            $this->coachSessionsModel = $this->model('M_CoachSessions');
        }

        public function index(){
            $coachId = "C1";
            // Fetch all inventory items
            $pendingSessions = $this->coachSessionsModel->getPendingCoachSessions($coachId);
            $upcomingSessions = $this->coachSessionsModel->getUpcomingCoachSessions($coachId);
            $completedSessions = $this->coachSessionsModel->getCompletedCoachSessions($coachId);

            $data = [
                'pendingSessions' => $pendingSessions,
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions
            ];

            // Load the view
            $this->view('coach/sessions/coach-sessions', $data);
        }
        
        public function accept($sessionId) {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Get the data from the request
                $data = json_decode(file_get_contents("php://input"));
        
                // Ensure the correct status is provided
                if ($data->status == 'Unpaid') {
                    // Update the session status in the database
                    if ($this->coachSessionsModel->updateSessionStatus($sessionId, 'Unpaid')) {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => true]);
                    } else {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => false, 'message' => 'Error updating session']);
                    }
                }
            } else {
                // Redirect if the request method is not POST
                redirect('coachSessions');
            }
        }
        

        public function show() {
            
        }
    }