<?php
class Chat_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getCoaches() {
        $this->db->query("SELECT u.userId, u.userType, c.name 
                          FROM users u 
                          JOIN coach c ON u.userId = c.coachId 
                          WHERE u.userType = 'Coach'");
        return $this->db->resultSet();
    }
    

    public function getPlayers() {
        $this->db->query("SELECT DISTINCT p.playerId, p.firstName, p.lastName, u.email, u.userType 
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
        $this->db->query("SELECT m.*, 
                          COALESCE(p.firstName || ' ' || p.lastName, c.name) as sender_name,
                          m.sender_type,
                          m.timestamp,
                          m.is_read
                          FROM chat_messages m 
                          LEFT JOIN player p ON m.sender_id = p.playerId
                          LEFT JOIN coach c ON m.sender_id = c.coachId
                          WHERE (m.sender_id = :sender_id AND m.receiver_id = :receiver_id)
                          OR (m.sender_id = :receiver_id AND m.receiver_id = :sender_id)
                          ORDER BY m.timestamp ASC");
        
        $this->db->bind(':sender_id', $sender_id);
        $this->db->bind(':receiver_id', $receiver_id);
        
        return $this->db->resultSet();
    }
    
    
    

    public function updateReadStatus($receiver_id, $sender_id) {
        $sql = "UPDATE chat_messages 
                SET is_read = 1 
                WHERE receiver_id = :receiver_id 
                AND sender_id = :sender_id";
                
        $this->db->query($sql);
        $this->db->bind(':receiver_id', $receiver_id);
        $this->db->bind(':sender_id', $sender_id);
        
        return $this->db->execute();
    }
    public function getChattedUsers($userId) {
        if ($_SESSION['user_role'] === 'Coach') {
            $this->db->query("SELECT DISTINCT p.playerId, p.firstName, p.lastName 
                             FROM player p 
                             JOIN chat_messages m ON (m.sender_id = p.playerId OR m.receiver_id = p.playerId)
                             WHERE m.sender_id = :userId OR m.receiver_id = :userId");
        } else {
            $this->db->query("SELECT DISTINCT c.coachId, c.name 
                             FROM coach c 
                             JOIN chat_messages m ON (m.sender_id = c.coachId OR m.receiver_id = c.coachId)
                             WHERE m.sender_id = :userId OR m.receiver_id = :userId");
        }
        $this->db->bind(':userId', $userId);
        return $this->db->resultSet();
    }
    
    public function searchAllCoaches($searchTerm) {
        $this->db->query("SELECT coachId, name FROM coach WHERE name LIKE :searchTerm");
        $this->db->bind(':searchTerm', "%$searchTerm%");
        return $this->db->resultSet();
    }
    
    
}
