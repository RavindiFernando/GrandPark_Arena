<?php
class VenueManagement extends Controller {
    private $venueModel;
    
    public function __construct() {
        $this->venueModel = $this->model('M_VenueManagement');
    }

    // Main view
    public function index() {
        try {
            $venues = $this->venueModel->getVenues();
            $totalNet = $this->venueModel->getTotalNet();
            
            $data = [
                'venues' => $venues,
                'totalNet' => $totalNet
            ];
            
            $this->view('admin/venueManagement', $data);
            
        } catch (Exception $e) {
            // Handle error appropriately
            $data = ['error' => 'Unable to fetch venues: ' . $e->getMessage()];
            $this->view('errors/error', $data);
        }
    }
    
    // Add venue
    public function add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            // Init data
            $data = [
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'name_err' => '',
                'price_err' => ''
            ];
            
            // Validate name
            if(empty($data['name'])) {
                $data['name_err'] = 'Please enter venue name';
            }
            
            // Validate price
            if(empty($data['price'])) {
                $data['price_err'] = 'Please enter price';
            } elseif(!is_numeric($data['price']) || $data['price'] < 0) {
                $data['price_err'] = 'Price must be a positive number';
            }
            
            // Make sure no errors
            if(empty($data['name_err']) && empty($data['price_err'])) {
                // Validated
                if($this->venueModel->addVenue($data)) {
                    /* flash('venue_message', 'Venue Added'); */
                    redirect('VenueManagement');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('admin/venueManagement', $data);
            }
        } else {
            // Init empty data
            $data = [
                'name' => '',
                'price' => '',
                'name_err' => '',
                'price_err' => ''
            ];
            
            // Load view
            $this->view('admin/venueManagement', $data);
        }
    }
    
    // Delete venue
    public function delete($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if($this->venueModel->deleteVenue($id)) {
                /* flash('venue_message', 'Venue Removed'); */
                redirect('VenueManagement');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('VenueManagement');
        }
    }
    
    // API methods for AJAX requests
    
    public function getAll() {
        // Set headers for JSON response
        header('Content-Type: application/json');
        
        try {
            $venues = $this->venueModel->getVenues();
            $totalNet = $this->venueModel->getTotalNet();
            
            echo json_encode([
                'status' => 'success',
                'venues' => $venues,
                'totalNet' => $totalNet
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function addAjax() {
        // Set headers for JSON response
        header('Content-Type: application/json');
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get raw posted data
            $data = json_decode(file_get_contents("php://input"));
            
            if(!$data || !isset($data->name) || !isset($data->price)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Missing required fields'
                ]);
                return;
            }
            
            $venueData = [
                'name' => trim($data->name),
                'price' => floatval($data->price)
            ];
            
            // Validate
            if(empty($venueData['name']) || $venueData['price'] <= 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid venue data'
                ]);
                return;
            }
            
            if($this->venueModel->addVenue($venueData)) {
                $venues = $this->venueModel->getVenues();
                $totalNet = $this->venueModel->getTotalNet();
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Venue added successfully',
                    'venues' => $venues,
                    'totalNet' => $totalNet
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to add venue'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }
    }
    
    public function deleteAjax($id) {
        // Set headers for JSON response
        header('Content-Type: application/json');
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if($this->venueModel->deleteVenue($id)) {
                $venues = $this->venueModel->getVenues();
                $totalNet = $this->venueModel->getTotalNet();
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Venue deleted successfully',
                    'venues' => $venues,
                    'totalNet' => $totalNet
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to delete venue'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }
    }
}