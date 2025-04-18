<?php
class Reports extends Controller {
    private $reportModel;

    public function __construct() {
        $this->reportModel = $this->model('M_Report');
    }

    public function getMonthlyFeesData() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the month from the request
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            // Get data from the model
            $data = $this->reportModel->getMonthlyFeesData($month);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }


    public function getKitsEquipmentData() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the month from the request
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            // Get data from the model
            $data = $this->reportModel->getKitsEquipmentData($month);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }

    
    public function getNewPlayerRegistrationData() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the month from the request
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            // Get data from the model
            $data = $this->reportModel->getNewPlayerRegistrationData($month);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }
    
    public function getPrivateSessionsData() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the month from the request
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            // Debug log
            error_log("Generating private sessions report for month: " . $month);
            
            try {
                // Get data from the model
                $data = $this->reportModel->getPrivateSessionsData($month);
                
                // Return as JSON
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            } catch (Exception $e) {
                // Log the error
                error_log("Error in getPrivateSessionsData: " . $e->getMessage());
                
                // Return error as JSON
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode(['error' => $e->getMessage()]);
                exit;
            }
        } else {
            // Not a POST request
            header('Content-Type: application/json');
            http_response_code(405); // Method Not Allowed
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }
    }
    

    public function getEventBookingData() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the month from the request
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            // Get data from the model
            $data = $this->reportModel->getEventBookingData($month);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }
    
}
