<?php
class OrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getOrdersByUser($userId) {
        $this->db->query('SELECT o.*, oi.*, i.name as product_name, i.image, i.category 
                         FROM orders o 
                         JOIN order_items oi ON o.orderId = oi.orderId 
                         JOIN inventory i ON oi.id = i.id 
                         WHERE o.userId = :userId 
                         ORDER BY o.order_date DESC');
        
        $this->db->bind(':userId', $userId);
        return $this->db->resultSet();
    }

    public function updateOrderStatus($orderId, $status) {
        $this->db->query('UPDATE orders SET status = :status WHERE orderId = :orderId');
        $this->db->bind(':status', $status);
        $this->db->bind(':orderId', $orderId);
        return $this->db->execute();
    }

    public function getOrderDetails($orderId) {
        $this->db->query('SELECT o.*, oi.*, p.name as product_name, p.image 
                         FROM orders o 
                         JOIN order_items oi ON o.orderId = oi.orderId 
                         JOIN products p ON oi.id = p.id 
                         WHERE o.orderId = :orderId');
        
        $this->db->bind(':orderId', $orderId);
        return $this->db->resultSet();
    }
}
