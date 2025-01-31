<?php
class OrderHistory extends Controller {
    private $orderModel;

    public function __construct() {
        $this->orderModel = $this->model('OrderModel');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getOrdersByUser($userId);
        
        $data = [
            'orders' => $orders
        ];
        
        $this->view('academy-player/academy/orderhistory', $data);
    }

    public function getOrders() {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getOrdersByUser($userId);
        echo json_encode($orders);
    }
}
