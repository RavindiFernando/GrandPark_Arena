<?php
class M_Coaches
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getCoaches()
    {
        $this->db->query('SELECT * FROM coach');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    }
}