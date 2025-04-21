<?php
class M_ManageSchedule
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }
    
    public function getBlockedSlots()
    {
        error_log("Fetching availability for coach ID: " );
        $this->db->query('SELECT * FROM blockedSlots ');

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed.");
        }
    }

    public function getSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime,  ps.venue 
                                    FROM privateSession ps
                                    WHERE ps.status NOT IN ("Completed", "Cancelled")
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }  

    public function getEvents()
    {
        $this->db->query('SELECT e.eventId,e.date, e.time_from, e.time_to
                                    FROM event e
                                    WHERE e.status IN ("Confirmed", "Paid")
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }  

    public function getVenues() {
        $this->db->query("SELECT * FROM venue ORDER BY id");
        return $this->db->resultSet();
    }

    public function addSlot($slot)
    {
        $this->db->query('INSERT INTO blockedSlots (venue, date, startTime, reason) VALUES (:venue, :date, :startTime, :reason)');
        $this->db->bind(':venue', $slot['venue']);
        $this->db->bind(':date', $slot['date']);
        $this->db->bind(':startTime', $slot['startTime']);
        $this->db->bind(':reason', $slot['reason']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
    public function removeSlot($slot){
        $this->db->query('DELETE FROM blockedSlots WHERE venue = :venue AND date = :date AND startTime = :startTime');
        $this->db->bind(':venue', $slot['venue']);
        $this->db->bind(':date', $slot['date']);
        $this->db->bind(':startTime', $slot['startTime']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}