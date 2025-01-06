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
        $data = [
            'title' => 'Chat System',
            'users' => $userRole === 'Coach' ? $this->chatModel->getPlayers() : $this->chatModel->getCoaches()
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
    

    

    public function getMessages() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['receiver_id'])) {
            $messages = $this->chatModel->getMessages($_SESSION['user_id'], $_GET['receiver_id']);
            echo json_encode($messages);
        }
    }
}
