<?php

class ManagerTeam extends Controller {
    private $teamModel;

    public function __construct() {
        // Load the M_Team model
        $this->teamModel = $this->model('M_Team');
    }

    // Show the team registration form
    public function index() {
        $tournaments = $this->teamModel->getTournaments2(); // Fetch tournaments from the database
        $data = [
            'tournaments' => $tournaments
        ];
 

        $this->view('manager/Tournaments/teamApproval', $data);
    }

    public function deleteTeam($teamId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate $teamId
            $teamId = filter_var($teamId, FILTER_SANITIZE_NUMBER_INT);
    
            // Perform the delete query
            if ($this->teamModel->declineTeam($teamId)) {
                http_response_code(200); // Success
                echo json_encode(["message" => "Team deleted successfully"]);
            } else {
                http_response_code(500); // Server error
                echo json_encode(["message" => "Failed to delete team"]);
            }
        } else {
            http_response_code(405); // Method not allowed
        }
    }

    public function confirmTeam($teamId)
    {
        // Ensure the request is POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize the team ID
            $teamId = filter_var($teamId, FILTER_SANITIZE_NUMBER_INT);

            

            // Update team status to 'confirmed'
            if ($this->teamModel->updateTeamStatus($teamId, 'confirmed')) {
                http_response_code(200);
                echo json_encode(['message' => 'Team confirmed successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Failed to confirm the team']);
            }
        } else {
            http_response_code(405); // Method not allowed
            echo json_encode(['message' => 'Invalid request method']);
        }
    }

    public function getUpcomingTournaments()
    {
        // Ensure the request is GET
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Get upcoming tournaments from the model
            $tournaments = $this->teamModel->getUpcomingTournaments();
            
            // Set the response header to JSON
            header('Content-Type: application/json');
            
            if ($tournaments) {
                echo json_encode($tournaments);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No upcoming tournaments found']);
            }
        } else {
            http_response_code(405); // Method not allowed
            echo json_encode(['message' => 'Invalid request method']);
        }
    }

}

?>