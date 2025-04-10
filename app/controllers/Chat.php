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
            exit; // Prevent any further output
        }
        echo json_encode(['status' => 'error']);
        exit; // Prevent any further output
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
            echo json_encode($messages); // Ensure this is the only output
            exit; // Prevent any further output
        } else {
            echo json_encode([]); // Ensure this is also the only output
            exit; // Prevent any further output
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

    public function searchCoaches() {
        if (isset($_GET['term'])) {
            $coaches = $this->chatModel->searchAllCoaches($_GET['term']);
            echo json_encode($coaches);
        }
    }

    public function searchPlayers() {
        if (isset($_GET['term'])) {
            $players = $this->chatModel->searchAllPlayers($_GET['term']);
            echo json_encode($players);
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
