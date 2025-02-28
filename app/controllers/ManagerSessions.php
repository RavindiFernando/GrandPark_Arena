<?php
    class ManagerSessions extends Controller{
        private $managerSessionsModel;
        public function __construct(){
            $this->managerSessionsModel = $this->model('M_ManagerSessions');
        }

        public function index(){
            $upcomingSessions = $this->managerSessionsModel->getUpcomingManagerSessions();
            $completedSessions = $this->managerSessionsModel->getCompletedManagerSessions();
            $cancelledSessions = $this->managerSessionsModel->getCancelledManagerSessions();

            $data = [
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];

            // Load the view
            $this->view('manager/sessions/manager-sessions', $data);
        }
        
        public function complete($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                error_log('Received POST data: ' . print_r($data, true));
                
                // Check if status is valid
                if ($data && isset($data->status) && $data->status === 'Completed') {
                    // Update the session status in the database
                    if ($this->managerSessionsModel->updateSessionStatus($sessionId, 'Completed')) {
                        // Respond with success message
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Session status updated to Completed.',
                            'sessionId' => $sessionId
                        ]);
                        exit();
                    } else {
                        // Handle failure in updating session
                        header('Content-Type: application/json', true, 500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Failed to update session status.'
                        ]);
                        exit();
                    }
                } else {
                    // Invalid status or missing data
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid status or missing data.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
        }
        

        public function cancel($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                
                // Check if status is valid
                if ($data && isset($data->status) && $data->status === 'Cancelled') {
                    // Update the session status in the database
                    if ($this->managerSessionsModel->updateSessionStatus($sessionId, 'Cancelled')) {
                        // Respond with success message
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Session status updated to Cancelled.',
                            'sessionId' => $sessionId
                        ]);
                        exit();
                    } else {
                        // Handle failure in updating session
                        header('Content-Type: application/json', true, 500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Failed to update session status.'
                        ]);
                        exit();
                    }
                } else {
                    // Invalid status or missing data
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid status or missing data.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are Declined.'
                ]);
                exit();
            }
        }

        public function markAsPaid($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                
                // Check if the status is valid (this part is not necessary for "mark as paid", so it's removed)
                if ($this->managerSessionsModel->updateAmountPaid($sessionId)) {
                    // Respond with success message
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Session marked as paid.',
                        'sessionId' => $sessionId
                    ]);
                    exit();
                } else {
                    // Handle failure in updating session
                    header('Content-Type: application/json', true, 500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to mark session as paid.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
        }

        public function markAsColleted($sessionId) {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents("php://input"));
                
                // Check if the status is valid (this part is not necessary for "mark as paid", so it's removed)
                if ($this->managerSessionsModel->updateRefundStatus($sessionId)) {
                    // Respond with success message
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Refund marked as collected.',
                        'sessionId' => $sessionId
                    ]);
                    exit();
                } else {
                    // Handle failure in updating session
                    header('Content-Type: application/json', true, 500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to mark session as paid.'
                    ]);
                    exit();
                }
            } else {
                // Method not allowed for non-POST requests
                header('Content-Type: application/json', true, 405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method Not Allowed. Only POST requests are accepted.'
                ]);
                exit();
            }
        }
    }
    