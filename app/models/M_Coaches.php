<?php
class M_Coaches {
    private $db;
    private $lastError = '';

    public function __construct() {
        $this->db = new Database();
    }

    public function addCoach($data) {
        try {
            $this->lastError = '';
            
            // Print connection info for debugging
            $this->lastError .= "Attempting database connection...\n";
            
            if (!$this->db->beginTransaction()) {
                $this->lastError .= "Failed to start transaction.\n";
                return false;
            }
            
            $this->lastError .= "Transaction started. Inserting coach data...\n";
            
            // First, insert into Coach table
            $this->db->query('INSERT INTO coach (name, chargePerHour, specialties, credentials, description, contactNo, image) 
                             VALUES (:name, :chargePerHour, :specialties, :credentials, :description, :contactNo, :image)');
            
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':chargePerHour', $data['chargePerHour']);
            $this->db->bind(':specialties', $data['specialties']);
            $this->db->bind(':credentials', $data['credentials']);
            $this->db->bind(':description', $data['description']);
            $this->db->bind(':contactNo', $data['contactNumber']);
            $this->db->bind(':image', $data['profileImage']);
    
            if (!$this->db->execute()) {
                $this->lastError .= "Failed to insert coach data into the Coach table.\n";
                $this->db->rollback();
                return false;
            }
            
            $this->lastError .= "Coach data inserted. Getting new coach ID...\n";
            
            // Get the newly generated coachId
            $this->db->query('SELECT coachId FROM coach WHERE name = :name AND contactNo = :contactNo ORDER BY coachId DESC LIMIT 1');
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':contactNo', $data['contactNumber']);
            
            $result = $this->db->single();
            
            if (!$result) {
                $this->lastError .= "Failed to retrieve generated coach ID.\n";
                $this->db->rollback();
                return false;
            }
            
            $coachId = $result->coachId;
            $this->lastError .= "Coach ID retrieved: $coachId. Inserting user data...\n";
            
            // Insert into Users table with the coach ID
            $this->db->query('INSERT INTO users (userId, email, password, userType) 
                             VALUES(:userId, :email, :password, :userType)');
            
            $this->db->bind(':userId', $coachId);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':password', $data['password']);
            $this->db->bind(':userType', 'Coach');
            
            if (!$this->db->execute()) {
                $this->lastError .= "Failed to insert user data for coach.\n";
                $this->db->rollback();
                return false;
            }
    
            $this->lastError .= "User data inserted. Committing transaction...\n";
            
            // If we got here, both insertions were successful
            if (!$this->db->commit()) {
                $this->lastError .= "Failed to commit transaction.\n";
                return false;
            }
            
            $this->lastError .= "Transaction committed successfully.\n";
            return true;
    
        } catch (Exception $e) {
            // Store the exception message
            $this->lastError = 'Exception in addCoach: ' . $e->getMessage() . "\n" . $e->getTraceAsString();
            
            // Rollback transaction on exception
            $this->db->rollback();
            return false;
        }
    }
    
    // Method to get the last error
    public function getLastError() {
        return $this->lastError;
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
