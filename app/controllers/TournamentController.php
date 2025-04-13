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
            $data = [
                'tournamentName' => trim($_POST['tournamentName']),
                'category' => trim($_POST['category']),
                'noOfTeams' => trim($_POST['noOfTeams']),
                'startDate' => trim($_POST['startDate']),
                'endDate' => trim($_POST['endDate']),
            ];

            // Create tournament and redirect on success
            if ($this->tournamentModel->createTournament($data)) {
                redirect('tournaments/upcoming');
                exit; // Ensure script ends after redirect
            }
        }

        // Only load view if not a POST or if save failed
        $this->view('manager/tournaments/createTournament');
    }

    public function getUpcoming() {
        $tournaments = $this->tournamentModel->getUpcomingTournaments();
        return $tournaments;
    }

    // Show edit form
    public function edit($id) {
        $tournament = $this->tournamentModel->getTournamentById($id);
        
        if (!$tournament) {
            redirect('tournament/index');
        }

        $data = [
            'tournament' => $tournament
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
            ];
    
            if ($this->tournamentModel->updateTournament($data)) {
                // Change the redirect to point to your tournament listing route
                redirect('tournaments/upcoming');
                return;
            }
        }
        $this->edit($id); // Re-render form if update fails
    }
}