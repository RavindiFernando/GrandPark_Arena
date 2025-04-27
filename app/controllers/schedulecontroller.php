<?php
class ScheduleController extends Controller {
    private $scheduleModel;

    public function __construct() {
        $this->scheduleModel = $this->model('Schedule');
    }

    public function index() {
        $scheduleData = $this->scheduleModel->getSchedule();
        $data = [
            'schedule' => $scheduleData  //associative array of schedule data
        ];
    
        if (isset($_SESSION['user_type'])) {
            if ($_SESSION['user_type'] === 'Manager') {
                $this->view('manager/academy/academyschedule', $data);
            } else if ($_SESSION['user_type'] === 'Academy-Player') {
                $this->view('academy-player/academy/academyschedule', $data);
            }
        }
    }
    
    public function saveSchedule() {
        // Set JSON header first to indicate that the response will be in JSON format
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if ($this->scheduleModel->updateSchedule($data['schedule'])) {
                echo json_encode(['success' => true]);
                exit;
            }
            
            echo json_encode(['success' => false]);
            exit;
        }
    }
}
