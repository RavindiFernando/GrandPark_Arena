<?php
    class NetBooking extends Controller{
        private $netBookingModel;
        public function __construct(){
            // Ensure user is logged in
            /* if (!isset($_SESSION['userId'])) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                exit();
            } */
            $this->netBookingModel = $this->model('M_NetBooking');
        }

        public function index(){
            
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
                    $this->netBookingModel->addPrivateSession($booking);
                }
                echo json_encode(['success' => true, 'message' => "Booking(s) added successfully"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add any bookings']);
            }
        }
        
    }