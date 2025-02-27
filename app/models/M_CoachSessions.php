<?php
class M_CoachSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPendingCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, p.firstName, p.lastName
                                FROM privateSession ps
                                JOIN player p ON ps.playerId = p.playerId
                                WHERE ps.status = "Pending"
                                AND ps.coachId = :coachId
                                ORDER BY ps.date, ps.startTime;
                                ');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed.");
        }
    }

        // Add a method for getting upcoming sessions
    public function getUpcomingCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName,  ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE ps.status NOT IN ("Pending", "Completed", "Cancelled")
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date, ps.startTime;
                                    ');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    // Add a method for getting completed sessions
    public function getCompletedCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.date, ps.startTime, ps.venue, p.firstName, p.lastName, ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE ps.status = "Completed"
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date, ps.startTime');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    public function getCancelledCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.date, ps.startTime, ps.venue, p.firstName, p.lastName, sc.reason, sc.cancelledBy, ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    LEFT JOIN sessionCancellation sc ON ps.privateSessionId = sc.privateSessionId
                                    WHERE ps.status = "Cancelled"
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date, ps.startTime');

        $this->db->bind(':coachId', $coachId);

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

}