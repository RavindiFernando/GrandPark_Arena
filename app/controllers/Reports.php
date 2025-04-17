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
    
}
