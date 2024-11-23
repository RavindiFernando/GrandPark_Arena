<?php 
  class M_Player {
    private $db;
    public function __construct(){
        $this->db = new Database();
    } 

    public function registerPlayer($data) {
        $this->db->query('INSERT INTO Player (firstName, lastName, dateOfBirth, gender, contactNumber, playerType) 
                           VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :playerType)');
        $this->db->bind(':firstName', $data['firstName']);
        $this->db->bind(':lastName', $data['lastName']);
        $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':contactNumber', $data['contactNumber']);
        $this->db->bind(':playerType', $data['playerType']);
    
        if ($this->db->execute()) {
            return $this->db->lastInsertPlayerId(); // Return the last inserted player_id
        } else {
            return false;
        }
    }
  }