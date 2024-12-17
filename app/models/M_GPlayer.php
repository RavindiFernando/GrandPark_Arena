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
    
    
}

