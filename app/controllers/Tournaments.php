<?php
class Tournaments extends Controller {
    private $tournamentModel;
    
    public function __construct() {
        $this->tournamentModel = $this->model('M_Tournaments');
    }

    public function index() {
        // Fetch all tournaments
        $tournaments = $this->tournamentModel->getTournaments();
        
        $data = [
            'tournaments' => $tournaments
        ];
        
        $this->view('manager/tournaments/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'tournament_name' => trim($_POST['Tournament_name']),
                'category' => trim($_POST['Category']),
                'no_of_teams' => trim($_POST['No_of_Teams']),
                'start_date' => trim($_POST['StartDate']),
                'end_date' => trim($_POST['EndDate'])
            ];

            if ($this->tournamentModel->createTournament($data)) {
                redirect('tournaments/index');
            } else {
                die('Something went wrong');
            }
        } else {
            $this->view('manager/tournaments/createTournament');
        }
    }
    
}
