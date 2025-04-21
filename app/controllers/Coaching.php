<?php 
class Coaching extends Controller {
    private $coachModel;

    public function __construct() {
        $this->coachModel = $this->model('M_Coaching');
    }

    public function profile() {
        $coachId = $_SESSION['user_id'];
        $coachData = $this->coachModel->getCoachById($coachId);
        
        if (!$coachData) {
            die('No coach data found');
        }
        
        $data = [
            'coach' => $coachData
        ];
        
        $this->view('coach/coachProfile', $data);
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = new stdClass();
            $data->coachId = $_POST['coachId'];
            $data->specialties = $_POST['specialties'];
            $data->credentials = $_POST['credentials'];
            $data->chargePerHour = $_POST['chargePerHour'];
            $data->description = $_POST['description'];
            $data->contactNumber = $_POST['contactNumber'];
            $data->email = $_POST['email'];
            
            $currentCoach = $this->coachModel->getCoachById($data->coachId);
            $data->image = $currentCoach->image;
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = APPROOT . '/../public/images/coaches/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $data->image = '/GPA-FrontEnd/public/images/coaches/' . $fileName;
                }
            }
    
            if ($this->coachModel->updateCoach($data)) {
                echo json_encode(['status' => 'success']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error']);
            }
        }
    }

    public function resetPassword() {
        // Make sure no output has been sent before this point
        if (headers_sent()) {
            exit;
        }
        
        // Set proper content type header
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the raw input data
            $json = file_get_contents('php://input');
            $data = json_decode($json);
            
            if (!$data || !isset($data->coachId) || !isset($data->currentPassword) || !isset($data->newPassword)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid request data']);
                exit;
            }
            
            // Verify current password
            if (!$this->coachModel->verifyPassword($data->coachId, $data->currentPassword)) {
                echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
                exit;
            }
            
            // Update password
            $hashedPassword = password_hash($data->newPassword, PASSWORD_DEFAULT);
            if ($this->coachModel->updatePassword($data->coachId, $hashedPassword)) {
                echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Failed to update password']);
            }
            exit;
        }
        
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        exit;
    }
    

    
    
}
