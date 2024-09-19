<?php
class ScheduleModel {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Clear the current schedule
    public function clearSchedule() {
        $this->conn->query("TRUNCATE TABLE academy_schedule");
    }

    // Insert a new schedule
    public function insertSchedule($day, $time_slot, $age_category) {
        $stmt = $this->conn->prepare("INSERT INTO academy_schedule (day, time_slot, age_category) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $day, $time_slot, $age_category);
        $stmt->execute();
        $stmt->close();
    }
}
?>
