<?php
    class ManageSchedule extends Controller{
        private $manageScheduleModel;
        public function __construct(){

            $this->manageScheduleModel = $this->model('M_ManageSchedule');
        }

        public function index(){

             $slots = $this->manageScheduleModel->getBlockedSlots();
            $sessions = $this->manageScheduleModel->getSessions(); 
            $events = $this->manageScheduleModel->getEvents();
            $venues = $this->manageScheduleModel->getVenues();

            $data = [ 'slots' => $slots, 'sessions' => $sessions, 'events' => $events, 'venues' => $venues ];
#
            $this->view('manager/manageSchedule', $data);
        }

                
        public function sync() {
            // Get JSON data from request
            $rawData = file_get_contents('php://input');
            $data = json_decode($rawData, true);
            
            if ($data === null) {
                // Log the raw data for debugging
                error_log("Invalid JSON received: " . $rawData);
                echo json_encode(['success' => false, 'message' => 'Invalid JSON data received']);
                return;
            }

            if (!isset($data['add']) || !isset($data['delete'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid data format: missing add or delete']);
                return;
            }
            
     
            $addSuccess = 0;
            $addFail = 0;
            $deleteSuccess = 0;
            $deleteFail = 0;
            
            foreach ($data['add'] as $slot) {
                
                if ($this->manageScheduleModel->addSlot($slot)) {
                    $addSuccess++;
                } else {
                    $addFail++;
                }
            }
            
            foreach ($data['delete'] as $slot) {
                
                if ($this->manageScheduleModel->removeSlot($slot)) {
                    $deleteSuccess++;
                } else {
                    $deleteFail++;
                }
            }
            
            $message = "";
            if ($addSuccess > 0) {
                $message .= "Added $addSuccess slot(s). ";
            }
            if ($deleteSuccess > 0) {
                $message .= "Removed $deleteSuccess slot(s). ";
            }
            if ($addFail > 0 || $deleteFail > 0) {
                $message .= "Failed: $addFail add(s), $deleteFail delete(s).";
            }
            
            if ($addSuccess > 0 || $deleteSuccess > 0) {
                echo json_encode([
                    'success' => true, 
                    'message' => trim($message),
                    'stats' => [
                        'added' => $addSuccess,
                        'deleted' => $deleteSuccess,
                        'addFailed' => $addFail,
                        'deleteFailed' => $deleteFail
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'No changes were successfully applied.'
                ]);
            }
        }
        
    }