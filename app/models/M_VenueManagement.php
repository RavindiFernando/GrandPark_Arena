<?php
class M_VenueManagement {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getVenues() {
        $this->db->query('SELECT * FROM Venue ORDER BY id');
        return $this->db->resultSet();
    }

    public function addVenue($data) {
        $this->db->query('INSERT INTO Venue (name, price) VALUES (:name, :price)');

        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getVenueById($id) {
        $this->db->query('SELECT * FROM Venue WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateVenue($data) {
        $this->db->query('UPDATE Venue SET name = :name, price = :price WHERE id = :id');

        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deleteVenue($id) {
        $this->db->query('DELETE FROM Venue WHERE id = :id');

        $this->db->bind(':id', $id);

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }


}