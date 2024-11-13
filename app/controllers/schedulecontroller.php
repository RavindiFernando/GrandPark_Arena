
<?php
class ScheduleController extends Controller
{


    // Constructor initializes the model
    public function __construct()
    {
        $this->scheduleModel = $this->model('schedulemodel');
    }

    public function index() {
        $this->view('manager/academy/academyschedule');
    }

    // Handle schedule update
    public function updateSchedule()
    {
        // Fetch input data as JSON
        $data = json_decode(file_get_contents("php://input"), true);

        // Validate input data
        if (!empty($data)) {
            // Clear the current schedule
            $this->scheduleModel->clearSchedule();

            // Insert the new schedule
            foreach ($data as $row) {
                $this->scheduleModel->insertSchedule($row['day'], $row['time'], $row['age_category']);
            }

            // Return success response in JSON format
            header('Content-Type: application/json');
            echo json_encode(["success" => true]);
        } else {
            // Return error response for invalid data
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid or empty data']);
        }
    }

    // Optional: You can add a method to fetch and display the schedule if needed
    public function viewSchedule()
    {
        // Fetch the schedule data from the model
        $scheduleData = $this->scheduleModel->getSchedule();

        // Pass data to the view (optional, depending on whether you want to display it on the frontend)
        $data = ['schedule' => $scheduleData];

        // Load the view (create a corresponding view file if necessary)
        $this->view('schedule/view', $data);
    }
}
