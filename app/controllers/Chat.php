<?php
class Chat extends Controller {
    private $chatModel;

    public function __construct() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            redirect('users/login');
        }
        $this->chatModel = $this->model('Chat_model');
    }

    public function index() {
        $userRole = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        $data = [
            'title' => 'Chat System',
            'users' => $this->chatModel->getChattedUsers($userId)
        ];
        
        $this->view('common/chat1', $data);
    }
    


    
    public function sendMessage() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'sender_id' => $_SESSION['user_id'],
                'receiver_id' => $_POST['receiver_id'],
                'message' => trim($_POST['message']),
                'sender_type' => $_SESSION['user_role']
            ];
    
            $result = $this->chatModel->saveMessage($data);
            echo json_encode(['status' => $result ? 'success' : 'error']);
            return;
        }
        echo json_encode(['status' => 'error']);
    }
    public function getChattedUsers() {
        $users = $this->chatModel->getChattedUsers($_SESSION['user_id']);
        echo json_encode($users);
    }
    

    

    public function getMessages($sender_id = null, $receiver_id = null) {
        header('Content-Type: application/json');
        
        // Get parameters from GET request if not passed directly
        $receiver_id = $receiver_id ?? $_GET['receiver_id'] ?? null;
        $sender_id = $sender_id ?? $_SESSION['user_id'] ?? null;
        
        if ($sender_id && $receiver_id) {
            $messages = $this->chatModel->getMessages($sender_id, $receiver_id);
            echo json_encode($messages);
        } else {
            echo json_encode([]);
        }
    }
    
    

    public function markAsRead() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sender_id = $_POST['sender_id'];
            $receiver_id = $_SESSION['user_id'];
            
            $result = $this->chatModel->updateReadStatus($receiver_id, $sender_id);
            echo json_encode(['success' => $result]);
        }
    }

    public function search() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['term'])) {
            $searchTerm = $_GET['term'];
            $chatModel = $this->model('Chat_model');
            $userId = $_SESSION['user_id'];
    $results = [];
            
            // Check user role and search accordingly
            if ($_SESSION['user_role'] === 'Coach') {
                $playerModel = $this->model('M_Player');
        
                // Get all categories this coach is allocated to
                $coachAllocationModel = $this->model('M_CoachAllocation');
                $allocatedCategories = $coachAllocationModel->getCoachCategories($userId);
                
                // Get academy players from allocated categories
                $academyPlayers = [];
                if (!empty($allocatedCategories)) {
                    $academyPlayerModel = $this->model('M_AcademyPlayer');
                    $academyPlayers = $academyPlayerModel->searchPlayersByCategories($searchTerm, $allocatedCategories);
                }
                
                // Get general players
                $generalPlayers = $playerModel->searchGeneralPlayers($searchTerm);
                
                // Combine results
                $results = array_merge($academyPlayers, $generalPlayers);
            } 
            elseif ($_SESSION['user_role'] === 'Academy-Player') {
                $academyPlayerModel = $this->model('M_AcademyPlayer');
        $ageCategory = $academyPlayerModel->getPlayerAgeCategory($userId);
        if ($ageCategory) {
            // Get coaches allocated to this age category
            $coachAllocationModel = $this->model('M_CoachAllocation');
            $results = $coachAllocationModel->searchCoachesByCategory($searchTerm, $ageCategory);
        }
            }
            
            else {
                // Players search for coaches
                $results = $chatModel->searchAllCoaches($searchTerm);
            }
            
            header('Content-Type: application/json');
            echo json_encode($results);
            exit;
        }
    }
    
    public function searchCoaches() {
        if (isset($_GET['term'])) {
            $coaches = $this->chatModel->searchAllCoaches($_GET['term']);
            echo json_encode($coaches);
        }
    }
    public function searchPlayers() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['term'])) {
            $searchTerm = $_GET['term'];
            $chatModel = $this->model('Chat_model');
            $players = $chatModel->searchAllPlayers($searchTerm);
            
            header('Content-Type: application/json');
            echo json_encode($players);
            exit;
        }
    }
    
    public function messages() {
    // Ensure only JSON is returned
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['error' => 'Not authenticated']);
        exit();
    }
    
    if (isset($_GET['receiver_id'])) {
        $messages = $this->chatModel->getMessages($_SESSION['user_id'], $_GET['receiver_id']);
        echo json_encode($messages);
        exit();
    }
    
    echo json_encode([]);
    exit();
}

    
    
}