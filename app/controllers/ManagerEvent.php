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

    public function acceptEvent() {
        // Disable error display for this request
        ini_set('display_errors', 0);
        error_reporting(E_ALL);
        
        header('Content-Type: application/json');
        
        // Start output buffering to catch any unexpected output
        ob_start();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                try {
                    $isAccepted = $this->eventModel->UpdateEventById($eventId);
                    
                    // Get event details for email
                    $eventDetails = $this->eventModel->getUserDetailsByEventId($eventId);
                    
                    $emailSent = false;
                    if ($eventDetails && isset($eventDetails->email)) {
                        // Send confirmation email
                        $emailSent = $this->sendEventStatusEmail(
                            $eventDetails->email,
                            $eventDetails->name,
                            $eventDetails->date,
                            $eventDetails->time_from,
                            $eventDetails->time_to,
                            $eventDetails->event_type,
                            $eventDetails->payment,
                            'accepted'
                        );
                    }
                    
                    // Delete overlapping events and get the list of affected events
                    $overlappingResult = $this->eventModel->deleteOverlappingEvents($eventId);
                    
                    // Log the overlapping events for debugging
                    error_log('Overlapping events result: ' . print_r($overlappingResult, true));
                    
                    $overlappingEventsCount = 0;
                    
                    // Send decline emails for overlapping events
                    if (isset($overlappingResult['overlappingEvents']) && !empty($overlappingResult['overlappingEvents'])) {
                        $overlappingEvents = $overlappingResult['overlappingEvents'];
                        $overlappingEventsCount = count($overlappingEvents);
                        
                        error_log('Found ' . $overlappingEventsCount . ' overlapping events');
                        
                        $eventIds = array_map(function($event) { 
                            return $event->eventId; 
                        }, $overlappingEvents);
                        
                        // Get user details for all overlapping events
                        $userDetails = $this->eventModel->getUserDetailsForEvents($eventIds);
                        
                        error_log('User details for overlapping events: ' . print_r($userDetails, true));
                        
                        // Send decline emails
                        foreach ($userDetails as $user) {
                            if (isset($user->email)) {
                                $declineEmailSent = $this->sendEventStatusEmail(
                                    $user->email,
                                    $user->name,
                                    $user->date,
                                    $user->time_from,
                                    $user->time_to,
                                    $user->event_type,
                                    $user->payment,
                                    'declined',
                                    'Time slot already booked'
                                );
                                
                                error_log('Decline email sent to ' . $user->email . ': ' . ($declineEmailSent ? 'Yes' : 'No'));
                            } else {
                                error_log('No email found for user with event ID: ' . $user->eventId);
                            }
                        }
                    } else {
                        error_log('No overlapping events found');
                    }
                    
                    // Set a flash message in session
                    $_SESSION['flash_message'] = 'Booking accepted successfully!';
                    $_SESSION['flash_type'] = 'success';
                    
                    // Clear any output that might have been generated
                    ob_clean();
                    
                    echo json_encode([
                        'success' => true,
                        'message' => 'Event accepted successfully',
                        'emailSent' => $emailSent,
                        'overlappingEventsDeclined' => $overlappingEventsCount
                    ]);
                    exit();
                } catch (Exception $e) {
                    // Clear any output that might have been generated
                    ob_clean();
                    
                    // Log the error
                    error_log('Error accepting event: ' . $e->getMessage());
                    error_log('Stack trace: ' . $e->getTraceAsString());
                    
                    echo json_encode([
                        'success' => false,
                        'message' => 'An error occurred while processing your request'
                    ]);
                    exit();
                }
            } else {
                // Clear any output that might have been generated
                ob_clean();
                
                echo json_encode([
                    'success' => false,
                    'message' => 'Event ID is required'
                ]);
                exit();
            }
        }
        
        // Clear any output that might have been generated
        ob_clean();
        
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request method'
        ]);
        exit();
    }
    
    
    
    public function declineEvent() {
        // Disable error display for this request
        ini_set('display_errors', 0);
        error_reporting(E_ALL);
        
        header('Content-Type: application/json');
        
        // Start output buffering to catch any unexpected output
        ob_start();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
            $reason = $_POST['reason'] ?? 'Not provided';
    
            if ($eventId) {
                try {
                    $isDeclined = $this->eventModel->deleteEventById($eventId, $reason);
                    
                    // Get event details for email
                    $eventDetails = $this->eventModel->getUserDetailsByEventId($eventId);
                    
                    $emailSent = false;
                    if ($eventDetails && isset($eventDetails->email)) {
                        // Send decline email
                        $emailSent = $this->sendEventStatusEmail(
                            $eventDetails->email,
                            $eventDetails->name,
                            $eventDetails->date,
                            $eventDetails->time_from,
                            $eventDetails->time_to,
                            $eventDetails->event_type,
                            $eventDetails->payment,
                            'declined',
                            $reason
                        );
                    }
                    
                    // Set a flash message in session
                    $_SESSION['flash_message'] = 'Booking declined successfully!';
                    $_SESSION['flash_type'] = 'danger';
                    
                    // Clear any output that might have been generated
                    ob_clean();
                    
                    echo json_encode([
                        'success' => true,
                        'emailSent' => $emailSent,
                        'emailDetails' => $eventDetails ? 'Email found' : 'No email details found'
                    ]);
                    exit();
                } catch (Exception $e) {
                    // Clear any output that might have been generated
                    ob_clean();
                    
                    // Log the error
                    error_log('Error declining event: ' . $e->getMessage());
                    
                    echo json_encode([
                        'success' => false,
                        'message' => 'An error occurred while processing your request'
                    ]);
                    exit();
                }
            } else {
                // Clear any output that might have been generated
                ob_clean();
                
                echo json_encode([
                    'success' => false,
                    'message' => 'Event ID is required'
                ]);
                exit();
            }
        }
        
        // Clear any output that might have been generated
        ob_clean();
        
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request method'
        ]);
        exit();
    }
    
    
    

    private function sendEventStatusEmail($email, $userName, $date, $timeFrom, $timeTo, $eventType, $amount, $status, $reason = '') {
        // Load PHPMailer
        require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
        require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';
        require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
        require_once APPROOT . '/config/emailConfig.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            
            // Disable SSL certificate verification (for development only)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Format date and time for display
            $bookingDate = date('l, F j, Y', strtotime($date));
            $startTime = date('g:i A', strtotime($timeFrom));
            $endTime = date('g:i A', strtotime($timeTo));
            
            // Recipients
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($email);
            
            // Content
            $mail->isHTML(true);
            
            if ($status === 'accepted') {
                $mail->Subject = 'Grand Park Arena - Booking Request Accepted';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .booking-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Booking Request Accepted</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $userName . ',</p>
                                <p>We are pleased to inform you that your booking request at Grand Park Arena has been <strong>accepted</strong>!</p>
                                
                                <div class="booking-details">
                                    <h3>Booking Details:</h3>
                                    <p><strong>Event Type:</strong> ' . $eventType . '</p>
                                    <p><strong>Date:</strong> ' . $bookingDate . '</p>
                                    <p><strong>Time:</strong> ' . $startTime . ' - ' . $endTime . '</p>
                                    <p><strong>Amount:</strong> Rs. ' . number_format($amount, 2) . '</p>
                                </div>
                                
                                <p>Please make the payment as soon as possible to confirm your booking.</p>
                                <p>you have to pay to the request within 2 days otherwise your request automatically remove</p>
                                 <p>after pay for the request If you cancel more than 3 days before the event, you will receive a full refund. Otherwise, you will receive 60% of the booking amount.

</p>
                                <p>You will only allocated what you request no more given</p>
                                <p>We look forward to seeing you!</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Booking Request Accepted\n\n" .
                                "Dear " . $userName . ",\n\n" .
                                "We are pleased to inform you that your booking request at Grand Park Arena has been accepted!\n\n" .
                                "Booking Details:\n" .
                                "Event Type: " . $eventType . "\n" .
                                "Date: " . $bookingDate . "\n" .
                                "Time: " . $startTime . " - " . $endTime . "\n" .
                                "Amount: Rs. " . number_format($amount, 2) . "\n\n" .
                                "Please make the payment as soon as possible to confirm your booking.\n\n" .
                                "We look forward to seeing you!\n\n" .
                                "Best regards,\nGrand Park Arena Team";
            } else {
                $mail->Subject = 'Grand Park Arena - Booking Request Declined';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .booking-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Booking Request Declined</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $userName . ',</p>
                                <p>We regret to inform you that your booking request at Grand Park Arena has been <strong>declined</strong>.</p>
                                
                                <div class="booking-details">
                                    <h3>Booking Details:</h3>
                                    <p><strong>Event Type:</strong> ' . $eventType . '</p>
                                    <p><strong>Date:</strong> ' . $bookingDate . '</p>
                                    <p><strong>Time:</strong> ' . $startTime . ' - ' . $endTime . '</p>
                                </div>
                                
                                <p><strong>Reason for decline:</strong> ' . $reason . '</p>
                                
                                <p>We apologize for any inconvenience this may have caused. Please feel free to submit another booking request for a different date or time.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Booking Request Declined\n\n" .
                                "Dear " . $userName . ",\n\n" .
                                "We regret to inform you that your booking request at Grand Park Arena has been declined.\n\n" .
                                "Booking Details:\n" .
                                "Event Type: " . $eventType . "\n" .
                                "Date: " . $bookingDate . "\n" .
                                "Time: " . $startTime . " - " . $endTime . "\n\n" .
                                "Reason for decline: " . $reason . "\n\n" .
                                "We apologize for any inconvenience this may have caused. Please feel free to submit another booking request for a different date or time.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
            }
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email Error: " . $mail->ErrorInfo);
            return false;
        }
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
