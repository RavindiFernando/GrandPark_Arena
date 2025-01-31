<?php
class OrderHistory extends Controller {
    private $orderModel;

    public function __construct() {
        $this->orderModel = $this->model('OrderModel');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $orderModel = $this->model('OrderModel');
        $orders = $orderModel->getOrderHistory($userId);
        
        $data = [
            'title' => 'Order History',
            'orders' => $orders
        ];
        
        $this->view('academy-player/academy/orderhistory', $data);
    }
    

}
