<?php
class M_PrivateCoaching
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPrivateCoaching()
    {
        $this->db->query('SELECT * FROM coach');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " );
        }
    }

    public function addPrivateSession($booking) {
        $this->db->query('INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type) 
                          VALUES (:coachId, :playerId, :date, :startTime, :venue, :status, :type)');
    
        // Bind the parameters
        $this->db->bind(':coachId', $booking['coachId']);
        $this->db->bind(':playerId', $booking['playerId']);
        $this->db->bind(':date', $booking['date']);
        $this->db->bind(':startTime', $booking['startTime']);
        $this->db->bind(':venue', $booking['venue']);
        $this->db->bind(':status', $booking['status']);
        $this->db->bind(':type', $booking['type']);
    
        // Execute the query
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
}