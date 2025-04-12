<?php
class M_Cart {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getActiveCart($userId) {
        $this->db->query('SELECT cartId FROM cart WHERE userId = :userId ORDER BY created_at DESC LIMIT 1');
        $this->db->bind(':userId', $userId);
        $result = $this->db->single();
        return $result ? $result->cartId : false;
    }
    
    

    public function createCart($cartId, $userId) {
        $this->db->query('INSERT INTO cart (cartId, userId) VALUES (:cartId, :userId)');
        $this->db->bind(':cartId', $cartId);
        $this->db->bind(':userId', $userId);
        return $this->db->execute();
    }

    public function addCartItem($cartItemId, $cartId, $productId, $quantity, $price) {
        $this->db->query('INSERT INTO cart_items (cartItemId, cartId, id, quantity, price) VALUES (:cartItemId, :cartId, :productId, :quantity, :price)');
        $this->db->bind(':cartItemId', $cartItemId);
        $this->db->bind(':cartId', $cartId);
        $this->db->bind(':productId', $productId);
        $this->db->bind(':quantity', $quantity);
        $this->db->bind(':price', $price);
        return $this->db->execute();
    }
    
    public function getCartItems($cartId) {
        $this->db->query('
            SELECT ci.cartItemId, i.id as productId, ci.quantity, ci.price, i.name, i.image 
            FROM cart_items ci
            JOIN inventory i ON ci.id = i.id
            WHERE ci.cartId = :cartId
        ');
        $this->db->bind(':cartId', $cartId);
        return $this->db->resultSet();
    }
    
    
    
    public function getCartTotal($cartId) {
        $this->db->query('
            SELECT SUM(quantity * price) as total 
            FROM cart_items 
            WHERE cartId = :cartId
        ');
        $this->db->bind(':cartId', $cartId);
        return $this->db->single()->total;
    }

    public function deleteCartItem($cartItemId) {
        $this->db->query('DELETE FROM cart_items WHERE cartItemId = :cartItemId');
        $this->db->bind(':cartItemId', $cartItemId);
        return $this->db->execute();
    }
    
    public function updateCartItemQuantity($cartItemId, $quantity) {
        $this->db->query('UPDATE cart_items SET quantity = :quantity WHERE cartItemId = :cartItemId');
        $this->db->bind(':quantity', $quantity);
        $this->db->bind(':cartItemId', $cartItemId);
        return $this->db->execute();
    }
    
    
    public function getLastInsertedOrderId() {
        $this->db->query('SELECT orderId FROM orders ORDER BY orderId DESC LIMIT 1');
        return $this->db->single()->orderId;
    }
    
    public function createOrder($data) {
        try {
            $this->db->query('INSERT INTO orders (userId, total_amount, status) 
                              VALUES (:userId, :total_amount, :status)');
            
            $this->db->bind(':userId', $data['userId']);
            $this->db->bind(':total_amount', $data['total_amount']);
            $this->db->bind(':status', $data['status']);
            
            $result = $this->db->execute();
            error_log('Order creation result: ' . ($result ? 'success' : 'failure'));
            return $result;
        } catch (Exception $e) {
            error_log('Error creating order: ' . $e->getMessage());
            return false;
        }
    }
    
    public function createOrderItem($data) {
        try {
            $this->db->query('INSERT INTO order_items (orderId, id, quantity, price) 
                              VALUES (:orderId, :id, :quantity, :price)');
            
            $this->db->bind(':orderId', $data['orderId']);
            $this->db->bind(':id', $data['id']);
            $this->db->bind(':quantity', $data['quantity']);
            $this->db->bind(':price', $data['price']);
            
            $result = $this->db->execute();
            error_log('Order item creation result: ' . ($result ? 'success' : 'failure'));
            return $result;
        } catch (Exception $e) {
            error_log('Error creating order item: ' . $e->getMessage());
            return false;
        }
    }
    
    
    
    public function clearCart($userId) {
        $this->db->query('DELETE FROM cart WHERE userId = :userId');
        $this->db->bind(':userId', $userId);
        return $this->db->execute();
    }
    
    public function getLastOrderId() {
        $this->db->query('SELECT orderId FROM orders ORDER BY orderId DESC LIMIT 1');
        $result = $this->db->single();
        
        if (!$result) {
            return 'ORD0000000';
        }
        
        return $result->orderId;
    }
    
    public function getLastOrderItemId() {
        $this->db->query('SELECT orderitemId FROM order_items ORDER BY orderitemId DESC LIMIT 1');
        $result = $this->db->single();
        
        if (!$result) {
            return 'ITM0000000';
        }
        
        return $result->orderitemId;
    }
    
    public function generateNextId($currentId, $prefix) {
        $number = intval(substr($currentId, strlen($prefix))) + 1;
        return $prefix . str_pad($number, 7, '0', STR_PAD_LEFT);
    }
    
    
    
}