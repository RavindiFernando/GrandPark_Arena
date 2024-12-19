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
    
}
