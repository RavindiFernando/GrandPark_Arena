<?php
// Include the M_Event model file
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';
//require_once '../models/M_Event.php';


class EventController extends Controller
{ 
    // add to this line for eventmodel error
    private $eventModel;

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
                $this->view('general-player/events/page1', $data);

               
        
     
    }
    //when clicked the request button then handle this function
    /*
    public function bookingevent(){
        $this->view('general-player/events/page2');
    }*/

    public function bookingevent(){
        // Get hourly rates from the database
        $hourlyRates = $this->eventModel->getHourlyRates();
        
        // Pass the rates to the view
        $data = [
            'normalRate' => $hourlyRates['Normal'],
            'executiveRate' => $hourlyRates['Executive']
        ];
        
        $this->view('general-player/events/page2', $data);
    }
    
    public function gopopup1($eventID){
        $this->view('general-player/events/page5',);
    }



  
    public function handleCancel() {
        header('Content-Type: application/json'); // Ensure JSON response
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
            error_log(print_r($eventId, true));
    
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

    
    


    public function Bookinghistory(){
        $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $Bookings = $this->eventModel->getAllBookings($playerId);

        // Pass data to view for displaying
        $data = ['bookings' => $Bookings];
        $this->view('general-player/events/page3', $data);

    }
 
// Handle form submission and store booking
public function bookEvent()
{
    $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Sanitize and fetch input data
        $data = [
            'event_type' => htmlspecialchars($_POST['event_type']),
            'date' => $_POST['date'],
            'time_from' => $_POST['time_from'],
            'time_to' => $_POST['time_to'],
            'contact' => htmlspecialchars($_POST['contact']),
            'email' => $_SESSION['email'],
            'payment' => $_POST['payment'] ?? 'pending',
            'pay_status' => $_POST['pay_status'] ?? 'pending',
            'status' => $_POST['status'] ?? 'pending',
            'price' => 0, // Initialize price
            'contact_err' => '',
            'date_err' => '',
            'time_err' => '',
            'book_err' => '',
            'timeslot_err' => '',
            'all_err' => ''
        ];

        $selectedDate = strtotime($data['date']);
        $today = strtotime('today');
        $daysDifference = floor(($selectedDate - $today) / (60 * 60 * 24));

        // Validate inputs
        if (!empty($data['event_type']) && !empty($data['date']) && !empty($data['time_from']) && !empty($data['time_to']) && !empty($data['contact']) && !empty($data['email'])) {
            
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $this->view('general-player/events/page2', $data);
                return;
            }

            if (!preg_match("/^\d{10}$/", $data['contact'])) {
                $data['contact_err'] = 'Invalid contact number.';
                $this->view('general-player/events/page2', $data);
                return;
            }

            if (strtotime($data['date']) < strtotime('today')) {
                $data['date_err'] = 'The date cannot be in the past.';
                $this->view('general-player/events/page2', $data);
                return;
            }

            if ($data['time_from'] >= $data['time_to']) {
                $data['time_err'] = 'The (time from) cannot be greater than (time to).';
                $this->view('general-player/events/page2', $data);
                return;
            }
/*
            if ($daysDifference <= 1) {
                $data['date_err'] = 'Bookings must be made at least 2 days in advance.';
                $this->view('general-player/events/page2', $data);
                return;
            }*/

            if ($daysDifference <= 0) {
                $data['date_err'] = 'Bookings must be made at least 1 days in advance.';
                $this->view('general-player/events/page2', $data);
                return;
            }

            // Check if the requested time slot overlaps with a blocked slot
            if ($this->eventModel->checkBlockedSlotOverlap($data['date'], $data['time_from'], $data['time_to'])) {
                $data['timeslot_err'] = 'The selected time slot overlaps with a blocked period. Please choose another time.';
                $this->view('general-player/events/page2', $data);
                return;
            }

            if ($this->eventModel->checkAvailableSlot($data['date'], $data['time_from'], $data['time_to'])) {
                // Calculate price based on hourly rate
                /*
                $startTime = strtotime($data['time_from']);
                $endTime = strtotime($data['time_to']);
                $duration = ($endTime - $startTime) / 3600; // Duration in hours
                
                $hourlyRateBefore18 = 1000;
                $hourlyRateAfter18 = 2000;

                $cutoffTime = strtotime('18:00');
                $price = 0;
                
                // Calculate cost for hours before and after 18:00
                while ($startTime < $endTime) {
                    if ($startTime < $cutoffTime) {
                        $price += $hourlyRateBefore18;
                    } else {
                        $price += $hourlyRateAfter18;
                    }
                    $startTime = strtotime('+1 hour', $startTime);
                }

                $data['price'] = $price;*/

                $hourlyRates = $this->eventModel->getHourlyRates();
                $hourlyRateBefore18 = $hourlyRates['Normal'];
                $hourlyRateAfter18 = $hourlyRates['Executive'];
                
                // Calculate price based on hourly rate
                $startTime = strtotime($data['time_from']);
                $endTime = strtotime($data['time_to']);
                $duration = ($endTime - $startTime) / 3600; // Duration in hours
                
                $cutoffTime = strtotime('18:00');
                $price = 0;
                
                // Calculate cost for hours before and after 18:00
                while ($startTime < $endTime) {
                    if ($startTime < $cutoffTime) {
                        $price += $hourlyRateBefore18;
                    } else {
                        $price += $hourlyRateAfter18;
                    }
                    $startTime = strtotime('+1 hour', $startTime);
                }

                $data['price'] = $price;

                // Insert booking into the database
                if ($this->eventModel->addBooking($data, $playerId)) {
                    $_SESSION['success_message'] = "Request sent successfully!";
                    $_SESSION['bookingData'] = $data;
                    $_SESSION['booking_success'] = true;
                    
                    redirect('EventController/Bookinghistory', $data);
                    return;
                } else {
                    $data['book_err'] = 'Booking could not be added.';
                    $this->view('general-player/events/page2', $data);
                    return;
                }
            } else {
                $data['timeslot_err'] = 'Selected timeslot is already booked. Please choose another date.';
                $this->view('general-player/events/page2', $data);
                return;
            }
        } else {
            $data['all_err'] = 'Please fill all required fields.';
            $this->view('general-player/events/page2', $data);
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
/*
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
    }*/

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
    
    public function deleteEvent2() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (isset($data->eventId)) {
                
                $result = $this->eventModel->deleteEventById2($data->eventId);
                
                if ($result) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database delete failed']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Event ID missing']);
            }
            exit;
        }
    }
    
    
    
    //for calander
    public function getBookedSlots() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *'); // For CORS, if required
        header('Access-Control-Allow-Methods: POST');
        
        $result = $this->eventModel->getConfirmedSlots();
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'confirmedDates' => $result['confirmedDates'],
                'blockedSlots' => $result['blockedSlots']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No confirmed slots found'
            ]);
        }
        exit;
    }
    
    
    
    //for alert
    public function setDeleteMessage() {
        $_SESSION['success_message'] = "Event cancelled successfully!";
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function updateToRefunded() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (isset($data->eventId)) {
                // Get the cancellation reason if provided
                $cancelReason = isset($data->cancelReason) ? $data->cancelReason : '';
                
                // Pass the cancellation reason to the model method
                $result = $this->eventModel->updateStatusToRefunded($data->eventId, $cancelReason);
                
                if ($result) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false]);
                }
            }
        }
    }
    
    
    public function event_payment() {
        $eventId = isset($_GET['eventId']) ? $_GET['eventId'] : null;
        
        if ($eventId) {
            $data = [
                'eventId' => $eventId
            ];
            $this->view('general-player/events/event_payment', $data);
        }
    }

    public function paymentSuccess() {
        if (isset($_GET['session_id']) && isset($_SESSION['event_id'])) {
            $this->eventModel->updatePaymentStatus($_SESSION['event_id'], 'paid');
            $_SESSION['success_message'] = "Payment completed successfully!";
        }
        redirect('EventController/Bookinghistory');
    }
    

  // Add this new method to fetch booking details for a specific date
public function getBookingDetailsByDate() {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents("php://input"));
        
        if (isset($data->date)) {
            $bookingDetails = $this->eventModel->getBookingDetailsByDate($data->date);
            
            if ($bookingDetails) {
                echo json_encode([
                    'success' => true,
                    'bookings' => $bookingDetails
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No bookings found for this date'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Date parameter is required'
            ]);
        }
        exit;
    }
}


    
}