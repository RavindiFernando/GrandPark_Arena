<?php
// Include the M_Event model file
require_once '../libraries/Controller.php';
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
        
        
       

        // Render the view with the form (you can add any data if needed)
        $this->view('../views/general-player/events/page3');
    }

    // Handle form submission and store booking
    public function bookEvent()
    {
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize and fetch input data
            $data = [
                 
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

            // Check if all required fields are filled
            if (!empty($data['name']) && !empty($data['event_type']) && !empty($data['date']) && !empty($data['time_from']) && !empty($data['time_to']) && !empty($data['contact']) && !empty($data['email'])) {
                
                // Attempt to insert booking into the database
                if ($this->eventModel->addBooking($data)) {
                     // Store data in the session
                        $_SESSION['bookingData'] = $data;
                    // Redirect to the booking confirmation page after successful booking
                    $this->view('../views/general-player/events/page3.php',$data);
                    //echo '<script>setTimeout(function(){ window.location.href = "/events/bookingConfirmation"; }, 3000);</script>'; 
                    exit;
                } else {
                    // Display an error if the booking failed
                    $this->view('../views/general-player/events/page2', ['error' => 'Booking could not be added.']);
                }
            } else {
                // If fields are missing, prompt the user
                $this->view('../views/general-player/events/page2', ['error' => 'Please fill all required fields.']);
            }
        }
    }

    // Display the booking confirmation for the current session
    public function bookingConfirmation()
    {
        

        // Fetch the booking made by the current session from the model
        $eventData = $this->eventModel->getSessionEvent();

        // Pass the data to the view
        $data = ['event' => $eventData];
        $this->view('general-player/events/bookingConfirmation', $data); // Assuming you have a confirmation view
    }

    // Show all bookings for managers
    public function showAllBookings()
    {
        // Fetch all bookings from the model
        $allBookings = $this->eventModel->getAllBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $allBookings];
        $this->view('../views/manager/events/page1/page1.php', $data);
    }

    public function deleteEvent($eventId) {
        // Check if eventId is set in the POST request
        if ($eventId) {
            

            // Instantiate Event model and call delete function
            
            $this->eventModel->deleteEventById($eventId);

            // Redirect or return a success response
            header("Location: ../../../views/general-player/events/page3.php"); // or to your desired page
            exit();
        } else {
            // Handle the error if eventId is not set
            echo "Error: eventId is missing cannot delete.";
        }
    }

    
}
