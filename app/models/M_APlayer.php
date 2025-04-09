<?php
class M_APlayer {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPlayerById2($playerId) {
        $this->db->query("SELECT p.*, u.email, ap.parentName, ap.medicalIssues,
                         TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) as age
                         FROM Player p 
                         JOIN Users u ON p.playerId = u.userId 
                         LEFT JOIN academyplayer ap ON p.playerId = ap.playerId
                         WHERE p.playerId = :playerId");
        $this->db->bind(':playerId', $playerId);
        $result = $this->db->single();
        
        // Debug output
        error_log('Database Query Result: ' . print_r($result, true));
        
        return $result;
    }
    
    
    public function updatePlayer($data) {
        $this->db->beginTransaction();
        
        try {
            // Update Player table including image
            $this->db->query("UPDATE Player SET 
                dateOfBirth = :dateOfBirth,
                gender = :gender,
                contactNumber = :contactNumber,
                image = :image
                WHERE playerId = :playerId");
                
            $this->db->bind(':dateOfBirth', $data->dateOfBirth);
            $this->db->bind(':gender', $data->gender);
            $this->db->bind(':contactNumber', $data->contactNumber);
            $this->db->bind(':image', $data->image);
            $this->db->bind(':playerId', $data->playerId);
            $this->db->execute();
    
            // Update Users table
            $this->db->query("UPDATE Users SET 
                email = :email 
                WHERE userId = :userId");
                
            $this->db->bind(':email', $data->email);
            $this->db->bind(':userId', $data->playerId);
            $this->db->execute();
    
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
    
    
}

