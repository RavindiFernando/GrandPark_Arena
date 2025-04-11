<?php
class M_CoachAvailability
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }
    public function getAvailability($coachId)
    {
        error_log("Fetching availability for coach ID: " . $coachId);
        $this->db->query('SELECT * FROM coachAvailability WHERE coachId = :coachId');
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
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime,  ps.status  
                                    FROM privateSession ps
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
    
    public function addAvailability($availability)
    {
        $this->db->query('INSERT INTO coachAvailability (coachId, date, startTime) VALUES (:coachId, :date, :startTime)');
        $this->db->bind(':coachId', $availability['coachId']);
        $this->db->bind(':date', $availability['date']);
        $this->db->bind(':startTime', $availability['startTime']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
    public function removeAvailability($availability){
        $this->db->query('DELETE FROM coachAvailability WHERE coachId = :coachId AND date = :date AND startTime = :startTime');
        $this->db->bind(':coachId', $availability['coachId']);
        $this->db->bind(':date', $availability['date']);
        $this->db->bind(':startTime', $availability['startTime']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}