
<?php 
class Players extends Controller {
    private $playerModel;

    public function __construct() {
        $this->playerModel = $this->model('M_GPlayer');
    }

    public function profile() {
        $playerId = $_SESSION['user_id'];
        $playerData = $this->playerModel->getPlayerById($playerId);
        
        $this->view('general-player/generalProfile', ['player' => $playerData]);
    }


    

    public function updateProfile() {
        // Make sure no output has been sent before this point
        if (headers_sent()) {
            // If headers have been sent, it's too late to send JSON properly
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = new stdClass();
            $data->playerId = $_POST['playerId'];
            $data->dateOfBirth = $_POST['dateOfBirth'];
            $data->gender = $_POST['gender'];
            $data->contactNumber = $_POST['contactNumber'];
            $data->email = $_POST['email'];
            
            // Get current player data to preserve existing image if no new one is uploaded
            $currentPlayer = $this->playerModel->getPlayerById($data->playerId);
            
            // Use existing image if no new image is uploaded
            $data->image = $currentPlayer->image;
            
            // Only update image if new one is uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = APPROOT . '/../public/images/players/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $data->image = 'public/images/players/' . $fileName;
                }
            }
    
            // Set proper content type header
            header('Content-Type: application/json');
            
            if ($this->playerModel->updatePlayer($data)) {
                echo json_encode(['status' => 'success']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error']);
            }
            exit; // Ensure no additional output
        }
    }
    
    
    public function updateProfile2() {
        // Make sure no output has been sent before this point
        if (headers_sent()) {
            // If headers have been sent, it's too late to send JSON properly
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = new stdClass();
            $data->playerId = $_POST['playerId'];
            $data->dateOfBirth = $_POST['dateOfBirth'];
            $data->gender = $_POST['gender'];
            $data->contactNumber = $_POST['contactNumber'];
            $data->email = $_POST['email'];
            $data->parentName = $_POST['parentName'] ?? ''; // Add parent name
            $data->medicalIssues = $_POST['medicalIssues'] ?? ''; // Add medical issues
            
            // Get current player data to preserve existing image if no new one is uploaded
            $currentPlayer = $this->playerModel->getPlayerById2($data->playerId);
            
            // Use existing image if no new image is uploaded
            $data->image = $currentPlayer->image;
            
            // Only update image if new one is uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = APPROOT . '/../public/images/players/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $data->image = 'public/images/players/' . $fileName;
                }
            }
    
            // Set proper content type header
            header('Content-Type: application/json');
            
            if ($this->playerModel->updatePlayer2($data)) {
                echo json_encode(['status' => 'success']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error']);
            }
            exit; // Ensure no additional output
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
            
            if (!$data || !isset($data->playerId) || !isset($data->currentPassword) || !isset($data->newPassword)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid request data']);
                exit;
            }
            
            // Server-side password validation
            $password_err = '';
            
            if (empty($data->newPassword)) {
                $password_err = 'Please enter a password';
            } elseif (strlen($data->newPassword) < 8) {
                $password_err = 'Password must be at least 8 characters long';
            } elseif (!preg_match('/[A-Z]/', $data->newPassword)) {
                $password_err = 'Password must contain at least one uppercase letter';
            } elseif (!preg_match('/[a-z]/', $data->newPassword)) {
                $password_err = 'Password must contain at least one lowercase letter';
            } elseif (!preg_match('/\d/', $data->newPassword)) {
                $password_err = 'Password must contain at least one number';
            } elseif (!preg_match('/[\W_]/', $data->newPassword)) {
                $password_err = 'Password must contain at least one special character';
            }
            
            if (!empty($password_err)) {
                echo json_encode(['status' => 'error', 'message' => $password_err]);
                exit;
            }
            
            // Verify current password
            if (!$this->playerModel->verifyPassword($data->playerId, $data->currentPassword)) {
                echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
                exit;
            }
            
            // Update password
            $hashedPassword = password_hash($data->newPassword, PASSWORD_DEFAULT);
            if ($this->playerModel->updatePassword($data->playerId, $hashedPassword)) {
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




