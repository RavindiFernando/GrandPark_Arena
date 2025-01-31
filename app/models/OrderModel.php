<?php
class OrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getOrderHistory($userId) {
        $this->db->query('
            SELECT o.*, oi.*, i.name as product_name, i.image 
            FROM orders o 
            JOIN order_items oi ON o.orderId = oi.orderId 
            JOIN inventory i ON oi.id = i.id 
            WHERE o.userId = :userId 
            ORDER BY o.order_date DESC
        ');
        
        $this->db->bind(':userId', $userId);
        return $this->db->resultSet();
    }
    
}
