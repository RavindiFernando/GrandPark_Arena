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
            $venues = $this->privateCoachingModel->getVenues();
            /* $privateCoaching = $this->privateCoachingModel->getPrivateCoaching(); */
            // Pass data to the view
            $data = ['coaches' => $coaches, 'venues' => $venues];
            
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

        public function getBlockedSlots() {
            // Get the venue parameter
            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';
            
            // Get blocked slots filtered by venue
            $blockedSlots = $this->privateCoachingModel->getBlockedSlots($venue);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($blockedSlots);
        }
    
        public function getCoachAvailability() {
            // Get parameters
            $coachId = isset($_GET['coachId']) ? $_GET['coachId'] : '';
            $date = isset($_GET['date']) ? $_GET['date'] : '';
            
            // Validate input
            if (empty($coachId) || empty($date)) {
                header('Content-Type: application/json');
                echo json_encode([]);
                return;
            }
            
            // Get coach availability
            $availableSlots = $this->privateCoachingModel->getCoachAvailability($coachId, $date);
            
            // Format times to ensure consistency
            $formattedSlots = [];
            foreach ($availableSlots as $slot) {
                // Create a standardized slot with HH:MM format for startTime
                $formattedSlot = [
                    'coachId' => $slot->coachId,
                    'date' => $slot->date,
                    'startTime' => substr($slot->startTime, 0, 5), // Extract just HH:MM
                    'endTime' => isset($slot->endTime) ? substr($slot->endTime, 0, 5) : null
                ];
                
                $formattedSlots[] = $formattedSlot;
            }
            
            // Debug log
            error_log("Formatted availability for coach $coachId on $date: " . json_encode($formattedSlots));
            
            // Return the formatted data
            header('Content-Type: application/json');
            echo json_encode($formattedSlots);
        }
        
        public function getMonthlyAvailability() {
            $coachId = isset($_GET['coachId']) ? $_GET['coachId'] : '';
            $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
            $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
            
            if (empty($coachId) || empty($fromDate) || empty($toDate)) {
                header('Content-Type: application/json');
                echo json_encode([]);
                return;
            }
            
            $availableSlots = $this->privateCoachingModel->getMonthlyAvailability($coachId, $fromDate, $toDate);
            
            header('Content-Type: application/json');
            echo json_encode($availableSlots);
        }

        /* public function create(){ */
            /* $data = json_decode(file_get_contents('php://input'), true); */

            /* if (!isset($_SESSION['userId']) || $_SESSION['userId'] !== $data['userId']) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
                /* exit(); 
            } */

            /* foreach ($data['bookings'] as &$booking) {
                $booking['playerId'] = $_SESSION['user_id']
            }
            if (isset($data['bookings']) && is_array($data['bookings'])) {
                foreach ($data['bookings'] as $booking) {
                    $this->privateCoachingModel->addPrivateSession($booking);
                }
                echo json_encode(['success' => true, 'message' => "Booking(s) added successfully"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add any bookings']);
            } */
        
        
    }