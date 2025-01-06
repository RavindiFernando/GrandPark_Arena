<?php
class Chat_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getCoaches() {
        $this->db->query("SELECT userId, email, userType FROM users WHERE userType = 'Coach'");
        return $this->db->resultSet();
    }

    public function getPlayers() {
        $this->db->query("SELECT p.playerId, u.email, u.userType 
                         FROM player p 
                         JOIN users u ON p.playerId = u.userId 
                         WHERE u.userType IN ('General-Player', 'Academy-Player')");
        return $this->db->resultSet();
    }

    public function saveMessage($data) {
        $sql = 'INSERT INTO chat_messages (sender_id, receiver_id, message, sender_type, timestamp, is_read) 
                VALUES (:sender_id, :receiver_id, :message, :sender_type, NOW(), 0)';
                
        $this->db->query($sql);
        
        $this->db->bind(':sender_id', $data['sender_id']);
        $this->db->bind(':receiver_id', $data['receiver_id']);
        $this->db->bind(':message', $data['message']);
        $this->db->bind(':sender_type', $data['sender_type']);
        
        return $this->db->execute();
    }
    
    
    
    
    
    public function getMessages($sender_id, $receiver_id) {
        $this->db->query('SELECT m.*, u.email as sender_name 
                         FROM chat_messages m 
                         JOIN users u ON m.sender_id = u.UserID 
                         WHERE (m.sender_id = :sender_id AND m.receiver_id = :receiver_id)
                         OR (m.sender_id = :receiver_id AND m.receiver_id = :sender_id)
                         ORDER BY m.timestamp ASC');
        
        $this->db->bind(':sender_id', $sender_id);
        $this->db->bind(':receiver_id', $receiver_id);
        
        return $this->db->resultSet();
    }
}
