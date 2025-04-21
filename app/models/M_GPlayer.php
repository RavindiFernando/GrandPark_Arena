<?php
class M_GPlayer {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPlayerById($playerId) {
        $this->db->query("SELECT p.*, u.email, 
                         TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) as age
                         FROM Player p 
                         JOIN Users u ON p.playerId = u.userId 
                         WHERE p.playerId = :playerId");
        $this->db->bind(':playerId', $playerId);
        return $this->db->single();
    }
    
    
    public function updatePlayer($data) {
        $this->db->beginTransaction();
        
        try {
            // Handle image path if provided
            $imagePath = isset($data->image) ? $data->image : null;
            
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
            $this->db->bind(':image', $imagePath);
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
    




public function getPlayerById2($playerId) {
    $this->db->query("SELECT p.*, u.email, ap.parentName, ap.medicalIssues,
                     TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) as age
                     FROM Player p 
                     JOIN Users u ON p.playerId = u.userId 
                     LEFT JOIN Academyplayer ap ON p.playerId = ap.playerId
                     WHERE p.playerId = :playerId");
    $this->db->bind(':playerId', $playerId);
    return $this->db->single();
}

public function updatePlayer2($data) {
    $this->db->beginTransaction();
    
    try {
        // Handle image path if provided
        $imagePath = isset($data->image) ? $data->image : null;
        
        // Update Player table
        $this->db->query("UPDATE Player SET 
            dateOfBirth = :dateOfBirth,
            gender = :gender,
            contactNumber = :contactNumber,
            image = :image
            WHERE playerId = :playerId");
            
        $this->db->bind(':dateOfBirth', $data->dateOfBirth);
        $this->db->bind(':gender', $data->gender);
        $this->db->bind(':contactNumber', $data->contactNumber);
        $this->db->bind(':image', $imagePath);
        $this->db->bind(':playerId', $data->playerId);
        $this->db->execute();
        
        // Update AcademyPlayer table
        $this->db->query("UPDATE AcademyPlayer SET 
            parentName = :parentName,
            medicalIssues = :medicalIssues
            WHERE playerId = :playerId");
            
        $this->db->bind(':parentName', $data->parentName ?? null);
        $this->db->bind(':medicalIssues', $data->medicalIssues ?? null);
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

public function verifyPassword($userId, $password) {
    $this->db->query("SELECT password FROM Users WHERE userId = :userId");
    $this->db->bind(':userId', $userId);
    $row = $this->db->single();
    
    if ($row) {
        return password_verify($password, $row->password);
    }
    
    return false;
}

public function updatePassword($userId, $hashedPassword) {
    $this->db->query("UPDATE Users SET password = :password WHERE userId = :userId");
    $this->db->bind(':password', $hashedPassword);
    $this->db->bind(':userId', $userId);
    
    return $this->db->execute();
}


    
}

