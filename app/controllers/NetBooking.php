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
        $venues = $this->netBookingModel->getVenues();
        
        $data = [
            'venues' => $venues
        ];
    
        $this->view('general-player/sessions/netBooking', $data);
    }
    
        public function getBookedSlots() {
            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';
            
            $bookedSlots = $this->netBookingModel->getBookedSlotsByVenue($venue);
            
            header('Content-Type: application/json');
            echo json_encode($bookedSlots);
        }

        
    }
    