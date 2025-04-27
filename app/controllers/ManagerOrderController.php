<?php 
class ManagerOrderController extends Controller {
    private $managerOrderModel;

    public function __construct() {
        $this->managerOrderModel = $this->model('ManagerOrderModel');
    }

    public function index() {
        $orders = $this->managerOrderModel->getAllOrders();
        
        $data = [
            'title' => 'Order History',
            'orders' => $orders
        ];

        $this->view('manager/academy/orderhistory', $data);
    }

    public function updateOrderStatus()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['orderId'];
            $newStatus = $_POST['status'];

            $managerOrderModel = $this->model('ManagerOrderModel');
            $success = $managerOrderModel->updateOrderStatus($orderId, $newStatus);

            echo json_encode(['success' => $success]);
            exit;
        }
    }

    

    
    
}
