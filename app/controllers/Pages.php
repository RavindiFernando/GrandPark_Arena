<?php
class Pages extends Controller
{
    
private $pagesModel;
    public function __construct()
    {
        $this->pagesModel = $this->model('M_Pages');
    }

    public function index()
    {
        $this->view('common/home/home');
    }

    public function about()
    {
        // Fetch users from the model
        $users = $this->pagesModel->getUsers();
        // Prepare data for the view
        $data = [
            'users' => $users
        ];
        // Load the view with data
        $this->view('v_about', $data);
    }



    public function netBooking()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/sessions/netBooking.php';
    }


    // In PagesController.php or a relevant controller
    public function academystore()
    {
        $inventoryModel = $this->model('M_Inventory');
        $products = $inventoryModel->getAllItems();



        $data = [
            'products' => $products ?? []
        ];

        $this->view('academy-player/academy/academystore', $data);
    }


    public function payfee()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/payfee.php';
    }





    public function academyplayerhome()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/academyplayerhomepage.php';
    }

    public function paybill()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/paybill.php';
    }




    public function academyprofile()
    {

        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/academyProfile.php';
    }



    public function generalprofile()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/general-player/generalProfile.php';
    }

    public function coachprofile()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/coach/coachProfile.php';
    }

    public function managerhome()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/manager/academy/managerhomepage.php';
    }


    public function paymentCheckOut()
    {
        if (isset($_GET['items'])) {
            $_SESSION['selected_cart_items'] = explode(',', $_GET['items']);
        }

        $total = isset($_GET['total']) ? $_GET['total'] : null;
        $_SESSION['cart_total'] = $total;

        $data = [
            'total' => $total
        ];

        $this->view('academy-player/academy/payment', $data);
    }





    public function paymenthistory()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/manager/academy/payment.php';
    }

    public function managerorderhistory()
    {
        $managerOrderModel = $this->model('ManagerOrderModel');
        $orders = $managerOrderModel->getAllOrders();

        $data = [
            'orders' => $orders
        ];

        $this->view('manager/academy/orderhistory', $data);
    }

    public function updateOrderStatus()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['orderId'];
            $newStatus = $_POST['status'];

            $managerOrderModel = $this->model('ManagerOrderModel');
            $success = $managerOrderModel->updateOrderStatus($orderId, $newStatus);

            echo json_encode(['success' => $success]);
            exit;
        }
    }


    public function manageCoaches()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/manager/sessions/manageCoaches.php';
    }


    public function manageracschedule()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/manager/academy/academyschedule.php';
    }

    public function netBookingConfirmation()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/sessions/netBookingConfirmation.php';
    }


    public function sessionPayment()
    {
        require_once APPROOT . '/views/general-player/sessions/payment.php';
    }

    public function sessionsMain()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/sessions/sessionsMain.php';
    }

    public function updateAvailability()
    {
        // Load the view
        require_once APPROOT . '/views/coach/sessions/updateAvailability.php';
    }

    public function pastTournamentsAndMatches()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/tournaments/pastTournamentsAndMatches.php';
    }

    public function pastTournamentsAndMatchesGuest()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/tournaments/pastTournamentsAndMatches.php';
    }

    /*
        public function teamRegistration() {
            // Load the view
            require_once APPROOT . '/views/guest/tournaments/teamRegistration.php';
        } */

    public function upcomingTournament()
    {
        // Load the view
        require_once APPROOT . '/views/guest/tournaments/upcomingTournament.php';
    }

    public function generalpastTournamentsAndMatches()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/tournaments/pastTournamentsAndMatches.php';
    }

    public function generalteamRegistration()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/tournaments/teamRegistration.php';
    }

    public function generalupcomingTournament()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/tournaments/upcomingTournament.php';
    }

    public function updateMatchSchedule()
    {
        // Load the view
        require_once APPROOT . '/views/admin/tournaments/updateMatchSchedule.php';
    }

    public function updateTournamentAndMatchInfo()
    {
        // Load the view
        require_once APPROOT . '/views/admin/tournaments/updateTournamentAndMatchInfo.php';
    }

    public function updateTournamentSchedule()
    {
        // Load the view
        require_once APPROOT . '/views/admin/tournaments/updateTournamentSchedule.php';
    }

    public function scheduleMatch()
    {
        // Load the view
        require_once APPROOT . '/views/manager/tournaments/scheduleMatch.php';
    }
    public function Table_scheduleMatch()
    {
        $tournamentModel = $this->model('Tournament');
        $data['tournaments'] = $tournamentModel->getUpcomingTournaments();
        $this->view('manager/tournaments/Table_scheduleMatch', $data);
    }
    public function createTournament()
    {
        // Load the view
        require_once APPROOT . '/views/manager/tournaments/createTournament.php';
    }

    public function editTournament()
    {
        // Load the view for editing a tournament
        require_once APPROOT . '/views/manager/tournaments/editTournament.php';
    }

   
    public function addTeams()
    {
        // Load the view
        require_once APPROOT . '/views/manager/tournaments/addTeams.php';
    }


   

    public function managerdashboard()
    {
        $events = $this->pagesModel->getUpcomingEvents2();
        $playerCounts = $this->pagesModel->getPlayerCounts();
        $tournaments = $this->pagesModel->getUpcomingTournaments();
        $topCoaches = $this->pagesModel->getTopCoaches();
        $playersByAgeCategory = $this->pagesModel->getPlayersByAgeCategory();
        $monthlyNewPlayers = $this->pagesModel->getMonthlyNewPlayers();
        $yearlyPlayerGrowth = $this->pagesModel->getYearlyPlayerGrowth();
        
        // Get today's upcoming sessions
        $todaySessions = $this->pagesModel->getTodayUpcomingSessions();
    
        $data = [
            'events' => $events,
            'players' => $playerCounts,
            'tournaments' => $tournaments,
            'coaches' => $topCoaches,
            'playersByAgeCategory' => $playersByAgeCategory,
            'monthlyNewPlayers' => $monthlyNewPlayers,
            'yearlyPlayerGrowth' => $yearlyPlayerGrowth,
            'todaySessions' => $todaySessions // Add this to the data array
        ];
    
        $this->view('manager/home/home', $data);
    }
    


    public function admindashboard()
    {
        $events = $this->pagesModel->getUpcomingEvents2();
        $playerCounts = $this->pagesModel->getPlayerCounts();
        $tournaments = $this->pagesModel->getUpcomingTournaments();
        $Coaches = $this->pagesModel->getCoaches2();
        $playerGrowth = $this->pagesModel->getMonthlyPlayerGrowth();
        $registrations = $this->pagesModel->getNewRegistrations(); // Add this line

        $data = [
            'events' => $events,
            'players' => $playerCounts,
            'tournaments' => $tournaments,
            'coaches' => $Coaches,
            'playerGrowth' => $playerGrowth,
            'registrations' => $registrations // Add this line
        ];

        $this->view('admin/home/home', $data);
    }



    public function generalplayerdashboard()
{
    $tournaments = $this->pagesModel->getUpcomingTournaments();
    $topCoaches = $this->pagesModel->getTopCoaches();

    // Get player session stats
    $playerId = $_SESSION['user_id'];
    $playerEvents = $this->pagesModel->getEventsByPlayerId($playerId);
    $sessionStats = $this->pagesModel->getPlayerSessionStats($playerId);
    $academySessionTypes = $this->pagesModel->getAcademySessionTypes($playerId);
    $upcomingSessions = $this->pagesModel->getUpcomingPrivateSessions($playerId);
    
    // Get detailed upcoming events for this player
    $upcomingEvents = $this->pagesModel->getDetailedUpcomingEventsByPlayerId($playerId);

    $data = [
        'events2' => $playerEvents,
        'tournaments' => $tournaments,
        'coaches' => $topCoaches,
        'sessionStats' => $sessionStats,
        'academySessionTypes' => $academySessionTypes,
        'upcomingSessions' => $upcomingSessions,
        'upcomingEvents' => $upcomingEvents // Add this to the data array
    ];

    $this->view('general-player/home/home', $data);
}



    public function academyplayerdashboard()
    {
        $tournaments = $this->pagesModel->getUpcomingTournaments();
        $topCoaches = $this->pagesModel->getTopCoaches();
    
        // Get player session stats
        $playerId = $_SESSION['user_id'];
        $playerEvents = $this->pagesModel->getEventsByPlayerId($playerId);
        $sessionStats = $this->pagesModel->getPlayerSessionStats($playerId);
        $academySessionTypes = $this->pagesModel->getAcademySessionTypes($playerId);
        $upcomingSessions = $this->pagesModel->getUpcomingPrivateSessions($playerId);
    
        $data = [
            'events2' => $playerEvents,
            'tournaments' => $tournaments,
            'coaches' => $topCoaches,
            'sessionStats' => $sessionStats,
            'academySessionTypes' => $academySessionTypes,
            'upcomingSessions' => $upcomingSessions
        ];
    
        $this->view('academy-player/home/home', $data);
    }
    

    public function processFeePayment()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/processFeePayment.php';
    }

    public function coachdashboard()
    {
        $coachId = $_SESSION['user_id'];
        $sessionStats = $this->pagesModel->getCoachSessionStats($coachId);
        $upcomingSessions = $this->pagesModel->getUpcomingSessions($coachId);
        $monthlyTypes = $this->pagesModel->getMonthlySessionTypes($coachId);
        $topClients = $this->pagesModel->getTopClientsByCoach($coachId);
        $sessionProgress = $this->pagesModel->getCoachSessionProgress($coachId); // Add this line
        $sessionsByMonth = $this->pagesModel->getSessionsByMonth($coachId);
        $data = [
            'sessionStats' => $sessionStats,
            'upcomingSessions' => $upcomingSessions,
            'monthlyTypes' => $monthlyTypes,
            'topClients' => $topClients,
            'sessionProgress' => $sessionProgress, 
            'sessionsByMonth' => $sessionsByMonth
        ];

        $this->view('coach/home/home', $data);
    }







    public function notifications()
    {
        // Load the academystore.php file as a view
        //require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/common/notify.php';
        $userRole = $_SESSION['user_role'] ?? '';
        error_log("Current user role: " . $userRole);

        if ($userRole === 'Manager') {
            // Manager sees all notifications
            $notifications = $this->pagesModel->getAllNotifications();
            $data = ['notifications' => $notifications];
            $this->view('common/notify', $data);
        } else {
            // Other users see only their role-specific notifications
            $notifications = $this->pagesModel->getUserNotifications($userRole);
            $data = ['notifications' => $notifications];
            $this->view('common/notify', $data);
        }
    }

    public function managenotifications()
    {
        // Load the academystore.php file as a view
        $notifications = $this->pagesModel->getAllNotifications();

        $data = ['notifications' => $notifications];
        $this->view('manager/manageNotifications', $data);
        //require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/manager/manageNotifications.php';

    }




    public function gallery()
    {
        // Load the view
        require_once APPROOT . '/views/common/gallery/gallery.php';
    }
    // In the controller method that loads the agecategory.php view
public function agecategory() {
    // Load the coach allocation model
    $coachAllocationModel = $this->model('M_CoachAllocation');
    
    // Get all age categories
    $categories = $coachAllocationModel->getAgeCategories();
    
    // Get coaches for each category
    $categoryCoaches = [];
    foreach ($categories as $category) {
        $categoryCoaches[$category] = $coachAllocationModel->getCoachesByCategory($category);
    }
    
    $data = [
        'categoryCoaches' => $categoryCoaches
    ];
    
    $this->view('academy-player/academy/agecategory', $data);
}

    public function galleryAdmin()
    {
        // Load the view
        require_once APPROOT . '/views/common/gallery/gallery_admin.php';
    }

    public function aboutus()
    {
        // Load the view
        require_once APPROOT . '/views/common/AboutUs/AboutUs.php';
    }

    public function contactus()
    {
        // Load the view
        require_once APPROOT . '/views/common/ContactUs/ContactUs.php';
    }

    /* public function coachCreation() {
        // Load the view
        require_once APPROOT . '/views/manager/sessions/addCoaches.php';
    }  */

    public function managerCreation()
    {
        // Load the view
        require_once APPROOT . '/views/admin/addManagers.php';
    }

    public function reportGeneration()
    {
        // Load the view
        require_once APPROOT . '/views/manager/reportGeneration.php';
    }

    public function managerSessions()
    {
        // Load the view
        require_once APPROOT . '/views/manager/sessions/manager-sessions.php';
    }

    public function approveAcademyPlayers()
    {
        // Load the view
        require_once APPROOT . '/views/admin/approveAcademyPlayers.php';
    }

    public function manageUsers()
    {
        // Load the view
        require_once APPROOT . '/views/admin/manageUsers.php';
    }

    public function manageUsersManager()
    {
        // Load the view
        require_once APPROOT . '/views/manager/manageUsers(manager).php';
    }

    public function payEvent()
    {
        // Load the view
        require_once APPROOT . '/views/general-player/event_payment.php';
    }

    public function academyschedule()
    {
        $scheduleModel = $this->model('Schedule');
        $scheduleData = $scheduleModel->getSchedule();
        $data = [
            'schedule' => $scheduleData
        ];
        $this->view('academy-player/academy/academyschedule', $data);
    }

    public function HourlyRateManagement()
    {
        // Get hourly rates
        $hourlyRates = $this->pagesModel->getHourlyRates();
        
        $data = [
            'hourlyRates' => $hourlyRates
        ];
        
        $this->view('admin/Event/HourlyRate', $data);
    }
    
    public function updateHourlyRates() {
        // Check if user is admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
            return;
        }
        
        // Check if it's a POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }
        
        // Get the rates from POST data
        $normalRate = isset($_POST['normal_rate']) ? filter_var($_POST['normal_rate'], FILTER_VALIDATE_FLOAT) : null;
        $executiveRate = isset($_POST['executive_rate']) ? filter_var($_POST['executive_rate'], FILTER_VALIDATE_FLOAT) : null;
        
        // Validate the rates
        if ($normalRate === false || $normalRate === null || $executiveRate === false || $executiveRate === null) {
            echo json_encode(['success' => false, 'message' => 'Invalid rate values']);
            return;
        }
        
        // Update the rates in the database
        $result = $this->pagesModel->updateHourlyRates($normalRate, $executiveRate);
        
        if ($result) {
            // Set a session message for success
            $_SESSION['hourly_rate_message'] = 'Hourly rates updated successfully!';
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update rates']);
        }
        exit;
    }
    
    
    
}
