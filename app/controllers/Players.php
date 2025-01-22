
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
    
}




