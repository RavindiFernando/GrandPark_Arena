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
}
