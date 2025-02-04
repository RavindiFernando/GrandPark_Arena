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
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'tournamentName' => trim($_POST['tournamentName']),
                'category' => trim($_POST['category']), 
                'noOfTeams' => trim($_POST['noOfTeams']),
                'startDate' => trim($_POST['startDate']),
                'endDate' => trim($_POST['endDate'])
            ];

            if($this->tournamentModel->createTournament($data)) {
                redirect('tournaments/upcoming');
            }
        }
        $this->view('manager/tournaments/createTournament');
    }

    public function getUpcoming() {
        $tournaments = $this->tournamentModel->getUpcomingTournaments();
        return $tournaments;
    }
}