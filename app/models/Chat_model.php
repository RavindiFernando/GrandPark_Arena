<?php
class Chat_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getCoaches()
    {
        $this->db->query("SELECT u.userId, u.userType, c.name 
                          FROM users u 
                          JOIN coach c ON u.userId = c.coachId 
                          WHERE u.userType = 'Coach'");
        return $this->db->resultSet();
    }


    public function getPlayers()
    {
        $this->db->query("SELECT DISTINCT p.playerId, p.firstName, p.lastName, u.email, u.userType 
                         FROM player p 
                         JOIN users u ON p.playerId = u.userId 
                         WHERE u.userType IN ('General-Player', 'Academy-Player')");
        return $this->db->resultSet();
    }



    public function saveMessage($data)
    {
        $sql = 'INSERT INTO chat_messages (sender_id, receiver_id, message, sender_type, timestamp, is_read) 
                VALUES (:sender_id, :receiver_id, :message, :sender_type, NOW(), 0)';

        $this->db->query($sql);

        $this->db->bind(':sender_id', $data['sender_id']);
        $this->db->bind(':receiver_id', $data['receiver_id']);
        $this->db->bind(':message', $data['message']);
        $this->db->bind(':sender_type', $data['sender_type']);

        return $this->db->execute();
    }


    public function getMessages($sender_id, $receiver_id)
    {
        try {
            $this->db->beginTransaction();

            // Update read status for received messages
            $this->db->query("UPDATE chat_messages 
                             SET is_read = 1 
                             WHERE sender_id = :receiver_id 
                             AND receiver_id = :sender_id 
                             AND is_read = 0");
            $this->db->bind(':sender_id', $sender_id);
            $this->db->bind(':receiver_id', $receiver_id);
            $this->db->execute();

            // Fetch messages with updated status
            $this->db->query("SELECT m.*, 
                             CASE 
                                 WHEN m.sender_id = :sender_id THEN 'sent'
                                 ELSE 'received'
                             END as message_type,
                             m.is_read,
                             m.timestamp
                             FROM chat_messages m 
                             WHERE (m.sender_id = :sender_id AND m.receiver_id = :receiver_id)
                             OR (m.sender_id = :receiver_id AND m.receiver_id = :sender_id)
                             ORDER BY m.timestamp ASC");

            $this->db->bind(':sender_id', $sender_id);
            $this->db->bind(':receiver_id', $receiver_id);

            $messages = $this->db->resultSet();

            $this->db->commit();
            return $messages;
        } catch (Exception $e) {
            $this->db->rollback();
            return [];
        }
    }









    public function updateReadStatus($receiver_id, $sender_id)
    {
        $sql = "UPDATE chat_messages 
                SET is_read = 1 
                WHERE receiver_id = :receiver_id 
                AND sender_id = :sender_id";

        $this->db->query($sql);
        $this->db->bind(':receiver_id', $receiver_id);
        $this->db->bind(':sender_id', $sender_id);

        return $this->db->execute();
    }
    public function getChattedUsers($userId)
    {
        if ($_SESSION['user_role'] === 'Coach') {
            $this->db->query("SELECT DISTINCT p.playerId as userId, p.firstName, p.lastName, 
                              p.playerType as playerType,
                              (SELECT COUNT(*) FROM chat_messages 
                               WHERE sender_id = p.playerId 
                               AND receiver_id = :userId 
                               AND is_read = 0) as unread_count,
                              (SELECT MAX(timestamp) FROM chat_messages 
                               WHERE (sender_id = p.playerId AND receiver_id = :userId) 
                               OR (sender_id = :userId AND receiver_id = p.playerId)) as last_message_time
                              FROM player p 
                              LEFT JOIN chat_messages m 
                              ON (m.sender_id = p.playerId OR m.receiver_id = p.playerId)
                              WHERE m.sender_id = :userId OR m.receiver_id = :userId
                              ORDER BY last_message_time DESC");
        }
        
        
         else {
            $this->db->query("SELECT DISTINCT c.coachId as userId, c.name, 
                             (SELECT MAX(timestamp) FROM chat_messages 
                              WHERE (sender_id = c.coachId AND receiver_id = :userId) 
                              OR (sender_id = :userId AND receiver_id = c.coachId)) as last_message_time
                             FROM coach c 
                             LEFT JOIN chat_messages m 
                             ON (m.sender_id = c.coachId OR m.receiver_id = c.coachId)
                             WHERE m.sender_id = :userId OR m.receiver_id = :userId
                             ORDER BY last_message_time DESC");
        }

        $this->db->bind(':userId', $userId);
        return $this->db->resultSet();
    }




    public function searchAllCoaches($searchTerm)
    {
        $this->db->query("SELECT coachId, name 
                          FROM coach 
                          WHERE LOWER(name) LIKE LOWER(:searchTerm)");
        $this->db->bind(':searchTerm', "%$searchTerm%");
        return $this->db->resultSet();
    }

    public function searchAllPlayers($searchTerm)
    {
        $this->db->query("SELECT p.playerId, p.firstName, p.lastName, p.playerType,
                          (SELECT COUNT(*) FROM chat_messages 
                           WHERE sender_id = p.playerId 
                           AND receiver_id = :currentUserId 
                           AND is_read = 0) as unreadCount
                          FROM player p 
                          JOIN users u ON p.playerId = u.userId
                          WHERE LOWER(CONCAT(p.firstName, ' ', p.lastName)) LIKE LOWER(:searchTerm)
                          AND u.userType IN ('General-Player', 'Academy-Player')
                          ORDER BY p.firstName");
        $this->db->bind(':searchTerm', "%$searchTerm%");
        $this->db->bind(':currentUserId', $_SESSION['user_id']);
        return $this->db->resultSet();
    }
}
