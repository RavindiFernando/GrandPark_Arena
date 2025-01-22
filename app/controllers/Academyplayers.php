
<?php 
class Academyplayers extends Controller {
    private $playerModel;

    public function __construct() {
        $this->playerModel = $this->model('M_APlayer');
    }

    public function profile() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Academy-Player') {
            redirect('pages/dashboard');
            return;
        }
        
        $playerId = $_SESSION['user_id'];
        $playerData = $this->playerModel->getPlayerById($playerId);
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




