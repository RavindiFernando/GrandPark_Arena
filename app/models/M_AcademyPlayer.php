<?php
class M_AcademyPlayer {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    
    public function registerAcademyPlayer($data) {
        try {
            $this->db->beginTransaction();
            
            // Insert into Player table first
            $this->db->query('INSERT INTO Player (firstName, lastName, dateOfBirth, gender, contactNumber, playerType) 
                             VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :playerType)');
            
            $this->db->bind(':firstName', $data['firstName']);
            $this->db->bind(':lastName', $data['lastName']);
            $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
            $this->db->bind(':gender', $data['gender']);
            $this->db->bind(':contactNumber', $data['contactNumber']);
            $this->db->bind(':playerType', 'Academy');
    
            $this->db->execute();
    
            // Get the last inserted playerId
            $this->db->query('SELECT playerId FROM Player ORDER BY playerId DESC LIMIT 1');
            $lastInsertedRow = $this->db->single();
            $lastInsertedPlayerId = $lastInsertedRow->playerId;
    
            // Insert into AcademyPlayer table
            $this->db->query('INSERT INTO AcademyPlayer (playerId, parentName, medicalIssues, ageCategory) 
                             VALUES (:playerId, :parentName, :medicalIssues, :ageCategory)');
            
            $this->db->bind(':playerId', $lastInsertedPlayerId);
            $this->db->bind(':parentName', $data['parentName']);
            $this->db->bind(':medicalIssues', $data['medicalIssues']);
            $this->db->bind(':ageCategory', $data['ageCategory']);
    
            $this->db->execute();
    
            // Insert into Users table
            $this->db->query('INSERT INTO Users (userId, email, password, userType,registration_date) 
                             VALUES (:userId, :email, :password, :userType, NOW())');
            
            $this->db->bind(':userId', $lastInsertedPlayerId);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':password', $data['password']);
            $this->db->bind(':userType', 'Academy-Player');
    
            $this->db->execute();
    
            $this->db->commit();
            return true;
    
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Academy player registration error: " . $e->getMessage());
            return false;
        }
    }
    
    
    
}