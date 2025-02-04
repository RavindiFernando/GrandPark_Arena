<?php
class Tournaments extends Controller {
    private $tournamentModel;

    public function __construct() {
        $this->tournamentModel = $this->model('M_Tournaments');
    }

    public function index() {
        $upcomingTournaments = $this->tournamentModel->getUpcomingTournaments();
        echo "Data received from model:";
        var_dump($upcomingTournaments); // Verify data at controller level
        
        $data = [
            'upcoming_tournaments' => $upcomingTournaments
        ];
        
        $this->view('manager/tournaments/upcomingTournaments', $data);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'tournament_name' => trim($_POST['Tournament_name']),  // Corrected key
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

    public function managerView() {
        $upcomingTournaments = $this->tournamentModel->getUpcomingTournaments();
        var_dump($upcomingTournaments); // This will show us the data being fetched
        
        $data = [
            'upcoming_tournaments' => $upcomingTournaments
        ];
        
        $this->view('manager/tournaments/upcomingTournaments', $data);
    }
}
?>
