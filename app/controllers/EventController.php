<?php
// Include the M_Event model file
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';
//require_once '../models/M_Event.php';

class EventController extends Controller
{
    

    public function __construct()
    {
        $this->eventModel = $this->model('M_Event');
    }

    // Display the booking form
    public function index()
    {
                // Fetch all bookings from the model
                $Bookings = $this->eventModel->getAllBookings();

                // Pass data to view for displaying
                $data = ['bookings' => $Bookings];
                $this->view('general-player/events/page3', $data);
        
     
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

        // Validate input
        if (!empty($data['name']) && !empty($data['event_type']) && !empty($data['date']) && !empty($data['time_from']) && !empty($data['time_to']) && !empty($data['contact']) && !empty($data['email'])) {
            
            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $this->view('general-player/events/page2', ['error' => 'Invalid email format.']);
                return;
            }

            // Validate contact number format
            if (!preg_match("/^\d{10}$/", $data['contact'])) {
                $this->view('general-player/events/page2', ['error' => 'Contact number must be 10 digits.']);
                return;
            }

            // Validate date (cannot be in the past)
            if (strtotime($data['date']) < strtotime('today')) {
                $this->view('general-player/events/page2', ['error' => 'The date cannot be in the past.']);
                return;
            }
            if($data['time_from']>$data['time_to']){
                $this->view('general-player/events/page2', ['error' => 'The (time from) cannot be greater than (time_to).']);
                return;
            }

            // Check if time slot is available
            if ($this->eventModel->checkAvailableSlot($data['date'], $data['time_from'], $data['time_to'])) {
                // Insert booking into the database
                if ($this->eventModel->addBooking($data)) {
                    $_SESSION['bookingData'] = $data; // Store data in the session
                    $this->view('general-player/events/page3', $data); // Redirect to confirmation
                    return;
                } else {
                    $this->view('general-player/events/page2', ['error' => 'Booking could not be added.']);
                    return;
                }
            } else {
                $this->view('general-player/events/page2', ['error' => 'Time slot already booked. Please choose another time.']);
                return;
            }
        } else {
            $this->view('general-player/events/page2', ['error' => 'Please fill all required fields.']);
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
        $this->view('manager/events/page1', $data);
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

    //if manager declene the event in the manager page1.php then declene thing handly by this also handle the cancel butoon the popup message      
    public function handleEventAction() {
        // Check if it's an AJAX request and action is specified
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];  // "decline" action
            $eventId = $_POST['eventId'] ?? null;

            if ($action === 'decline' && $eventId) {
                // Initialize the EventModel
                
                $result = $eventModel->deleteEventById($eventId);

                if ($result) {
                    // Respond with success
                    echo json_encode(['success' => true]);
                } else {
                    // Respond with failure
                    echo json_encode(['success' => false, 'message' => 'Event not found or could not be deleted']);
                }
                return;
            }
        }

    }

    


    
}
