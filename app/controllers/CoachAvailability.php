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

                
        public function update() {
            // Get JSON data from request
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['availability']) || !isset($data['availability']['add']) || !isset($data['availability']['delete'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid data format']);
                return;
            }
            
            $coachId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            
            if (!$coachId) {
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
            }
            
            // Process slots to add
            $addSuccess = true;
            foreach ($data['availability']['add'] as $slot) {
                $slot['coachId'] = $coachId; // Ensure coachId is set correctly
                
                if (!$this->coachAvailabilityModel->addAvailability($slot)) {
                    $addSuccess = false;
                }
            }
            
            // Process slots to delete
            $deleteSuccess = true;
            foreach ($data['availability']['delete'] as $slot) {
                $slot['coachId'] = $coachId; // Ensure coachId is set correctly
                
                if (!$this->coachAvailabilityModel->removeAvailability($slot)) {
                    $deleteSuccess = false;
                }
            }
            
            if ($addSuccess && $deleteSuccess) {
                echo json_encode(['success' => true, 'message' => 'Availability updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Some changes could not be saved']);
            }
        }
        
    }