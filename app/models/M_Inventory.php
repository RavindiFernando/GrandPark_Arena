<?php
class M_Inventory {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Fetch all inventory items
    public function getAllItems() {
        $this->db->query('SELECT * FROM inventory');
        return $this->db->resultSet();
    }

    // Add a new inventory item
    public function addItem($data) {
        $this->db->query('INSERT INTO inventory (name, price, quantity, image) VALUES (:name, :price, :quantity, :image)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':image', $data['image']);
    
        if (!$this->db->execute()) {
            error_log("Failed to execute query: " . print_r($this->db->errorInfo(), true)); // Log error
            return false;
        }
        return true; // Return true on success
    }

    // Update an existing inventory item
    public function updateItem($id, $data) {
        $this->db->query('UPDATE inventory SET name = :name, price = :price, quantity = :quantity, image = :image WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':image', $data['image']);
        return $this->db->execute(); // Returns true on success, false on failure
    }

    // Delete an inventory item by ID
    public function deleteItem($id) {
        $this->db->query('DELETE FROM inventory WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute(); // Returns true on success, false on failure
    }
}
?>
