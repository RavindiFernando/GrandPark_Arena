<?php
class M_VenueManagement {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all venues
    public function getVenues() {
        $this->db->query('SELECT * FROM Venue ORDER BY id');
        return $this->db->resultSet();
    }

    // Add a new venue
    public function addVenue($data) {
        $this->db->query('INSERT INTO Venue (name, price) VALUES (:name, :price)');
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);

        // Execute
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Get venue by ID
    public function getVenueById($id) {
        $this->db->query('SELECT * FROM Venue WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update venue
    public function updateVenue($data) {
        $this->db->query('UPDATE Venue SET name = :name, price = :price WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);

        // Execute
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Delete venue
    public function deleteVenue($id) {
        $this->db->query('DELETE FROM Venue WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $id);

        // Execute
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Calculate total net
    public function getTotalNet() {
        $this->db->query('SELECT SUM(price) as total FROM Venue');
        $row = $this->db->single();
        return $row->total ?? 0;
    }
}