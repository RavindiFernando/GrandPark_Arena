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
            $this->coachAvailabilityModel = $this->model('M_PrivateCoaching');
        }

        public function index(){
            $coaches = $this->coachAvailabilityModel->getCoachAvailability();
            /* $privateCoaching = $this->privateCoachingModel->getPrivateCoaching(); */
            // Pass data to the view
            $data = [/* 'privateCoaching' => $privateCoaching, */
                     'availability' => $availability];

            // Load the view
            $this->view('general-player/sessions/privateCoaching', $data);
        }

                
        public function create(){
            $data = json_decode(file_get_contents('php://input'), true);

            /* if (!isset($_SESSION['userId']) || $_SESSION['userId'] !== $data['userId']) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
                /* exit(); 
            } */

            foreach ($data['availability'] as &$availability) {
                $booking['coachId'] = $_SESSION['user_id'];
            }
            if (isset($data['availability']) && is_array($data['availability'])) {
                foreach ($data['availability'] as $availability) {
                    $this->coachAvailabilityModel->addPrivateSession($availability);
                }
                echo json_encode(['success' => true, 'message' => "Booking(s) added successfully"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add any bookings']);
            }
        }
        
    }