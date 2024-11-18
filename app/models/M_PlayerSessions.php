<?php
class M_CoachSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPendingCoachSessions($playerId)
    {
        $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, p.firstName, p.lastName
                                FROM privateSession ps
                                JOIN player p ON ps.playerId = p.playerId
                                WHERE ps.status = "Pending"
                                AND ps.coachId = :coachId
                                ORDER BY ps.date, ps.startTime;
                                ');

        $this->db->bind(':playerId', $playerId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed.");
        }
    }

        // Add a method for getting upcoming sessions
    public function getUpcomingCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE (ps.status = "Paid" OR ps.status = "Unpaid")
                                    AND ps.coachId = :coachId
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
    public function getCompletedCoachSessions($playerId)
    {
        $this->db->query('SELECT ps.date, ps.startTime, ps.venue, p.firstName, p.lastName
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE ps.status = "Completed"
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date, ps.startTime');

        $this->db->bind(':playerId', $playerId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    public function cancelPendingSession($sessionId, )
    {
        $this->db->query('UPDATE privateSession
                                SET status = :status
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':status', );
        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }

}