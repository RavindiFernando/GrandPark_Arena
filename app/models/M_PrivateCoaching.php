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

    public function getCoachDetails() {
        $this->db->query('SELECT coachId, name, chargePerHour FROM coach');
        return $this->db->resultSet();
    }
    
    public function getCoachHourlyRate($coachId) {
        $this->db->query('SELECT chargePerHour FROM coach WHERE coachId = :coachId');
        $this->db->bind(':coachId', $coachId);
        return $this->db->single();
    }

    public function addPrivateSession($booking) {
        $this->db->query('INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type, totalAmount) 
                          VALUES (:coachId, :playerId, :date, :startTime, :venue, :status, :type, :totalAmount)');
    
        // Bind the parameters
        $this->db->bind(':coachId', $booking['coachId']);
        $this->db->bind(':playerId', $booking['playerId']);
        $this->db->bind(':date', $booking['date']);
        $this->db->bind(':startTime', $booking['startTime']);
        $this->db->bind(':venue', $booking['venue']);
        $this->db->bind(':status', $booking['status']);
        $this->db->bind(':type', $booking['type']);
        $this->db->bind(':totalAmount', $booking['totalAmount']);
    
        // Execute the query
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
}