<?php
class M_Player {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function registerPlayer($data) {
        try {
            $this->db->beginTransaction();

            $this->db->query('INSERT INTO Player (firstName, lastName, dateOfBirth, gender, contactNumber, playerType) 
                               VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :playerType)');
            $this->db->bind(':firstName', $data['firstName']);
            $this->db->bind(':lastName', $data['lastName']);
            $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
            $this->db->bind(':gender', $data['gender']);
            $this->db->bind(':contactNumber', $data['contactNumber']);
            $this->db->bind(':playerType', $data['playerType']);

            // Execute the query
            if ($this->db->execute()) {
                echo '<pre>Insert Query Executed Successfully</pre>';
            } else {
                echo '<pre>Insert Query Failed</pre>';
            }

            $this->db->query('SELECT playerId FROM Player ORDER BY playerId DESC LIMIT 1');
            $lastInsertedRow = $this->db->single();
            $lastInsertedPlayerId = $lastInsertedRow->playerId;

            echo 'Last Inserted Player ID: ' . $lastInsertedPlayerId;

            if ($lastInsertedPlayerId) {
                $this->db->query('INSERT INTO Users (userId, email, password, userType, registration_date) 
                                  VALUES(:userId, :email, :password, :userType, NOW())');
                $this->db->bind(':userId', $lastInsertedPlayerId); 
                $this->db->bind(':email', $data['email']);
                $this->db->bind(':password', $data['password']);
                $this->db->bind(':userType', 'General-Player');
                $this->db->execute();
            }

            $this->db->commit();
            return $lastInsertedPlayerId; 

        } catch (Exception $e) {
            // Rollback transaction in case of an error
            $this->db->rollback();
            echo '<pre>Error: ' . $e->getMessage() . '</pre>';
            return false; // Handle error
        }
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

    public function getPlayerById($playerId) {
        $this->db->query('SELECT p.*, u.email, u.userType 
                         FROM player p 
                         JOIN users u ON p.playerId = u.userId 
                         WHERE p.playerId = :playerId');
        $this->db->bind(':playerId', $playerId);
        
        return $this->db->single();
    }
    
    public function lastInsertId() {
        return $this->db->lastInsertId(); 
    }

    public function searchGeneralPlayers($searchTerm) {
        $this->db->query("SELECT p.playerId as playerId, p.firstName, p.lastName, 'General-Player' as playerType 
                         FROM player p 
                         LEFT JOIN academyplayer ap ON p.playerId = ap.playerId 
                         WHERE (p.firstName LIKE :searchTerm OR p.lastName LIKE :searchTerm) 
                         AND ap.playerId IS NULL
                         ORDER BY p.firstName, p.lastName");
        
        $this->db->bind(':searchTerm', '%' . $searchTerm . '%');
        
        return $this->db->resultSet();
    }
    
}
