<?php

class Team extends Controller {
    private $teamModel;
    private $tournamentModel;

    public function __construct() {
        // Load the M_Team model
        $this->teamModel = $this->model('M_Team');
        $this->tournamentModel = $this->model('Tournament');
    }

    // Show the team registration form
    public function index() {
        $tournaments = $this->tournamentModel->getCurrentTournaments(); // Fetch current tournaments from the database
        $data = [
            'tournaments' => $tournaments
        ];
        $this->view('guest/Tournaments/teamRegistration', $data);
    }
    
    // Register a new team
    public function register() {
        $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get tournament ID and name from the POST data
            $tournamentId = trim($_POST['Tournament']);  // Tournament ID
            $tournamentName = trim($_POST['TournamentName']);  // Tournament Name
    
            // Fetch tournament details from the database
            //$tournament = $this->teamModel->getTournamentById($tournamentId);  // You may still want to fetch the tournament from DB
    
            $data = [
                'userId' => null,
                'tournamentId' => $tournamentId,
                'tournamentName' => $tournamentName,  // Use the passed tournament name
                'captainName' => trim($_POST['Captain_Name']),
                'managerName' => trim($_POST['Manager_Name']),
                'category' => trim($_POST['Category']),
                'teamName' => trim($_POST['Team_name']),
                'contactNo' => trim($_POST['Manager_Contact_No']),
                'noOfPlayers' => trim($_POST['No_of_Players']),
                'status' => 'Pending',
                'Manager_Email'=>trim($_POST['Manager_Email']),
                'contact_err' => ''
            ];
            if (!preg_match("/^\d{10}$/", $data['contactNo'])) {
                $data['contact_err'] = 'Invalid contact number.';
                $this->view('guest/Tournaments/teamRegistration',$data);
                return;
            }
    
            if ($this->teamModel->addTeam($data,$playerId)) {
                //flash('team_message', 'Team registered successfully!');
                redirect('teams/index');
            } else {
                //flash('team_message', 'Failed to register the team.', 'alert alert-danger');
                redirect('teams/index');
            }
        } else {
            $this->view('guest/Tournaments/teamRegistration');
        }
    }
    
    // Show all pending teams
    public function pendingTeams() {
        $teams = $this->teamModel->getPendingTeams();
        $data = [
            'pendingTeams' => $teams
        ];
        $this->view('manager/teams/pending', $data);
    }

    // Approve a team
    public function approve($teamId) {
        if ($this->teamModel->approveTeam($teamId)) {
            flash('team_message', 'Team approved successfully!');
        } else {
            flash('team_message', 'Failed to approve the team.', 'alert alert-danger');
        }
        redirect('teams/pendingTeams');
    }

    // Decline a team
    public function decline($teamId) {
        if ($this->teamModel->declineTeam($teamId)) {
            flash('team_message', 'Team declined successfully!');
        } else {
            flash('team_message', 'Failed to decline the team.', 'alert alert-danger');
        }
        redirect('teams/pendingTeams');
    }

    public function acceptedTeams() {
        $teams = $this->teamModel->getAcceptedTeams();
        $data = [
            'acceptedTeams' => $teams
        ];
        $this->view('manager/tournaments/addTeams', $data); // Note: Check case sensitivity in path
    }
}