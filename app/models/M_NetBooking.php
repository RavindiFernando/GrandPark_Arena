<?php
class M_NetBooking
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }
    

    public function addPrivateSession($booking) {
        $this->db->query('INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type, totalAmount,amountPaid) 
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
        $this->db->bind(':amountPaid', $booking['amountPaid']);
    
        // Execute the query
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
}