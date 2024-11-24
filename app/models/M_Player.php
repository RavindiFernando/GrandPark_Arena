<?php 
  class M_Player {
    private $db;
    public function __construct(){
        $this->db = new Database();
    } 

    public function registerPlayer($data) {

        try {
            $this->db->beginTransaction();

            $this->db->query('INSERT INTO Player (firstName, lastName, dateOfBirth, gender, contactNumber, playerType ) 
                           VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :playerType)');
            $this->db->bind(':firstName', $data['firstName']);
            $this->db->bind(':lastName', $data['lastName']);
            $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
            $this->db->bind(':gender', $data['gender']);
            $this->db->bind(':contactNumber', $data['contactNumber']);
            $this->db->bind(':playerType', $data['playerType']);
            $this->db->execute();
            
            /* if ($this->db->execute()) {
                return $this->db->lastInsertPlayerId(); // Return the last inserted player_id
            } else {
                return false;
            }*/

            // Get the last inserted player ID
            $playerId =  $this->lastInsertId();
            echo '<pre>'; print_r($data); echo '</pre>'; exit(); // Return the player ID after insertion
            
            
            if($playerId) {
                $this->db->query('INSERT INTO Users ( userId,email,password,userType) VALUES(:userId, :email, :password, :userType)') ;
                $this->db->bind(':userId', $playerId);
                $this->db->bind(':email', $data['email']);
                $this->db->bind(':password', $data['password']);
                $this->db->bind(':userType', $data['userType']);
                $this->db->execute();
        

                
            }
            $this->db->commit();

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

        if($this->db->rowCount() > 0) {
            return true;
        }
        else {
            return false;
        }
    }

    public function lastInsertId() {
        
        return $this->db->lastInsertId();
    }
  }