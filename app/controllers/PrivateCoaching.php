<?php
    class PrivateCoaching extends Controller{
        private $privateCoachingModel;
        public function __construct(){
            // Ensure user is logged in
            /* if (!isset($_SESSION['userId'])) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                exit();
            } */
            $this->privateCoachingModel = $this->model('M_PrivateCoaching');
        }

        public function index(){
            $coaches = $this->privateCoachingModel->getCoachDetails();
            /* $privateCoaching = $this->privateCoachingModel->getPrivateCoaching(); */
            // Pass data to the view
            $data = [/* 'privateCoaching' => $privateCoaching, */
                     'coaches' => $coaches];

            // Load the view
            $this->view('general-player/sessions/privateCoaching', $data);
        }

        public function getBookedSlots() {
            // Get the venue parameter
            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';
            
            // Get booked slots filtered by venue
            $bookedSlots = $this->privateCoachingModel->getBookedSlotsByVenue($venue);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($bookedSlots);
        }

        public function create(){
            $data = json_decode(file_get_contents('php://input'), true);

            /* if (!isset($_SESSION['userId']) || $_SESSION['userId'] !== $data['userId']) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
                /* exit(); 
            } */

            foreach ($data['bookings'] as &$booking) {
                $booking['playerId'] = $_SESSION['user_id'];
            }
            if (isset($data['bookings']) && is_array($data['bookings'])) {
                foreach ($data['bookings'] as $booking) {
                    $this->privateCoachingModel->addPrivateSession($booking);
                }
                echo json_encode(['success' => true, 'message' => "Booking(s) added successfully"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add any bookings']);
            }
        }
        
    }