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
        $this->view('manager/events/page2/page2',);
    }

    public function ManageEvent()
    {
                // Fetch all bookings from the model
                $Bookings = $this->eventModel->getAllBookings();

                // Pass data to view for displaying
                $data = ['bookings' => $Bookings];
                $this->view('manager/events/page1/page1', $data);
    
     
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
 
    public function declineEvent()
    {
        header('Content-Type: application/json'); // Ensure JSON response
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
               
                $isDeclined = $this->eventModel->deleteEventById($eventId);
    
                if ($isDeclined) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to decline the event.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Event ID is required.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        }
        exit(); // Ensure no extra output
    }
    
    public function acceptEvent(){

        header('Content-Type: application/json'); // Ensure JSON response
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
               
                $isDeclined = $this->eventModel->UpdateEventById($eventId);
    
                if ($isDeclined) {
                    echo json_encode(['success' => true]);
                } else {
                    //echo json_encode(['success' => false, 'message' => 'Failed to update the event.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Event ID is required.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        }
        exit(); // Ensure no extra output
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




    


    
}
