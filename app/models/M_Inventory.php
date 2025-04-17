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

    // Add new item to the inventory
    public function addItem($name, $price, $quantity, $category, $image)
    {
        if ($price < 0) {
            throw new Exception("Price cannot be negative!");
        }

        if ($quantity < 0) {
            throw new Exception("Quantity cannot be negative!");
        }

        // Ensure $price is a decimal, $quantity is an integer, and $name is a string
        $query = "INSERT INTO inventory (name, price, quantity,  category,image) VALUES (:name, :price, :quantity,  :category,:image)";
        $this->db->query($query);

        // Bind the parameters to the query
        $this->db->bind(':name', $name);
        $this->db->bind(':price', $price);
        $this->db->bind(':quantity', $quantity);
        
        $this->db->bind(':category', $category);  // Bind category to the query
        $this->db->bind(':image', $image);

        // Execute the query
        return $this->db->execute();
    }

    // Update an existing inventory item
    public function updateItem($data)
    {
        // Fetch the existing item details before updating
        $this->db->query("SELECT * FROM inventory WHERE id = :id");
        $this->db->bind(':id', $data['id']);
        $existingItem = $this->db->single();

        // If no new image is uploaded, retain the existing image
        $image = !empty($data['image']) ? $data['image'] : $existingItem->image;

        // Update the item in the database
        $this->db->query('UPDATE inventory SET name = :name, price = :price, quantity = :quantity, image = :image, category = :category WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':image', $image);
        $this->db->bind(':category', $data['category']);  // Bind category to the update query

        return $this->db->execute();
    }

    // Delete an inventory item
    public function deleteItem($id)
    {
        $this->db->query('DELETE FROM inventory WHERE id = :id');
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    // Check if a product with the same name already exists
    public function isDuplicateProduct($name)
    {
        // Use query() instead of prepare() as you did in your Database class
        $this->db->query("SELECT COUNT(*) AS count FROM inventory WHERE name = :name");
        $this->db->bind(':name', $name);

        // Execute and fetch the result
        $result = $this->db->single();

        // Now access the count properly
        return $result->count > 0;  // Access the 'count' property instead of 'COUNT'
    }

    // Get an item by ID
    public function getItemById($id)
    {
        $this->db->query("SELECT * FROM inventory WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getDistinctCategories() {
        $this->db->query("SELECT DISTINCT category FROM inventory");
        return $this->db->resultSet();
    }
    
    public function updateQuantity($productId, $quantityToReduce) {
        $this->db->query('UPDATE inventory SET quantity = quantity - :quantityToReduce WHERE id = :id AND quantity >= :quantityToReduce');
        $this->db->bind(':id', $productId);
        $this->db->bind(':quantityToReduce', $quantityToReduce);
        return $this->db->execute();
    }
    
    
}
