<?php
class M_PlayerSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }


        public function getPendingPlayerSessions($playerId)
        {
            $this->db->query('SELECT ps.privateSessionId, ps.date,ps.type, ps.startTime, ps.venue,ps.totalAmount, c.name 
                                    FROM privateSession ps
                                    JOIN coach c ON ps.coachId = c.coachId
                                    WHERE ps.status = "Pending"
                                    AND ps.playerId = :playerId
                                    ORDER BY ps.date, ps.startTime;
                                    ');
    
            $this->db->bind(':playerId', $playerId);
    
            if ($this->db->execute()) {
                return $this->db->resultSet();
            } else {
                die("Database query failed.");
            }
        }
    

        public function getUpcomingPlayerSessions($playerId)
        {
            $this->db->query('SELECT ps.date, ps.startTime, ps.type, ps.venue, ps.status,ps.totalAmount, ps.amountPaid, c.name
                                        FROM privateSession ps
                                        JOIN coach c ON ps.coachId = c.coachId
                                        WHERE ps.status != "Pending" AND ps.status != "Completed" AND ps.status != "Cancelled" 
                                        AND ps.playerId = :playerId                          
                                        ORDER BY ps.date, ps.startTime;
                                        ');
    
            $this->db->bind(':playerId', $playerId);
    
            if ($this->db->execute()) {
                return $this->db->resultSet();
            } else {
                die("Database query failed: ");
            }
        }
    
        // Add a method for getting completed sessions
        public function getCompletedPlayerSessions($playerId)
        {
            $this->db->query('SELECT ps.date, ps.startTime, ps.venue,ps.type, ps.totalAmount, c.name
                                        FROM privateSession ps
                                        JOIN coach c ON ps.coachId = c.coachId
                                        WHERE ps.status = "Completed"
                                        AND ps.playerId = :playerId
                                        ORDER BY ps.date, ps.startTime');
    
            $this->db->bind(':playerId', $playerId);
    
            if ($this->db->execute()) {
                return $this->db->resultSet();
            } else {
                die("Database query failed: ");
            }
        }

        public function getCancelledPlayerSessions($playerId)
        {
            $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, ps.status, 
                            p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid,
                            sc.reason, sc.cancelledBy, sc.cancelledAt, sc.refundAmount, sc.refundStatus, sc.refundCollectedAt
                     FROM privateSession ps
                     JOIN player p ON ps.playerId = p.playerId
                     LEFT JOIN coach c ON ps.coachId = c.coachId
                     LEFT JOIN sessionCancellation sc ON ps.privateSessionId = sc.privateSessionId
                     WHERE ps.status = "Cancelled"
                     ORDER BY ps.date, ps.startTime');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
        }
        public function deletePendingSession($sessionId)
        {
            $this->db->query('DELETE FROM privateSession WHERE privateSessionId = :sessionId');
            $this->db->bind(':sessionId', $sessionId);

            if ($this->db->execute()) {
                return true;
            } else {
                die("Database query failed.");
            }
        }

}