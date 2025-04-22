
<?php 
class Academyplayers extends Controller {
    private $playerModel;

    public function __construct() {
        $this->playerModel = $this->model('M_APlayer');
    }

    public function Profile() {
        $playerId = $_SESSION['user_id'];
        $playerData = $this->playerModel->getPlayerById2($playerId);
        
        $this->view('academy-player/Academyprofile', ['player' => $playerData]);
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'));
            
            if ($this->playerModel->updatePlayer($data)) {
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




