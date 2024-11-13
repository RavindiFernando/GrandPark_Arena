<?php
class ScheduleModel {
    private $db;

    public function __construct()
    {
        $this->db = new Database(); // Assuming Database class handles the connection
    }

    // Clear the current schedule
    public function clearSchedule()
    {
        $this->db->query("TRUNCATE TABLE academy_schedule");
        return $this->db->execute();
    }

    // Insert a new schedule
    public function insertSchedule($day, $time_slot, $age_category)
    {
        $this->db->query("INSERT INTO academy_schedule (day, time_slot, age_category) VALUES (:day, :time_slot, :age_category)");
        $this->db->bind(':day', $day);
        $this->db->bind(':time_slot', $time_slot);
        $this->db->bind(':age_category', $age_category);

        return $this->db->execute();
    }
}
?>
