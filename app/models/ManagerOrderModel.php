<?php
class ManagerOrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllOrders() {
        $this->db->query("SELECT 
            o.orderId,
            o.userId,
            o.order_date,
            o.status,
            o.total_amount,
            oi.quantity,
            oi.price,
            i.name as product_name,
            i.image,
            u.email as customer_email,
            u.userType
            FROM orders o
            INNER JOIN order_items oi ON o.orderId = oi.orderId
            INNER JOIN inventory i ON oi.id = i.id
            INNER JOIN users u ON o.userId = u.userId
            ORDER BY o.order_date DESC");
        
        return $this->db->resultSet();
    }

    public function updateOrderStatus($orderId, $newStatus) {
        $this->db->query("UPDATE orders SET status = :status WHERE orderId = :orderId");
        $this->db->bind(':status', $newStatus);
        $this->db->bind(':orderId', $orderId);
        return $this->db->execute();
    }
}
