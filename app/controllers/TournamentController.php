<?php
require_once APPROOT . '/helpers/auth_check.php';

class TournamentController extends Controller {
    private $tournamentModel;

    public function __construct() {
        authCheck(['Manager']);
        $this->tournamentModel = $this->model('Tournament');
    }

    public function index() {
        $this->view('manager/tournaments/upcomingTournaments');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Initialize data with validation errors
            $data = [
                'tournamentName' => trim($_POST['tournamentName']),
                'category' => trim($_POST['category']),
                'noOfTeams' => trim($_POST['noOfTeams']),
                'startDate' => trim($_POST['startDate']),
                'endDate' => trim($_POST['endDate']),
                'name_err' => '',
                'category_err' => '',
                'teams_err' => '',
                'startDate_err' => '',
                'endDate_err' => ''
            ];
            
            // Validate tournament name
            if(empty($data['tournamentName'])) {
                $data['name_err'] = 'Please enter the tournament name';
            } elseif($this->tournamentModel->tournamentNameExists($data['tournamentName'])) {
                $data['name_err'] = 'A tournament with this name already exists';
            }
            
            // Validate category
            if(empty($data['category'])) {
                $data['category_err'] = 'Please enter the category';
            }
            
            // Validate number of teams
            if(empty($data['noOfTeams']) || !is_numeric($data['noOfTeams']) || $data['noOfTeams'] < 2) {
                $data['teams_err'] = 'Number of teams must be at least 2';
            }
            
            // Validate start date
            if(empty($data['startDate'])) {
                $data['startDate_err'] = 'Please select a start date';
            } elseif(strtotime($data['startDate']) < strtotime(date('Y-m-d'))) {
                $data['startDate_err'] = 'Start date cannot be in the past';
            }
            
            // Validate end date
            if(empty($data['endDate'])) {
                $data['endDate_err'] = 'Please select an end date';
            } elseif(strtotime($data['endDate']) <= strtotime($data['startDate'])) {
                $data['endDate_err'] = 'End date must be after start date';
            }
            
            // Check if all errors are empty
            if(empty($data['name_err']) && empty($data['category_err']) && 
               empty($data['teams_err']) && empty($data['startDate_err']) && 
               empty($data['endDate_err'])) {
                
                // Create tournament and redirect on success
                if ($this->tournamentModel->createTournament($data)) {
                    // flash('tournament_message', 'Tournament created successfully');
                    redirect('tournaments/upcoming');
                    exit; // Ensure script ends after redirect
                } else {
                    $data['db_err'] = 'Something went wrong. Please try again.';
                    $this->view('manager/tournaments/createTournament', $data);
                }
            } else {
                // Load view with errors
                $this->view('manager/tournaments/createTournament', $data);
            }
        } else {
            // Default empty data for GET request
            $data = [
                'tournamentName' => '',
                'category' => '',
                'noOfTeams' => '',
                'startDate' => '',
                'endDate' => '',
                'name_err' => '',
                'category_err' => '',
                'teams_err' => '',
                'startDate_err' => '',
                'endDate_err' => ''
            ];
            
            $this->view('manager/tournaments/createTournament', $data);
        }
    }

    public function getUpcoming() {
        $tournaments = $this->tournamentModel->getUpcomingTournaments();
        return $tournaments;
    }

    // Show edit form
    public function edit($id) {
        $tournament = $this->tournamentModel->getTournamentById($id);
        
        if (!$tournament) {
            flash('tournament_message', 'Tournament not found', 'alert alert-danger');
            redirect('tournaments/upcoming');
        }

        $data = [
            'tournament' => $tournament,
            'name_err' => '',
            'category_err' => '',
            'teams_err' => '',
            'startDate_err' => '',
            'endDate_err' => ''
        ];

        $this->view('manager/tournaments/editTournament', $data);
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $id,
                'tournamentName' => trim($_POST['tournamentName']),
                'category' => trim($_POST['category']),
                'noOfTeams' => trim($_POST['noOfTeams']),
                'startDate' => trim($_POST['startDate']),
                'endDate' => trim($_POST['endDate']),
                'name_err' => '',
                'category_err' => '',
                'teams_err' => '',
                'startDate_err' => '',
                'endDate_err' => ''
            ];
            
            // Validate tournament name
            if(empty($data['tournamentName'])) {
                $data['name_err'] = 'Please enter the tournament name';
            } elseif($this->tournamentModel->tournamentNameExistsExcept($data['tournamentName'], $id)) {
                $data['name_err'] = 'A tournament with this name already exists';
            }
            
            // Validate category
            if(empty($data['category'])) {
                $data['category_err'] = 'Please enter the category';
            }
            
            // Validate number of teams
            if(empty($data['noOfTeams']) || !is_numeric($data['noOfTeams']) || $data['noOfTeams'] < 2) {
                $data['teams_err'] = 'Number of teams must be at least 2';
            }
            
            // Validate dates
            // Note: For updates, we might allow past dates if tournament already started
            if(empty($data['startDate'])) {
                $data['startDate_err'] = 'Please select a start date';
            }
            
            if(empty($data['endDate'])) {
                $data['endDate_err'] = 'Please select an end date';
            } elseif(strtotime($data['endDate']) <= strtotime($data['startDate'])) {
                $data['endDate_err'] = 'End date must be after start date';
            }
            
            // Check if all errors are empty
            if(empty($data['name_err']) && empty($data['category_err']) && 
               empty($data['teams_err']) && empty($data['startDate_err']) && 
               empty($data['endDate_err'])) {
                
                // Update tournament and redirect on success
                if ($this->tournamentModel->updateTournament($data)) {
                    // flash('tournament_message', 'Tournament updated successfully');
                    redirect('tournaments/Table_scheduleMatch');
                    return;
                } else {
                    $data['db_err'] = 'Something went wrong. Please try again.';
                    $data['tournament'] = $this->tournamentModel->getTournamentById($id);
                    $this->view('manager/tournaments/editTournament', $data);
                }
            } else {
                // Load view with errors
                $data['tournament'] = $this->tournamentModel->getTournamentById($id);
                $this->view('manager/tournaments/editTournament', $data);
            }
        } else {
            $this->edit($id); // Re-render form for GET request
        }
    }
    
    // Delete tournament
    public function delete($id) {
        // Check if this is a POST request (for confirmation form)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // If confirmed, delete the tournament
            if ($this->tournamentModel->deleteTournament($id)) {
                // Set flash message for success
                // flash('tournament_message', 'Tournament deleted successfully');
            } else {
                // Set flash message for error
                flash('tournament_message', 'Something went wrong, tournament could not be deleted', 'alert alert-danger');
            }
            redirect('tournaments/Table_scheduleMatch');
            return;
        }
        
        // If not a POST request, show confirmation page
        $tournament = $this->tournamentModel->getTournamentById($id);
        
        if (!$tournament) {
            flash('tournament_message', 'Tournament not found', 'alert alert-danger');
            redirect('tournaments/upcoming');
        }
        
        $data = [
            'tournament' => $tournament
        ];
        
        $this->view('manager/tournaments/deleteTournament', $data);
    }
    
    // API endpoint to check if tournament name exists
    public function checkTournamentName() {
        // Only handle GET requests
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            header('Content-Type: application/json');
            
            if (isset($_GET['name'])) {
                $name = trim($_GET['name']);
                $id = isset($_GET['id']) ? $_GET['id'] : null;
                
                if ($id) {
                    $exists = $this->tournamentModel->tournamentNameExistsExcept($name, $id);
                } else {
                    $exists = $this->tournamentModel->tournamentNameExists($name);
                }
                
                echo json_encode(['exists' => $exists]);
                return;
            }
            
            echo json_encode(['error' => 'Name parameter required']);
        }
    }
}