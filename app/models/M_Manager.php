<?php
class M_Manager {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function addManager($data) {
        // First, insert into the managers table
        $this->db->query('INSERT INTO manager (name, contactNumber, profileImage) 
                          VALUES (:name, :contactNumber, :profileImage)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':contactNumber', $data['contactNumber']);
        $this->db->bind(':profileImage', isset($data['profileImage']) ? $data['profileImage'] : 'uploads/managers/default.png');
    
        // Execute managers table insert
        if (!$this->db->execute()) {
            return false; // If managers insert fails, return false
        }
        
        // Get the last inserted manager ID
        $this->db->query('SELECT managerId FROM manager WHERE name = :name AND contactNumber = :contactNumber ORDER BY managerId DESC LIMIT 1');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':contactNumber', $data['contactNumber']);
        
        $result = $this->db->single();
        
        if (!$result) {
            return false; // If we can't get the manager ID, return false
        }
        
        $managerId = $result->managerId;
        
        // Then insert into users table with the retrieved ID
        $this->db->query('INSERT INTO users (userId, email, password, userType,registration_date) 
                          VALUES (:userId, :email, :password, :userType, NOW())');
        
        $this->db->bind(':userId', $managerId);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':userType', 'Manager');
        
        // Execute users table insert
        return $this->db->execute();
    }
    

    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function lastInsertId() {
        return $this->db->lastInsertId(); // Optional, might not be needed since you're manually fetching the playerId
    }

    public function getAllManagers() {
        $this->db->query('SELECT m.*, u.email 
                          FROM manager m 
                          JOIN users u ON m.managerId = u.userId 
                          WHERE u.userType = "Manager" 
                          ORDER BY u.registration_date DESC');
        
        return $this->db->resultSet();
    }
    
    public function deleteManager($id) {
        // Start a transaction to ensure both deletes succeed or fail together
        $this->db->beginTransaction();
        
        try {
            // First delete from users table
            $this->db->query('DELETE FROM users WHERE userId = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();
            
            // Then delete from managers table
            $this->db->query('DELETE FROM manager WHERE managerId = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();
            
            // If we got here, both deletes succeeded, so commit the transaction
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            // Something went wrong, rollback the transaction
            $this->db->rollBack();
            // You might want to log the error here
            error_log('Error deleting manager: ' . $e->getMessage());
            return false;
        }
    }
    
}
