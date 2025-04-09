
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
    
}




