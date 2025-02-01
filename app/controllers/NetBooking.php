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

        public function getBookedSlots() {
            header('Content-Type: application/json');
        
            if (!isset($_GET['venue'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Venue parameter is required']);
                return;
            }
        
            try {
                $venue = $_GET['venue'];
                $bookedSlots = $this->netBookingModel->getBookedSlots($venue);
                echo json_encode($bookedSlots);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Internal Server Error', 'message' => $e->getMessage()]);
            }
        }
    
        public function create() {
            $data = json_decode(file_get_contents('php://input'), true);
    
            if (!isset($data['bookings']) || !is_array($data['bookings'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid booking data']);
                return;
            }
    
            foreach ($data['bookings'] as &$booking) {
                $booking['playerId'] = $_SESSION['user_id'];
                $booking['status'] = 'Confirmed'; // Mark the booking as confirmed
        $booking['amountPaid'] = $data['amountPaid'];
            }
    
            try {
                $success = true;
                foreach ($data['bookings'] as $booking) {
                    if (!$this->netBookingModel->addPrivateSession($booking)) {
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
        }
    }
    