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
            SELECT ci.cartItemId, ci.quantity, ci.price, i.name, i.image 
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
    
    
    
}
