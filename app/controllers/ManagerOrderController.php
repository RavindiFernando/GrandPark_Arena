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

    
    
}
