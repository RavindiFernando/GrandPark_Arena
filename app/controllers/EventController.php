<?php
// Include the M_Event model file
require_once '../libraries/Controller.php';
//require_once __DIR__ . '/app/config/config.php'; // Adjust path if needed
require_once '../config/config.php';


require_once '../models/M_Event.php';



class EventController extends Controller
{
    private $eventModel;

    public function __construct()
    {
        
        // Initialize the event model
        $this->eventModel = new M_Event();
        
        

        
    }

     // Display the booking form
    public function index()
    {
        session_start();
         // Generate a unique session ID for the user if not already set
        if(!isset($_SESSION['session_id'])){
            $_SESSION['session_id'] = session_id();
        }

        $this->view('../views/general-player/events/page3');
    }

   


    // Handle form submission and store booking

    public function bookEvent()
    {
        echo "hello";
        session_start();
    
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize and fetch input data
            $data = [
                'session_id' => $_SESSION['session_id'] ?? session_id(),
                'name' => htmlspecialchars($_POST['name']),
                'event_type' => htmlspecialchars($_POST['event_type']),
                'date' => $_POST['date'],
                'time_from' => $_POST['time_from'],
                'time_to' => $_POST['time_to'],
                'contact' => htmlspecialchars($_POST['contact']),
                'email' => htmlspecialchars($_POST['email']),
                'payment' => $_POST['payment'] ?? 'pending',
                'pay_status' => $_POST['pay_status'] ?? 'pending',
                'status' => $_POST['status'] ?? 'pending'
            ];
    
            // Check if all required data is present
            if (!empty($data['name']) && !empty($data['event_type']) && !empty($data['date']) && !empty($data['time_from']) && !empty($data['time_to']) && !empty($data['contact']) && !empty($data['email'])) {
                $this->view('../../app/views/general-player/events/page3.php',$data);
                // Attempt to insert booking
                if ($this->eventModel->addBooking($data)) {
                    
                    header('Location: ' . '../../app/views/general-player/events/page3.php');
                    exit;
                } else {
                    echo 'Error: Booking could not be added.';
                }
            } else {
                echo 'Please fill all required fields.';
            }
        }
    }
    

    // Display the booking confirmation for the current session

    public function bookingConfirmation()
    {
        session_start();

        // Fetch the booking made by the current session
        $eventData = $this->eventModel->getSessionEvent($_SESSION['session_id']);

        // Pass the data to the view
        $data = ['event' => $eventData];
        $this->view('general-player/events/page3',$data);
    }

    public function showAllBookings()
    {
        $allBookings = $this->eventModel->getAllBookings();

        //pass data to view
        $data=['bookings'=> $allBookings];
        $this->view('manager/events/page1/page1');

    }

}
