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
            $data = ['coaches' => $coaches, 'venues' => $venues];
            
            // Load the view
            $this->view('general-player/sessions/privateCoaching', $data);
        }

        public function getBookedSlots() {
            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';

            $bookedSlots = $this->privateCoachingModel->getBookedSlotsByVenue($venue);

            header('Content-Type: application/json');
            echo json_encode($bookedSlots);
        }

        public function getBlockedSlots() {

            $venue = isset($_GET['venue']) ? $_GET['venue'] : '';
            

            $blockedSlots = $this->privateCoachingModel->getBlockedSlots($venue);
            
            header('Content-Type: application/json');
            echo json_encode($blockedSlots);
        }
    
        public function getCoachAvailability() {

            $coachId = isset($_GET['coachId']) ? $_GET['coachId'] : '';
            $date = isset($_GET['date']) ? $_GET['date'] : '';
            
            if (empty($coachId) || empty($date)) {
                header('Content-Type: application/json');
                echo json_encode([]);
                return;
            }
            
            $availableSlots = $this->privateCoachingModel->getCoachAvailability($coachId, $date);
            
            $formattedSlots = [];
            foreach ($availableSlots as $slot) {
                $formattedSlot = [
                    'coachId' => $slot->coachId,
                    'date' => $slot->date,
                    'startTime' => substr($slot->startTime, 0, 5), // Extract just HH:MM
                    'endTime' => isset($slot->endTime) ? substr($slot->endTime, 0, 5) : null
                ];
                
                $formattedSlots[] = $formattedSlot;
            }
            
            error_log("Formatted availability for coach $coachId on $date: " . json_encode($formattedSlots));
            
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
        
        
    }