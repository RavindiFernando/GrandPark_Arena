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
            $data = json_decode(file_get_contents('php://input'));
            
            try {
                if ($this->coachModel->updateCoach($data)) {
                    echo json_encode(['status' => 'success']);
                } else {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Failed to update profile']);
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        }
    }
    


    
    
}
