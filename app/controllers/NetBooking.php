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
        // Get the venues data first - this is the key difference
        $venues = $this->netBookingModel->getVenues();
        
        // Create the data array with venues listed first
        $data = [
            'venues' => $venues
        ];
    
        // Load the view
        $this->view('general-player/sessions/netBooking', $data);
    }
    
        public function getBookedSlots() {
            // Get the venue parameter
            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';
            
            // Get booked slots filtered by venue
            $bookedSlots = $this->netBookingModel->getBookedSlotsByVenue($venue);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($bookedSlots);
        }

        /* public function create() {
            $data = json_decode(file_get_contents('php://input'), true);
    
            if (!isset($data['bookings']) || !is_array($data['bookings'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid booking data']);
                return;
            }
    
            foreach ($data['bookings'] as &$booking) {
                $booking['playerId'] = $_SESSION['user_id'];
                $booking['status'] = 'Upcoming'; // Mark the booking as confirmed
            $booking['amountPaid'] = $data['amountPaid'];
            }
    
            try {
                $success = true;
                foreach ($data['bookings'] as $booking) {
                    if (!$this->netBookingModel->addNetBooking($booking)) {
                        $success = false;
                        break;
                    }
                }
    
                if ($success) {
                    echo json_encode([
                        'success' => true, 
                        'message' => "Booking(s) added successfully",
                        'bookingReference' => uniqid('BOOK-')
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to add bookings']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
        } */
    }
    