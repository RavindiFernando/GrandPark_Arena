<?php
class M_NetBooking {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }
    
    /* public function getUpcomingPrivateSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime,  ps.status  
                                    FROM privateSession ps
                                    WHERE ps.status NOT IN ( "Completed", "Cancelled")
                                    ORDER BY ps.date, ps.startTime;
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    } */

    public function getBookedSlotsByVenue($venue) {
        // Base query to get all active sessions
        $query = 'SELECT 
                    privateSessionId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime,
                    venue,
                    type as sessionType,
                    status
                  FROM privateSession 
                  WHERE status NOT IN ("Completed", "Cancelled")';
        
        // Add venue filter if venue is provided
        if (!empty($venue)) {
            $query .= ' AND venue = :venue';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        // Bind venue parameter if venue is provided
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
   
    public function addPrivateSession($booking) {
        $this->db->query('INSERT INTO privateSession (
            coachId, playerId, date, startTime, venue, status, type, totalAmount, amountPaid
        ) VALUES (
            NULL, :playerId, :date, :startTime, :venue, :status, :type, :totalAmount, :amountPaid
        )');
    
        $this->db->bind(':playerId', $booking['playerId']);
        $this->db->bind(':date', $booking['date']);
        $this->db->bind(':startTime', $booking['startTime']);
        $this->db->bind(':venue', $booking['venue']);
        $this->db->bind(':status', $booking['status']);
        $this->db->bind(':type', $booking['type']);
        $this->db->bind(':totalAmount', $booking['totalAmount']);
        $this->db->bind(':amountPaid', $booking['amountPaid']);
    
        return $this->db->execute();
    }
}