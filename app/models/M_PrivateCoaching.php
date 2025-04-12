<?php
class M_PrivateCoaching
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }


    public function getCoachDetails() {
        $this->db->query('SELECT coachId, name, chargePerHour,specialties,image FROM coach');
        return $this->db->resultSet();
    }
    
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

    public function getCoachAvailability($coachId, $date = null) {
        // Base query to get coach availability
        $query = 'SELECT 
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime
                  FROM coachAvailability 
                  WHERE coachId = :coachId';
        
        // Add date filter if provided
        if (!empty($date)) {
            $query .= ' AND date = :date';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        // Bind coachId parameter
        $this->db->bind(':coachId', $coachId);
        
        // Bind date parameter if provided
        if (!empty($date)) {
            $this->db->bind(':date', $date);
        }
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
    
    public function getMonthlyAvailability($coachId, $fromDate, $toDate) {
        $query = 'SELECT 
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime
                  FROM coachAvailability 
                  WHERE coachId = :coachId
                  AND date BETWEEN :fromDate AND :toDate
                  ORDER BY date, startTime';
        
        $this->db->query($query);
        $this->db->bind(':coachId', $coachId);
        $this->db->bind(':fromDate', $fromDate);
        $this->db->bind(':toDate', $toDate);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
    
    public function getCoachBookedSessions($coachId, $date) {
        $query = 'SELECT 
                    privateSessionId,
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime,
                    venue,
                    type as sessionType,
                    status
                  FROM privateSession 
                  WHERE coachId = :coachId
                  AND date = :date
                  AND status NOT IN ("Completed", "Cancelled")
                  ORDER BY date, startTime';
        
        $this->db->query($query);
        $this->db->bind(':coachId', $coachId);
        $this->db->bind(':date', $date);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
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