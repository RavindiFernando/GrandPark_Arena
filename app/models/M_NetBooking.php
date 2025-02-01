<?php
class M_NetBooking {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }
    
    public function getBookedSlots($venue) {
        $query = "
            (SELECT 
                date,
                TIME_FORMAT(startTime, '%H:%i') as startTime,
                TIME_FORMAT(ADDTIME(startTime, 
                    CASE 
                        WHEN sessionDuration = '2 hours' THEN '02:00:00'
                        ELSE '01:00:00'
                    END
                ), '%H:%i') as endTime,
                'academy' as sessionType,
                venue
            FROM academySession 
            WHERE venue = :venue
                AND date >= CURDATE()
                AND status NOT IN ('Cancelled', 'Rejected'))
            UNION ALL
            (SELECT 
                date,
                TIME_FORMAT(startTime, '%H:%i') as startTime,
                TIME_FORMAT(ADDTIME(startTime, '01:00:00'), '%H:%i') as endTime,
                'private' as sessionType,
                venue
            FROM privateSession 
            WHERE venue = :venue
                AND date >= CURDATE()
                AND status NOT IN ('Cancelled', 'Rejected'))
            ORDER BY date, startTime
        ";
    
        $this->db->query($query);
        $this->db->bind(':venue', $venue);
        return $this->db->resultSet();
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