<?php
date_default_timezone_set('Asia/Colombo');


class EventController extends Controller
{ 
    
    private $eventModel;

    public function __construct()
    {
        $this->eventModel = $this->model('M_Event');
    }

    public function index()
    {
                
                $Bookings = $this->eventModel->getAllBookings();

                
                $data = ['bookings' => $Bookings];
                $this->view('general-player/events/page1', $data);

               
        
     
    }


    public function bookingevent(){
      
        $hourlyRates = $this->eventModel->getHourlyRates();
        
       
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
        header('Content-Type: application/json'); 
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
        exit(); 
    }

    
    


    public function Bookinghistory(){
        $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $Bookings = $this->eventModel->getAllBookings($playerId);

        $data = ['bookings' => $Bookings];
        $this->view('general-player/events/page3', $data);

    }
 

public function bookEvent()
{
    $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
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
            'price' => 0, 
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


            if ($daysDifference <= 0) {
                $data['date_err'] = 'Bookings must be made at least 1 days in advance.';
                $this->view('general-player/events/page2', $data);
                return;
            }

           
            if ($this->eventModel->checkBlockedSlotOverlap($data['date'], $data['time_from'], $data['time_to'])) {
                $data['timeslot_err'] = 'The selected time slot overlaps with a blocked period. Please choose another time.';
                $this->view('general-player/events/page2', $data);
                return;
            }

            if ($this->eventModel->checkAvailableSlot($data['date'], $data['time_from'], $data['time_to'])) {
                
                $hourlyRates = $this->eventModel->getHourlyRates();
                $hourlyRateBefore18 = $hourlyRates['Normal'];
                $hourlyRateAfter18 = $hourlyRates['Executive'];
                
                
                $startTime = strtotime($data['time_from']);
                $endTime = strtotime($data['time_to']);
                $duration = ($endTime - $startTime) / 3600; 
                
                $cutoffTime = strtotime('18:00');
                $price = 0;
                
              
                while ($startTime < $endTime) {
                    if ($startTime < $cutoffTime) {
                        $price += $hourlyRateBefore18;
                    } else {
                        $price += $hourlyRateAfter18;
                    }
                    $startTime = strtotime('+1 hour', $startTime);
                }

                $data['price'] = $price;

                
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








    
    public function bookingConfirmation()
    {
        

       
        $eventData = $this->eventModel->getSessionEvent();

     
        $data = ['event' => $eventData];
        $this->view('general-player/events/bookingConfirmation', $data); 
    }


    public function showAllBookings()
    {
      
        $allBookings = $this->eventModel->getAllBookings();

      
        $data = ['bookings' => $allBookings];
        $this->view('manager/events/page1', $data);
    }

    public function handleEventAction() {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];  
            $eventId = $_POST['eventId'] ?? null;

            if ($action === 'decline' && $eventId) {
             
                
                $result = $eventModel->deleteEventById($eventId);

                if ($result) {
                    
                    echo json_encode(['success' => true]);
                } else {
                   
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
              
                $cancelReason = isset($data->cancelReason) ? $data->cancelReason : '';
                
                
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