<?php
class M_PrivateCoaching
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPrivateCoaching()
    {
        $this->db->query('SELECT * FROM coach');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " );
        }
    }
}