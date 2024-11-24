<?php
    class PrivateCoaching extends Controller{
        private $privateCoachingModel;
        public function __construct(){
            $this->privateCoachingModel = $this->model('M_PrivateCoaching');
        }

        public function index(){
            // Fetch all inventory items
            $privateCoaching = $this->privateCoachingModel->getPrivateCoaching();
            // Pass data to the view
            $data = ['privateCoaching' => $privateCoaching];

            // Load the view
            $this->view('general-player/sessions/privateCoaching', $data);
        }
        public function create(){
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['bookings']) && is_array($data['bookings'])) {
                foreach ($data['bookings'] as $booking) {
                    $this->privateCoachingModel->addPrivateSession($booking);
                }
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid data']);
            }
        }
        

        public function show() {
            
        }
    }