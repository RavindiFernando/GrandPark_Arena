<?php
// Include the M_Event model file
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';
//require_once '../models/M_Event.php';

class ManagerEvent extends Controller
{
    //add to this eventmodel error
    private $eventModel;

    public function __construct()
    {
        $this->eventModel = $this->model('M_Event2');
    }

    // Display the booking form
    public function index()
    {
                
                                // Fetch all bookings from the model
                                $Bookings = $this->eventModel->getAllBookings();

                                // Pass data to view for displaying
                                $data = ['bookings' => $Bookings];
                                $this->view('manager/events/page1/page1', $data);
                            

               
                        
                          
     
    }




    public function v_index()
    {
                // Fetch all bookings from the model
                $Bookings = $this->eventModel->getAllBookings();

                // Pass data to view for displaying
                $data = ['bookings' => $Bookings];
                $this->view('manager/events/page1/page1', $data);
    
     
    }
    public function managingvent(){
        $Bookings = $this->eventModel->getConfirmedBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $Bookings];
        $this->view('manager/events/page2/page2',$data);
    }

    public function ManageEvent()
    {
                // Fetch all bookings from the model
                $Bookings = $this->eventModel->getAllBookings();

                // Pass data to view for displaying
                $data = ['bookings' => $Bookings];
                $this->view('manager/events/page1/page1', $data);
    
     
    }

    public function refundEvent() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                $isRefunded = $this->eventModel->deleteEventBy($eventId);
                echo json_encode(['success' => true]);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
    //when clicked the request button then handle this function
    public function gonext1(){
        $this->view('general-player/events/page2');
    }

    public function v1_index(){
        $Bookings = $this->eventModel->getAllBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $Bookings];
        $this->view('general-player/events/page3', $data);

    }
 
    public function declineEvent() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                $isDeclined = $this->eventModel->deleteEventById($eventId);
                echo json_encode(['success' => true]);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
    
    public function acceptEvent() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                $isAccepted = $this->eventModel->UpdateEventById($eventId);
                echo json_encode([
                    'success' => true,
                    'message' => 'Event accepted successfully'
                ]);
                $isAccepted2 = $this->eventModel->UpdateEventById3($eventId);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
    
    





    // Show all bookings for managers
    public function showAllBookings()
    {
        // Fetch all bookings from the model
        $allBookings = $this->eventModel->getAllBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $allBookings];
        $this->view('manager/events/page1', $data);
    }



    public function manualPayment() {
        $Bookings = $this->eventModel->getManualPaymentBookings();
        $data = ['bookings' => $Bookings];
        $this->view('manager/events/page3/page3', $data);
    }
    
    public function manualpaid() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                $isDeclined = $this->eventModel->UpdateEventById4($eventId);
                echo json_encode(['success' => true]);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
    
    public function home() {
        $upcomingEvents = $this->eventModel->getUpcomingEvents();
        $data = ['events' => $upcomingEvents];
        $this->view('manager/home/home', $data);
    }
    
    
}
