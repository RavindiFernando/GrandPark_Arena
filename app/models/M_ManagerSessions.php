<?php
class M_ManagerSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Add this to your M_ManagerSessions model

        // Add a method for getting upcoming sessions
    public function getUpcomingManagerSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    LEFT JOIN coach c ON ps.coachId = c.coachId
                                    WHERE ps.status NOT IN ("Completed", "Cancelled")
                                    ORDER BY ps.date, ps.startTime;
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    // Add a method for getting completed sessions
    public function getCompletedManagerSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid
                                FROM privateSession ps
                                JOIN player p ON ps.playerId = p.playerId
                                LEFT JOIN coach c ON ps.coachId = c.coachId
                                WHERE ps.status = "Completed"
                                ORDER BY ps.date, ps.startTime;
                                ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    public function getCancelledManagerSessions()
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

    public function updateSessionStatus($sessionId, $status)
    {
        $this->db->query('UPDATE privateSession
                                SET status = :status
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':status', $status);
        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }
    
    public function updateAmountPaid($sessionId)
    {
        $this->db->query('UPDATE privateSession
                                SET amountPaid = totalAmount
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }

    public function updateRefundStatus($sessionId)
    {
        $this->db->query('UPDATE sessionCancellation
                                SET refundStatus = "Collected"
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }

    public function updateSessionCancellation($privateSessionId, $cancelledAt, $cancelledBy, $reason, $refundAmount, $refundStatus, $refundCollectedAt)
{
    
        $this->db->query('INSERT INTO sessionCancellation
                          (privateSessionId, cancelledAt, cancelledBy, reason, refundAmount, refundStatus, refundCollectedAt)
                          VALUES (:privateSessionId, :cancelledAt, :cancelledBy, :reason, :refundAmount, :refundStatus, :refundCollectedAt)');

        $this->db->bind(':privateSessionId', $privateSessionId);
        $this->db->bind(':cancelledAt', $cancelledAt);
        $this->db->bind(':cancelledBy', $cancelledBy);
        $this->db->bind(':reason', $reason);
        $this->db->bind(':refundAmount', $refundAmount);
        $this->db->bind(':refundStatus', $refundStatus);
        $this->db->bind(':refundCollectedAt', $refundCollectedAt);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed during insert.");
        }
    }
}
