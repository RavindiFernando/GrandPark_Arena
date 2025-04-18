<?php
class M_Coaches {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function addCoach($data) {
        try {
            $this->db->beginTransaction();
    
            // Insert coach details into the Coach table
            $this->db->query('INSERT INTO Coach (name, chargePerHour, specialties, credentials, description, contactNo, image) 
                             VALUES (:name, :chargePerHour, :specialties, :credentials, :description, :contactNo, :image)');
            
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':chargePerHour', $data['chargePerHour']);
            $this->db->bind(':specialties', $data['specialties']);
            $this->db->bind(':credentials', $data['credentials']);
            $this->db->bind(':description', $data['description']);
            $this->db->bind(':contactNo', $data['contactNumber']);
            $this->db->bind(':image', $data['profileImage']);
    
            if ($this->db->execute()) {
                // Get the coachId generated
                $this->db->query('SELECT coachId FROM Coach ORDER BY coachId DESC LIMIT 1');
                $lastInsertedRow = $this->db->single();
                $lastInsertedCoachId = $lastInsertedRow->coachId;
    
                // Insert into Users table with the last inserted coachId
                $this->db->query('INSERT INTO Users (userId, email, password, userType,registration_date) 
                                 VALUES(:userId, :email, :password, :userType, NOW())');
                $this->db->bind(':userId', $lastInsertedCoachId);
                $this->db->bind(':email', $data['email']);
                $this->db->bind(':password', $data['password']);
                $this->db->bind(':userType', 'Coach');
                $this->db->execute();
            }
    
            $this->db->commit();
            return true;
    
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
    

    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);
        return $this->db->rowCount() > 0;
    }

    public function getCoaches() {
        $this->db->query('SELECT * FROM Coach');
        return $this->db->resultSet();
    }

    public function getCoachById($coachId) {
        $this->db->query('SELECT c.*, u.email 
                         FROM coach c 
                         JOIN users u ON c.coachId = u.userId 
                         WHERE c.coachId = :coachId');
        $this->db->bind(':coachId', $coachId);
        
        return $this->db->single();
    }
}
