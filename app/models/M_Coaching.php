<?php
class M_Coaching {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getCoachById($coachId) {
        $this->db->query("SELECT c.*, u.email 
                         FROM Coach c 
                         JOIN Users u ON c.coachId = u.userId 
                         WHERE c.coachId = :coachId");
        $this->db->bind(':coachId', $coachId);
        return $this->db->single();
    }

    public function updateCoach($data) {
        $this->db->beginTransaction();
        
        try {
            $this->db->query("UPDATE Coach SET 
                specialties = :specialties,
                credentials = :credentials,
                chargePerHour = :chargePerHour,
                description = :description,
                contactNo = :contactNo,
                image = :image
                WHERE coachId = :coachId");
                
            $this->db->bind(':specialties', $data->specialties);
            $this->db->bind(':credentials', $data->credentials);
            $this->db->bind(':chargePerHour', $data->chargePerHour);
            $this->db->bind(':description', $data->description);
            $this->db->bind(':contactNo', $data->contactNumber);
            $this->db->bind(':image', $data->image);
            $this->db->bind(':coachId', $data->coachId);
            
            $this->db->execute();
    
            $this->db->query("UPDATE Users SET 
                email = :email 
                WHERE userId = :userId");
                
            $this->db->bind(':email', $data->email);
            $this->db->bind(':userId', $data->coachId);
            
            $this->db->execute();
    
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            error_log($e->getMessage());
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
