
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
}



