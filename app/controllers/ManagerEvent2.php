<?php
class ManagerEvent2 extends Controller
{
    private $eventModel;

    public function __construct()
    {
        $this->eventModel = $this->model('M_Event3');
    }

    public function index()
    {
        $Bookings = $this->eventModel->getConfirmedBookings();
        $data = ['bookings' => $Bookings];
        $this->view('manager/events/page2/page2', $data);
    }

    public function refundEvent() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['eventId'] ?? null;
    
            if ($eventId) {
                $isRefunded = $this->eventModel->updateRefundStatus($eventId);
                echo json_encode(['success' => true]);
                exit();
            }
        }
        echo json_encode(['success' => false]);
        exit();
    }
}
