<!-- model file -->
<?php
class Schedule {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSchedule() {
        $this->db->query('SELECT * FROM academy_schedule');
        return $this->db->resultSet();
    }

    public function updateSchedule($scheduleData) {
        // Clear existing schedule
        $this->db->query('DELETE FROM academy_schedule');
        $this->db->execute();
        
        // Insert new schedule data
        foreach ($scheduleData as $item) {
            $this->db->query('INSERT INTO academy_schedule (day, time_slot, age_category) 
                             VALUES (:day, :time_slot, :age_category)');
            
            $this->db->bind(':day', $item['day']);
            $this->db->bind(':time_slot', $item['time_slot']);
            $this->db->bind(':age_category', $item['age_category']);
            
            if (!$this->db->execute()) {
                return false;
            }
        }
        return true;
    }
    
}
