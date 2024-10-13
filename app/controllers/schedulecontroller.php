<?php
require_once '../models/schedulemodel.php';

class ScheduleController {
    private $model;

    public function __construct($dbConnection) {
        $this->model = new ScheduleModel($dbConnection);
    }

    // Handle the schedule update
    public function updateSchedule() {
        $data = json_decode(file_get_contents("php://input"), true);

        // Clear the current schedule
        $this->model->clearSchedule();

        // Insert the new schedule
        foreach ($data as $row) {
            $this->model->insertSchedule($row['day'], $row['time'], $row['age_category']);
        }

        // Send success response
        echo json_encode(["success" => true]);
    }
}

// Initialize the controller and update the schedule
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gpa_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create and use controller
$controller = new ScheduleController($conn);
$controller->updateSchedule();

$conn->close();
?>
