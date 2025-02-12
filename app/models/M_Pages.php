<?php 
  class M_Pages {
    private $db;
    public function __construct(){
        $this->db = new Database();
    } 

    public function getUsers() {
        $this->db->query('SELECT * FROM Users');
        return $this->db->resultSet();
    }

    public function getUpcomingEvents() {
      $currentDate = date('Y-m-d');
      $this->db->query('SELECT * FROM `event` WHERE date >= :currentDate AND status = "confirmed" AND pay_status ="paid" ORDER BY date ASC LIMIT 2');
      $this->db->bind(':currentDate', $currentDate);
      
      if ($this->db->execute()) {
          return $this->db->resultSet();
      } else {
          die("Database query failed: " . $this->db->error());
      }
  }
  
  
  
  }
?>
