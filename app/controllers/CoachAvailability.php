<?php
    class CoachAvailability extends Controller{
        private $coachAvailabilityModel;
        public function __construct(){
            // Ensure user is logged in
            /* if (!isset($_SESSION['userId'])) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                exit();
            } */
            $this->coachAvailabilityModel = $this->model('M_CoachAvailability');
        }

        public function index(){

            $coachId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $availability = $this->coachAvailabilityModel->getAvailability($coachId);
            $upcomingSessions = $this->coachAvailabilityModel->getUpcomingCoachSessions($coachId);

           /*  $upcomingSessions = $this->coachAvailabilityModel->getUpcomingCoachSessions($coachId); */
            $data = ['availability' => $availability, 'upcomingSessions' => $upcomingSessions];

            // Load the view
            $this->view('coach/sessions/updateAvailability', $data);
        }

                
        public function sync() {
            // Get JSON data from request
            $rawData = file_get_contents('php://input');
            $data = json_decode($rawData, true);
            
            if ($data === null) {
                // Log the raw data for debugging
                error_log("Invalid JSON received: " . $rawData);
                echo json_encode(['success' => false, 'message' => 'Invalid JSON data received']);
                return;
            }
            
            // Validate request structure
            if (!isset($data['add']) || !isset($data['delete'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid data format: missing add or delete']);
                return;
            }
            
            $coachId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            if (!$coachId) {
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
            }
            
            // Track success/failure counts
            $addSuccess = 0;
            $addFail = 0;
            $deleteSuccess = 0;
            $deleteFail = 0;
            
            // Process slots to add
            foreach ($data['add'] as $slot) {
                $slot['coachId'] = $coachId; // Ensure coachId is set correctly
                
                if ($this->coachAvailabilityModel->addAvailability($slot)) {
                    $addSuccess++;
                } else {
                    $addFail++;
                }
            }
            
            // Process slots to delete
            foreach ($data['delete'] as $slot) {
                $slot['coachId'] = $coachId; // Ensure coachId is set correctly
                
                if ($this->coachAvailabilityModel->removeAvailability($slot)) {
                    $deleteSuccess++;
                } else {
                    $deleteFail++;
                }
            }
            
            // Prepare response message
            $message = "";
            if ($addSuccess > 0) {
                $message .= "Added $addSuccess slot(s). ";
            }
            if ($deleteSuccess > 0) {
                $message .= "Removed $deleteSuccess slot(s). ";
            }
            if ($addFail > 0 || $deleteFail > 0) {
                $message .= "Failed: $addFail add(s), $deleteFail delete(s).";
            }
            
            if ($addSuccess > 0 || $deleteSuccess > 0) {
                echo json_encode([
                    'success' => true, 
                    'message' => trim($message),
                    'stats' => [
                        'added' => $addSuccess,
                        'deleted' => $deleteSuccess,
                        'addFailed' => $addFail,
                        'deleteFailed' => $deleteFail
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'No changes were successfully applied.'
                ]);
            }
        }
        
    }