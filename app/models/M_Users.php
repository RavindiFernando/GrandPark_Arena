<?php 
  class M_Users {
    private $db;
    public function __construct(){
        $this->db = new Database();
    } 

    public function register($data) {
        $this->db->query('INSERT INTO Users ( userId,email,password,userType,registration_date) VALUES(:userId, :email, :password, :userType,NOW())') ;
        $this->db->bind(':userId', $data['userId']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':userType', $data['userType']);

        if($this->db->execute()) {
            return true;
        }
        else{
            return false;
        }
    }


    /* public function registerAcademyPlayer($data) {
        $this->db->query('INSERT INTO Users (email, password, userType, registration_date) VALUES(:email, :password, :userType, NOW())');
        
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':userType', 'Academy-Player');
    
        if($this->db->execute()) {
            $userId = $this->db->lastInsertId();
            
            // Now insert into academy_players table
            $this->db->query('INSERT INTO academy_players (userId, firstName, lastName, dateOfBirth, gender, contactNumber, parentName, medicalIssues, ageCategory) 
                              VALUES (:userId, :firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :parentName, :medicalIssues, :ageCategory)');
            
            $this->db->bind(':userId', $userId);
            $this->db->bind(':firstName', $data['firstName']);
            $this->db->bind(':lastName', $data['lastName']);
            $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
            $this->db->bind(':gender', $data['gender']);
            $this->db->bind(':contactNumber', $data['contactNumber']);
            $this->db->bind(':parentName', $data['parentName']);
            $this->db->bind(':medicalIssues', $data['medicalIssues']);
            $this->db->bind(':ageCategory', $data['ageCategory']);
            
            if($this->db->execute()) {
                return $userId;
            } else {
                // If academy player insertion fails, delete the user
                $this->db->query('DELETE FROM Users WHERE userId = :userId');
                $this->db->bind(':userId', $userId);
                $this->db->execute();
                return false;
            }
        }
        else{
            return false;
        }
    } */
    
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if($this->db->rowCount() > 0) {
            return true;
        }
        else {
            return false;
        }
    }

    public function login($email, $password) {

        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();
    
        if($row && password_verify($password, $row->password)) {
            return $row;
        } else {
            return false;
        }
    }
    
    public function deleteUser($userId) {
        $this->db->beginTransaction();
        
        try {
            $this->db->query('DELETE FROM users WHERE userId = :userId');
            $this->db->bind(':userId', $userId);
            $this->db->execute();
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            // Log the error
            error_log('Error deleting user: ' . $e->getMessage());
            return false;
        }
    }

    public function storeResetToken($email, $token, $expires) {
        $this->db->query('SELECT * FROM password_resets WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();
        
        if($this->db->rowCount() > 0) {
            $this->db->query('UPDATE password_resets SET token = :token, expires = DATE_ADD(NOW(), INTERVAL 30 MINUTE), created_at = NOW() WHERE email = :email');
        } else {
            $this->db->query('INSERT INTO password_resets (email, token, expires, created_at) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 30 MINUTE), NOW())');
        }
        
        $this->db->bind(':email', $email);
        $this->db->bind(':token', $token);
        
        return $this->db->execute();
    }
    
    public function checkResetToken($token) {
        $this->db->query('SELECT * FROM password_resets WHERE token = :token AND expires > NOW()');
        $this->db->bind(':token', $token);
        $row = $this->db->single();
        
        return $this->db->rowCount() > 0;
    }
    
    public function getEmailFromToken($token) {
        $this->db->query('SELECT email FROM password_resets WHERE token = :token AND expires > NOW()');
        $this->db->bind(':token', $token);
        $row = $this->db->single();
        
        return $row ? $row->email : false;
    }
    
    public function updatePassword($email, $password) {
        $this->db->query('UPDATE Users SET password = :password WHERE email = :email');
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $password);
        
        return $this->db->execute();
    }
    
    public function invalidateToken($token) {
        $this->db->query('DELETE FROM password_resets WHERE token = :token');
        $this->db->bind(':token', $token);
        
        return $this->db->execute();
    }
}