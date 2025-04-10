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
 /* 
public function getUserNotifications($userRole) {
  $this->db->query('SELECT * FROM manage_Notification WHERE role = :role OR role = "all" ORDER BY id DESC');
  $this->db->bind(':role', $userRole);
  return $this->db->resultSet();
}*/

public function getUserNotifications($userRole) {
  // For academy-player and general-player, also check if role is "general-academy"
  if ($userRole == 'General-Player' || $userRole == 'Academy-Player' ) {
      $this->db->query('SELECT * FROM manage_Notification 
                       WHERE role = :role 
                       OR role = "all" 
                       OR role = "general-academy" 
                       ORDER BY id DESC');
  } else {
      // For other roles, keep the original query
      $this->db->query('SELECT * FROM manage_Notification 
                       WHERE role = :role 
                       OR role = "all" 
                       ORDER BY id DESC');
  }
  
  $this->db->bind(':role', $userRole);
  return $this->db->resultSet();
}


public function getPlayerCounts() {
  $this->db->query('SELECT COUNT(*) as total FROM player');
  $totalPlayers = $this->db->single()->total;

  $this->db->query('SELECT COUNT(*) as academy FROM player WHERE playerType = "academy"');
  $academyPlayers = $this->db->single()->academy;

  $this->db->query('SELECT COUNT(*) as general FROM player WHERE playerType = "general"');
  $generalPlayers = $this->db->single()->general;

  return [
      'total' => $totalPlayers,
      'academy' => $academyPlayers,
      'general' => $generalPlayers
  ];
}

public function getUpcomingTournaments() {
  $currentDate = date('Y-m-d');
  $this->db->query('SELECT tournamentName, startDate FROM tournament WHERE startDate >= :currentDate ORDER BY startDate ASC LIMIT 5');
  $this->db->bind(':currentDate', $currentDate);
  
  return $this->db->resultSet();
}

public function getTopCoaches() {
  $this->db->query('SELECT name, credentials,chargePerHour,image FROM coach ORDER BY chargePerHour DESC LIMIT 3');
  return $this->db->resultSet();
}

public function getCoaches() {
  $this->db->query('
    SELECT 
      name, 
      credentials, 
      chargePerHour, 
      image, 
      (SELECT COUNT(*) FROM coach) as total_count 
    FROM coach 
    ORDER BY chargePerHour DESC 
    LIMIT 3
  ');

  return $this->db->resultSet();
}



public function getCoachSessionStats($coachId) {
  $this->db->query("SELECT 
                      (SELECT COUNT(*) FROM privatesession 
                       WHERE coachId = :coachId 
                       AND MONTH(date) = MONTH(CURRENT_DATE())
                       AND YEAR(date) = YEAR(CURRENT_DATE())
                       AND status = 'confirmed') as monthly_sessions,
                      (SELECT COUNT(*) FROM privatesession 
                       WHERE coachId = :coachId 
                       AND status = 'Confirmed') as total_sessions");
  $this->db->bind(':coachId', $coachId);
  return $this->db->single();
}

public function getUpcomingSessions($coachId) {
  $this->db->query("SELECT p.*, pl.firstName, pl.lastName 
                    FROM privatesession p
                    JOIN player pl ON p.playerId = pl.playerId
                    WHERE p.coachId = :coachId 
                    AND p.date >= CURRENT_DATE()
                    AND p.status = 'confirmed'
                    ORDER BY p.date ASC, p.startTime ASC
                    LIMIT 3");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}

public function getMonthlySessionTypes($coachId) {
  $this->db->query("SELECT 
                      type,
                      COUNT(*) as session_count
                    FROM privatesession 
                    WHERE coachId = :coachId 
                    AND MONTH(date) = MONTH(CURRENT_DATE())
                    AND YEAR(date) = YEAR(CURRENT_DATE())
                    AND status = 'confirmed'
                    GROUP BY type");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}





  }
?>
