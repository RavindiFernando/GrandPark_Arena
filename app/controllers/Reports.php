<?php
class Reports extends Controller {
    private $reportModel;

    public function __construct() {
        $this->reportModel = $this->model('M_Report');
    }

   
    public function index() {
      
        redirect('Manager/reportGeneration');
    }

    public function getMonthlyFeesData() {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $type = isset($_POST['type']) ? $_POST['type'] : 'single';
            
            if ($type === 'range' && isset($_POST['startMonth']) && isset($_POST['endMonth'])) {
                // Date range request
                $dateData = [
                    'type' => 'range',
                    'startMonth' => $_POST['startMonth'],
                    'endMonth' => $_POST['endMonth']
                ];
            } else {
                
                $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
                $dateData = [
                    'type' => 'single',
                    'month' => $month
                ];
            }
            
            // Get data from the model
            $data = $this->reportModel->getMonthlyFeesData($dateData);
            
       
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }

    public function getKitsEquipmentData() {
        
        error_log('getKitsEquipmentData method called');
        
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
               
                $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
                error_log('Month: ' . $month);
                
                
                $data = $this->reportModel->getKitsEquipmentData($month);
                
                
                error_log('Data: ' . json_encode($data));
                
                
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            } catch (Exception $e) {
                // Log the error
                error_log('Error in getKitsEquipmentData: ' . $e->getMessage());
                
                // Return error as JSON
                header('Content-Type: application/json');
                echo json_encode([
                    'error' => true,
                    'errorMessage' => 'Server error: ' . $e->getMessage(),
                    'errorDetails' => 'Please try again later or contact the system administrator.'
                ]);
                exit;
            }
        } else {
            
            header('Content-Type: application/json');
            http_response_code(405); // Method Not Allowed
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }
    }

    
    public function getKitsEquipmentDataRange() {
       
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                
                $startMonth = isset($_POST['startMonth']) ? $_POST['startMonth'] : date('Y-m', strtotime('-3 months'));
                $endMonth = isset($_POST['endMonth']) ? $_POST['endMonth'] : date('Y-m');
                
                
                error_log("getKitsEquipmentDataRange called with startMonth: $startMonth, endMonth: $endMonth");
                
                
                $data = $this->reportModel->getKitsEquipmentDataRange($startMonth, $endMonth);
                
                // Return as JSON
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            } catch (Exception $e) {
                // Log the error
                error_log('Error in getKitsEquipmentDataRange: ' . $e->getMessage());
                
                // Return error as JSON
                header('Content-Type: application/json');
                echo json_encode([
                    'error' => true,
                    'errorMessage' => 'Server error: ' . $e->getMessage(),
                    'errorDetails' => 'Please try again later or contact the system administrator.'
                ]);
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

    public function getNewPlayerRegistrationData() {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
           
            $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
            
            
            $data = $this->reportModel->getNewPlayerRegistrationData($month);
            
            
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    }


   
public function getNewPlayerRegistrationDataRange() {
    // Check if it's an AJAX request
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Get the date range from the request
            $startMonth = isset($_POST['startMonth']) ? $_POST['startMonth'] : date('Y-m', strtotime('-3 months'));
            $endMonth = isset($_POST['endMonth']) ? $_POST['endMonth'] : date('Y-m');
            
            // Log the request for debugging
            error_log("getNewPlayerRegistrationDataRange called with startMonth: $startMonth, endMonth: $endMonth");
            
            // Get data from the model
            $data = $this->reportModel->getNewPlayerRegistrationDataRange($startMonth, $endMonth);
            
            // Return as JSON
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getNewPlayerRegistrationDataRange: ' . $e->getMessage());
            
            // Return error as JSON
            header('Content-Type: application/json');
            echo json_encode([
                'error' => true,
                'errorMessage' => 'Server error: ' . $e->getMessage(),
                'errorDetails' => 'Please try again later or contact the system administrator.'
            ]);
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

    
    public function getPrivateSessionsData() {
        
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

    public function getPrivateSessionsDataRange() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Get the date range from the request
                $startMonth = isset($_POST['startMonth']) ? $_POST['startMonth'] : date('Y-m', strtotime('-3 months'));
                $endMonth = isset($_POST['endMonth']) ? $_POST['endMonth'] : date('Y-m');
                
                // Debug log
                error_log("Generating private sessions range report from: $startMonth to $endMonth");
                
                // Get data from the model
                $data = $this->reportModel->getPrivateSessionsDataRange($startMonth, $endMonth);
                
                // Return as JSON
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            } catch (Exception $e) {
                // Log the error
                error_log("Error in getPrivateSessionsDataRange: " . $e->getMessage());
                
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
    
    public function getEventBookingDataRange() {
        // Check if it's an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Get the date range from the request
                $startMonth = isset($_POST['startMonth']) ? $_POST['startMonth'] : date('Y-m', strtotime('-3 months'));
                $endMonth = isset($_POST['endMonth']) ? $_POST['endMonth'] : date('Y-m');
                
                // Debug log
                error_log("Generating event booking range report from: $startMonth to $endMonth");
                
                // Get data from the model
                $data = $this->reportModel->getEventBookingDataRange($startMonth, $endMonth);
                
                // Return as JSON
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            } catch (Exception $e) {
                // Log the error
                error_log("Error in getEventBookingDataRange: " . $e->getMessage());
                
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
    

    
    
}
