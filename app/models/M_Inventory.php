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

    // Add a new item to the inventory
    public function addItem($name, $price, $quantity, $image) {
        $this->db->query('INSERT INTO inventory (name, price, quantity, image) VALUES (:name, :price, :quantity, :image)');

        // Bind the values
        $this->db->bind(':name', $name);
        $this->db->bind(':price', $price);
        $this->db->bind(':quantity', $quantity);
        $this->db->bind(':image', $image);

        return $this->db->execute(); // Ensure this returns true on success
    }
}
