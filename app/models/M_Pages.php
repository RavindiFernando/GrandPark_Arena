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

  public function getUpcomingEvents2() {
    $currentDate = date('Y-m-d');
    $this->db->query('SELECT * FROM `event` WHERE date >= :currentDate AND status = "confirmed" AND pay_status ="paid" ORDER BY date ASC LIMIT 2 ');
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

public function getCoaches2() {
  $this->db->query('
    SELECT 
      name, 
      credentials, 
      chargePerHour, 
      image, 
      (SELECT COUNT(*) FROM coach) as total_count 
    FROM coach 
    ORDER BY chargePerHour DESC 
    LIMIT 6
  ');

  return $this->db->resultSet();
}


public function getCoachSessionStats($coachId) {
  $this->db->query("SELECT 
                      (SELECT COUNT(*) FROM privatesession 
                       WHERE coachId = :coachId 
                       AND MONTH(date) = MONTH(CURRENT_DATE())
                       AND YEAR(date) = YEAR(CURRENT_DATE())
                       AND status = 'Completed') as monthly_sessions,
                      (SELECT COUNT(*) FROM privatesession 
                       WHERE coachId = :coachId 
                       AND status = 'Completed') as total_sessions");
  $this->db->bind(':coachId', $coachId);
  return $this->db->single();
}


public function getUpcomingSessions($coachId) {
  $this->db->query("SELECT p.*, pl.firstName, pl.lastName 
                    FROM privatesession p
                    JOIN player pl ON p.playerId = pl.playerId
                    WHERE p.coachId = :coachId 
                    AND p.date >= CURRENT_DATE()
                    AND p.status = 'Upcoming'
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
                    AND status = 'Completed'
                    GROUP BY type");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}

/*
public function getMonthlySessionTypes($coachId) {
  $this->db->query("SELECT 
                      type,
                      COUNT(*) as session_count
                    FROM privatesession 
                    WHERE coachId = :coachId 
                    AND MONTH(date) = MONTH(CURRENT_DATE())
                    AND YEAR(date) = YEAR(CURRENT_DATE())
                    AND status = 'Confirmed'
                    GROUP BY type");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}
*/

public function getPlayerSessionStats($playerId) {
  // Get total sessions completed
  $this->db->query("SELECT COUNT(*) as total_completed 
                   FROM privatesession 
                   WHERE playerId = :playerId 
                   AND status = 'Completed' 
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
                    AND date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                    AND status = 'Upcoming'
                    GROUP BY week_number
                    ORDER BY week_number");
  $this->db->bind(':playerId', $playerId);
  $weeklyData = $this->db->resultSet();
  
  // Get monthly progress data for the last 5 months
  $this->db->query("SELECT 
                      MONTH(date) as month,
                      YEAR(date) as year,
                      COUNT(*) as session_count
                    FROM privatesession 
                    WHERE playerId = :playerId 
                    AND status = 'Completed'
                    AND date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                    GROUP BY YEAR(date), MONTH(date)
                    ORDER BY YEAR(date) ASC, MONTH(date) ASC
                    LIMIT 5");
  $this->db->bind(':playerId', $playerId);
  $monthlyProgress = $this->db->resultSet();
  
  // Get monthly data for Sessions & Net Bookings for the last 5 months
  $this->db->query("SELECT 
                      DATE_FORMAT(date, '%Y-%m') as month_key,
                      DATE_FORMAT(date, '%M %Y') as month_name,
                      COUNT(CASE WHEN type = 'Private Coaching' THEN 1 END) as coaching_sessions,
                      COUNT(CASE WHEN type = 'Net Booking' THEN 1 END) as net_bookings
                    FROM privatesession 
                    WHERE playerId = :playerId 
                    AND date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                    AND status = 'Completed'
                    GROUP BY month_key, month_name
                    ORDER BY month_key ASC");
  $this->db->bind(':playerId', $playerId);
  $monthlyData = $this->db->resultSet();
  
  return [
      'total_completed' => $totalCompleted,
      'weekly_data' => $weeklyData,
      'monthly_progress' => $monthlyProgress,
      'monthly_data' => $monthlyData
  ];
}



public function getEventsByPlayerId($playerId) {
  $currentDate = date('Y-m-d');
  
  // Get total confirmed and paid events for this player
  $this->db->query('SELECT COUNT(*) as total_events 
                   FROM `event` 
                   WHERE userId = :playerId 
                   AND date <= :currentDate 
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
                   AND status = "confirmed" AND pay_status = "paid"');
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

/*
public function getMonthlyPlayerGrowth() {
  // Get data for the last 5 months
  $this->db->query("SELECT 
                    DATE_FORMAT(registration_date, '%Y-%m') as month,
                    DATE_FORMAT(registration_date, '%M') as month_name,
                    COUNT(*) as new_players
                  FROM Users
                  WHERE registration_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                  GROUP BY DATE_FORMAT(registration_date, '%Y-%m'), DATE_FORMAT(registration_date, '%M')
                  ORDER BY DATE_FORMAT(registration_date, '%Y-%m') ASC");
  
  return $this->db->resultSet();
}*/

public function getMonthlyPlayerGrowth() {
  // Get data for the last 5 months, only for General-Player and Academy-Player user types
  $this->db->query("SELECT 
                    DATE_FORMAT(registration_date, '%Y-%m') as month,
                    DATE_FORMAT(registration_date, '%M') as month_name,
                    COUNT(*) as new_players
                  FROM Users
                  WHERE registration_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                  AND (userType = 'General-Player' OR userType = 'Academy-Player')
                  GROUP BY DATE_FORMAT(registration_date, '%Y-%m'), DATE_FORMAT(registration_date, '%M')
                  ORDER BY DATE_FORMAT(registration_date, '%Y-%m') ASC
                  LIMIT 5");
  
  return $this->db->resultSet();
}




public function getNewRegistrations() {
  // Current month registrations
  $this->db->query("SELECT 
                      COUNT(*) as current_month_total,
                      SUM(CASE WHEN userType = 'Academy-Player' THEN 1 ELSE 0 END) as current_month_academy,
                      SUM(CASE WHEN userType = 'General-Player' THEN 1 ELSE 0 END) as current_month_general
                    FROM Users
                    WHERE MONTH(registration_date) = MONTH(CURRENT_DATE())
                    AND YEAR(registration_date) = YEAR(CURRENT_DATE())");
  $currentMonth = $this->db->single();
  
  // Last month registrations
  $this->db->query("SELECT 
                      COUNT(*) as last_month_total,
                      SUM(CASE WHEN userType = 'Academy-Player' THEN 1 ELSE 0 END) as last_month_academy,
                      SUM(CASE WHEN userType = 'General-Player' THEN 1 ELSE 0 END) as last_month_general
                    FROM Users
                    WHERE MONTH(registration_date) = MONTH(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH))
                    AND YEAR(registration_date) = YEAR(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH))");
  $lastMonth = $this->db->single();
  
  return [
      'current' => [
          'total' => $currentMonth->current_month_total ?? 0,
          'academy' => $currentMonth->current_month_academy ?? 0,
          'general' => $currentMonth->current_month_general ?? 0
      ],
      'last' => [
          'total' => $lastMonth->last_month_total ?? 0,
          'academy' => $lastMonth->last_month_academy ?? 0,
          'general' => $lastMonth->last_month_general ?? 0
      ]
  ];
}


// For the age category distribution chart
public function getPlayersByAgeCategory() {
  $this->db->query("SELECT 
                      ageCategory, 
                      COUNT(*) as player_count
                    FROM academyplayer
                    GROUP BY ageCategory
                    ORDER BY 
                      CASE 
                          WHEN ageCategory = 'Under 10' THEN 1
                          WHEN ageCategory = 'Under 13' THEN 2
                          WHEN ageCategory = 'Under 15' THEN 3
                          WHEN ageCategory = 'Under 18' THEN 4
                          ELSE 5
                      END");
  return $this->db->resultSet();
}

// For the monthly new players chart
public function getMonthlyNewPlayers() {
  // Get data for the last 5 months
  $this->db->query("SELECT 
                      DATE_FORMAT(registration_date, '%Y-%m') as month,
                      DATE_FORMAT(registration_date, '%M') as month_name,
                      SUM(CASE WHEN userType = 'Academy-Player' THEN 1 ELSE 0 END) as academy_players,
                      SUM(CASE WHEN userType = 'General-Player' THEN 1 ELSE 0 END) as general_players
                    FROM Users
                    WHERE registration_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                    GROUP BY DATE_FORMAT(registration_date, '%Y-%m'), DATE_FORMAT(registration_date, '%M')
                    ORDER BY DATE_FORMAT(registration_date, '%Y-%m') ASC");
  
  return $this->db->resultSet();
}


public function getTodayUpcomingSessions() {
  // Get current date and time
  $currentDate = date('Y-m-d');
  $currentTime = date('H:i:s');
  
  // Query to get sessions for today that are after the current time
  $this->db->query("SELECT ps.*, 
                    p.firstName, p.lastName, 
                    c.name as coachName, 
                    c.image as coachImage
                    FROM privatesession ps
                    LEFT JOIN player p ON ps.playerId = p.playerId
                    LEFT JOIN coach c ON ps.coachId = c.coachId
                    WHERE ps.date = :currentDate 
                    AND ps.startTime > :currentTime
                    AND ps.status = 'Upcoming'
                    ORDER BY ps.startTime ASC
                    LIMIT 5");
  
  $this->db->bind(':currentDate', $currentDate);
  $this->db->bind(':currentTime', $currentTime);
  
  return $this->db->resultSet();
}

// For the yearly player growth chart
public function getYearlyPlayerGrowth() {
  $this->db->query("SELECT 
                      YEAR(registration_date) as year,
                      COUNT(*) as player_count
                    FROM Users
                    WHERE userType IN ('Academy-Player', 'General-Player')
                    GROUP BY YEAR(registration_date)
                    ORDER BY YEAR(registration_date) ASC
                    LIMIT 4");
  
  return $this->db->resultSet();
}


public function getTopClientsByCoach($coachId) {
  $this->db->query("SELECT 
                      p.firstName, 
                      p.lastName, 
                      COUNT(*) as session_count
                    FROM privatesession ps
                    JOIN player p ON ps.playerId = p.playerId
                    WHERE ps.coachId = :coachId
                    AND ps.status = 'Completed'
                    GROUP BY ps.playerId, p.firstName, p.lastName
                    ORDER BY session_count DESC
                    LIMIT 3");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}




// For the Session Progress chart - new method
// Replace the existing getCoachSessionProgress method with this:
public function getCoachSessionProgress($coachId) {
  // Get monthly session counts for the last 5 months
  $this->db->query("SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month_key,
                    DATE_FORMAT(date, '%M') as month_name,
                    COUNT(*) as session_count
                  FROM privatesession 
                  WHERE coachId = :coachId 
                  AND date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                  AND status = 'Completed'
                  GROUP BY DATE_FORMAT(date, '%Y-%m'), DATE_FORMAT(date, '%M')
                  ORDER BY DATE_FORMAT(date, '%Y-%m') ASC
                  LIMIT 5");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}


public function getSessionsByMonth($coachId) {
  // Get data for the last 5 months
  $this->db->query("SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month_key,
                    DATE_FORMAT(date, '%M') as month_name,
                    COUNT(*) as session_count
                  FROM privatesession 
                  WHERE coachId = :coachId 
                  AND date >= DATE_SUB(CURRENT_DATE(), INTERVAL 5 MONTH)
                  AND status = 'Completed'
                  GROUP BY DATE_FORMAT(date, '%Y-%m'), DATE_FORMAT(date, '%M')
                  ORDER BY DATE_FORMAT(date, '%Y-%m') ASC
                  LIMIT 5");
  $this->db->bind(':coachId', $coachId);
  return $this->db->resultSet();
}


public function getHourlyRates() {
  $this->db->query('SELECT * FROM EventHourlyRate ');
  return $this->db->resultSet();
}

public function updateHourlyRates($normalRate, $executiveRate) {
  // Update normal rate
  $this->db->query('UPDATE EventHourlyRate SET price_per_hour = :price WHERE rate_name = "normal"');
  $this->db->bind(':price', $normalRate);
  $normalRateUpdated = $this->db->execute();
  
  // Update executive rate
  $this->db->query('UPDATE EventHourlyRate SET price_per_hour = :price WHERE rate_name = "Executive"');
  $this->db->bind(':price', $executiveRate);
  $executiveRateUpdated = $this->db->execute();
  
  return $normalRateUpdated && $executiveRateUpdated;
}


// Add this new method to retrieve upcoming private sessions
public function getUpcomingPrivateSessions($playerId) {
  $this->db->query("SELECT ps.*, c.name as coachName 
                   FROM privatesession ps
                   LEFT JOIN coach c ON ps.coachId = c.coachId
                   WHERE ps.playerId = :playerId 
                   AND ps.date >= CURDATE()
                   ORDER BY ps.date ASC, ps.startTime ASC
                   LIMIT 2");
  $this->db->bind(':playerId', $playerId);
  return $this->db->resultSet();
}






  }
?>
