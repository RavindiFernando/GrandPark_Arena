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
        return $this->db->resultSet();
    }
}