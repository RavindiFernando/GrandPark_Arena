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




public function getPlayerSessionStats($playerId) {
  // Get current month and year
  $currentMonth = date('m');
  $currentYear = date('Y');
  
  // Get total sessions completed
  $this->db->query("SELECT COUNT(*) as total_completed 
                   FROM privatesession 
                   WHERE playerId = :playerId 
                   AND status = 'Confirmed' 
                   AND date <= CURRENT_DATE()");
  $this->db->bind(':playerId', $playerId);
  $totalCompleted = $this->db->single()->total_completed;
  
  // Get weekly sessions data for the current month
  $this->db->query("SELECT 
                      WEEK(date, 1) - WEEK(DATE_SUB(date, INTERVAL DAYOFMONTH(date)-1 DAY), 1) + 1 as week_number,
                      COUNT(CASE WHEN type = 'Private Coaching' THEN 1 END) as coaching_sessions,
                      COUNT(CASE WHEN type = 'Net Booking' THEN 1 END) as net_bookings
                    FROM privatesession 
                    WHERE playerId = :playerId 
                    AND MONTH(date) = :month 
                    AND YEAR(date) = :year
                    AND status = 'Confirmed'
                    GROUP BY week_number
                    ORDER BY week_number");
  $this->db->bind(':playerId', $playerId);
  $this->db->bind(':month', $currentMonth);
  $this->db->bind(':year', $currentYear);
  $weeklyData = $this->db->resultSet();
  
  // Get monthly progress data for the last 4 months
  $this->db->query("SELECT 
                      MONTH(date) as month,
                      YEAR(date) as year,
                      COUNT(*) as session_count
                    FROM privatesession 
                    WHERE playerId = :playerId 
                    AND status = 'Confirmed'
                    AND date <= CURRENT_DATE()
                    GROUP BY YEAR(date), MONTH(date)
                    ORDER BY YEAR(date) DESC, MONTH(date) DESC
                    LIMIT 4");
  $this->db->bind(':playerId', $playerId);
  $monthlyProgress = $this->db->resultSet();
  
  return [
      'total_completed' => $totalCompleted,
      'weekly_data' => $weeklyData,
      'monthly_progress' => $monthlyProgress
  ];
}


public function getEventsByPlayerId($playerId) {
  $currentDate = date('Y-m-d');
  
  // Get total confirmed and paid events for this player
  $this->db->query('SELECT COUNT(*) as total_events 
                   FROM `event` 
                   WHERE userId = :playerId 
                   AND date >= :currentDate 
                   AND status = "confirmed" 
                   AND pay_status = "paid"');
  $this->db->bind(':playerId', $playerId);
  $this->db->bind(':currentDate', $currentDate);
  $totalEvents = $this->db->single()->total_events;
  
  // Get upcoming confirmed events for this player (regardless of payment status)
  $this->db->query('SELECT COUNT(*) as upcoming_events 
                   FROM `event` 
                   WHERE userId = :playerId 
                   AND date >= :currentDate 
                   AND status = "confirmed" AND pay_status = "pending"');
  $this->db->bind(':playerId', $playerId);
  $this->db->bind(':currentDate', $currentDate);
  $upcomingEvents = $this->db->single()->upcoming_events;
  
  return ['total' => $totalEvents, 'upcoming' => $upcomingEvents];
}


public function getAcademySessionTypes($playerId) {
  $this->db->query("SELECT 
                      type as sessionType,
                      COUNT(*) as session_count
                    FROM privatesession 
                    WHERE playerId = :playerId 
                    AND MONTH(date) = MONTH(CURRENT_DATE())
                    AND YEAR(date) = YEAR(CURRENT_DATE())
                    GROUP BY type");
  $this->db->bind(':playerId', $playerId);
  return $this->db->resultSet();
}



  }
?>
