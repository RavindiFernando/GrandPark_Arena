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
  
  public function getEvents() {
    $currentDate = date('Y-m-d');
    $this->db->query('SELECT COUNT(*) as total_events FROM `event` WHERE date >= :currentDate AND status = "confirmed" AND pay_status="paid"');
    $this->db->bind(':currentDate', $currentDate);
    $totalEvents = $this->db->single()->total_events;
    
    $this->db->query('SELECT COUNT(*) as upcoming_events FROM `event` WHERE date >= :currentDate AND status = "confirmed"');
    $this->db->bind(':currentDate', $currentDate);
    $upcomingEvents = $this->db->single()->upcoming_events;
    
    return ['total' => $totalEvents, 'upcoming' => $upcomingEvents];
}

public function getAllNotifications() {
  $this->db->query('SELECT * FROM manage_Notification ORDER BY id DESC');
  if ($this->db->execute()) {
      return $this->db->resultSet();
  }
  return [];
}
  
public function getUserNotifications($userRole) {
  $this->db->query('SELECT * FROM manage_Notification WHERE role = :role OR role = "all" ORDER BY id DESC');
  $this->db->bind(':role', $userRole);
  return $this->db->resultSet();
}


  
  }
?>
