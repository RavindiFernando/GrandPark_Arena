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
            $tournamentId = trim($_POST['Tournament']);  
            $tournamentName = trim($_POST['TournamentName']);  
            
            // Initialize an empty data array
            $data = [
                'userId' => null,
                'tournamentId' => $tournamentId,
                'tournamentName' => $tournamentName,
                'captainName' => trim($_POST['Captain_Name']),
                'managerName' => trim($_POST['Manager_Name']),
                'category' => trim($_POST['Category']),
                'teamName' => trim($_POST['Team_name']),
                'contactNo' => trim($_POST['Manager_Contact_No']),
                'noOfPlayers' => trim($_POST['No_of_Players']),
                'status' => 'Pending',
                'Manager_Email' => trim($_POST['Manager_Email']),
                'contact_err' => '',
                'email_err' => '',
                'players_err' => '',
                'team_err' => '',
                'tournament_err' => '',
                'category_err' => '',
                'tournaments' => $this->tournamentModel->getCurrentTournaments() // For re-rendering the form
            ];
            
            // Contact Number Validation
            if (!preg_match("/^\d{10}$/", $data['contactNo'])) {
                $data['contact_err'] = 'Invalid contact number. Please enter 10 digits.';
            }
            
            // Email Validation
            if (!filter_var($data['Manager_Email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Invalid email address.';
            }
            
            // Number of Players Validation
            if (!is_numeric($data['noOfPlayers']) || $data['noOfPlayers'] < 1 || $data['noOfPlayers'] > 50) {
                $data['players_err'] = 'Number of players must be between 1 and 50.';
            }
            
            // Team Name Validation - Check for uniqueness
            if ($this->teamModel->checkTeamNameExists($data['teamName'], $data['tournamentId'])) {
                $data['team_err'] = 'Team name already exists in this tournament.';
            }
            
            // Tournament Validation - Check if tournament exists and is open
            if (!$this->tournamentModel->isTournamentOpenForRegistration($data['tournamentId'])) {
                $data['tournament_err'] = 'This tournament is not available for registration.';
            }
            
            // Category Validation - Check if category is not empty and valid
            if (empty($data['category'])) {
                $data['category_err'] = 'Category cannot be empty.';
            }
            
            // Captain Name Validation
            if (empty($data['captainName'])) {
                $data['captain_err'] = 'Captain name cannot be empty.';
            }
            
            // Manager Name Validation
            if (empty($data['managerName'])) {
                $data['manager_err'] = 'Manager name cannot be empty.';
            }
            
            // Check if any errors exist
            if (empty($data['contact_err']) && empty($data['email_err']) && 
                empty($data['players_err']) && empty($data['team_err']) && 
                empty($data['tournament_err']) && empty($data['category_err']) &&
                empty($data['captain_err']) && empty($data['manager_err'])) {
                    
                // If no errors, add the team
                if ($this->teamModel->addTeam($data, $playerId)) {
                    //flash('team_message', 'Team registered successfully!');
                    redirect('teams/index');
                } else {
                    // Database error
                    $data['db_err'] = 'Something went wrong. Please try again.';
                    $this->view('guest/Tournaments/teamRegistration', $data);
                }
            } else {
                // If there are errors, re-render the form with error messages
                $this->view('guest/Tournaments/teamRegistration', $data);
            }
        } else {
            // If not POST, just show the registration form
            $tournaments = $this->tournamentModel->getCurrentTournaments();
            $data = ['tournaments' => $tournaments];
            $this->view('guest/Tournaments/teamRegistration', $data);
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