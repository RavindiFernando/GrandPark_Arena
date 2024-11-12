<?php
class M_Inventory
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Fetch all inventory items
    public function getAllItems()
    {
        $this->db->query('SELECT * FROM inventory');
        return $this->db->resultSet();
    }
    // M_Inventory.php (Model)

    // Add new inventory item
    public function addItem($data)
    {
        $this->db->query('INSERT INTO inventory (name, price, quantity, image) VALUES (:name, :price, :quantity, :image)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':image', $data['image']);

        // Execute and return result
        return $this->db->execute();
    }
}
