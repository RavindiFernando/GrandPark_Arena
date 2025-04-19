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
 /*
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
    }*/

    public function declineEvent() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
            $reason = $_POST['reason'] ?? 'Not provided';
    
            if ($eventId) {
                $isDeclined = $this->eventModel->deleteEventById($eventId, $reason);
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
                $isAccepted2 = $this->eventModel->deleteOverlappingEvents($eventId);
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
    //for manager notification
    public function NotifyAdd()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            session_write_close();
            
            // Handle image upload
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = APPROOT . '/../public/images/notifications/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imagePath = 'public/images/notifications/' . $fileName;
                }
            }
    
            $data = [
                'role' => htmlspecialchars($_POST['target']),
                'description' => htmlspecialchars($_POST['description']),
                'image' => $imagePath
            ];
    
            $success = $this->eventModel->addNotification($data);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $success]);
            exit();
        }
    }

    public function manageNotifications() {
        $notifications = $this->eventModel->getAllNotifications();
        var_dump($notifications); // Check what data reaches the controller
        $data = ['notifications' => $notifications];
        $this->view('manager/manageNotifications', $data);
    }
    
    //delete the notification
    public function deleteNotification() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $notificationId = $_POST['id'] ?? null;
            if ($notificationId) {
                $success = $this->eventModel->deleteNotification($notificationId);
                echo json_encode(['success' => $success]);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
    
    public function updateNotification() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $notificationId = $_POST['id'] ?? null;
            
            // Handle image upload
            $imagePath = $_POST['image'] ?? null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = APPROOT . '/../public/images/notifications/';
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imagePath = 'public/images/notifications/' . $fileName;
                }
            }
    
            $data = [
                'role' => $_POST['role'],
                'description' => $_POST['description'],
                'image' => $imagePath
            ];
            
            $success = $this->eventModel->updateNotification($notificationId, $data);
            echo json_encode(['success' => $success]);
            exit();
        }
    }
    
    
    

    
}
