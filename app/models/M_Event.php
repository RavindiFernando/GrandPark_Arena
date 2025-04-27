<?php


class M_Event
{
    private $db;

    
    public function __construct()
    {
        
        $this->db = new Database(); 
        
    }
    

    public function addBooking($data, $playerId) {
        
        $this->db->query('SELECT COUNT(*) as count FROM event 
                         WHERE userId = :playerId 
                         AND date = :date 
                         AND time_from = :time_from 
                         AND time_to = :time_to 
                         AND event_type = :event_type');
        
        $this->db->bind(':playerId', $playerId);
        $this->db->bind(':date', $data['date']);
        $this->db->bind(':time_from', $data['time_from']);
        $this->db->bind(':time_to', $data['time_to']);
        $this->db->bind(':event_type', $data['event_type']);
        
        $result = $this->db->single();
        
        
        if ($result->count > 0) {
            return true; 
        }
        
        
        $this->db->query('SELECT firstName, lastName FROM player WHERE playerId = :playerId');
        $this->db->bind(':playerId', $playerId);
        $player = $this->db->single();
        
        $fullName = $player->firstName . ' ' . $player->lastName;
    
        
        $this->db->query('INSERT INTO event (name, event_type, date, time_from, time_to, contact, email, pay_status, status, payment, userId)
                          VALUES (:name, :event_type, :date, :time_from, :time_to, :contact, :email, :pay_status, :status, :price, :playerId)');
    
        $this->db->bind(':name', $fullName);
        $this->db->bind(':event_type', $data['event_type']);
        $this->db->bind(':date', $data['date']);
        $this->db->bind(':time_from', $data['time_from']);
        $this->db->bind(':time_to', $data['time_to']);
        $this->db->bind(':contact', $data['contact']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':pay_status', $data['pay_status']);
        $this->db->bind(':playerId', $playerId);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':price', $data['price']);
    
        try {
            return $this->db->execute();
        } catch (Exception $e) {
            error_log('Database error: ' . $e->getMessage());
            return false;
        }
    }
    
    
    

    
    public function getSessionEvent()
    {
        
        $this->db->query('SELECT * FROM event ORDER BY date DESC');
        if($this->db->execute()){
            return $this->db->resultSet();
        }
        else{
            die('cannot find a user that id');
        } 
    }


    public function getAllBookings($playerId)
    {

        
        $this->db->query('SELECT * FROM event WHERE userId = :playerId ORDER BY date ASC');
        
      
        $this->db->bind(':playerId', $playerId);
        
     

        if ($this->db->execute()) {
            
            return $this->db->resultSet();
        } else {
           
            die("Database query failed: " . $this->db->error());
        }
    }

    
    

    public function deleteEventById2($eventId) {
        try {
            $query = "DELETE FROM `event` WHERE eventId = :eventId";
            $this->db->query($query);
            $this->db->bind(':eventId', $eventId);
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Delete error: " . $e->getMessage());
            return false;
        }
    }
   
    public function checkAvailableSlot($date, $time_from, $time_to) {
     
        $sqlCheckOverlap = "SELECT * FROM event 
                            WHERE date = :date 
                            AND (time_from < :time_to AND time_to > :time_from) 
                            AND status = 'confirmed'"; 
        
        $this->db->query($sqlCheckOverlap);
        $this->db->bind(':date', $date);
        $this->db->bind(':time_from', $time_from);
        $this->db->bind(':time_to', $time_to);
        $this->db->execute();
        
      
        if ($this->db->rowCount() > 0) {
            return false; 
        }
        
       
        return true;
    }
    
    
    
    public function getConfirmedSlots() {
      
        $query = "SELECT DISTINCT date FROM event WHERE status = 'confirmed'";
        $this->db->query($query);
        $confirmedDates = [];
        
        if($this->db->execute()) {
            $confirmedDates = $this->db->resultSet();
        }
        
        
        $query = "SELECT DISTINCT date FROM blockedslots WHERE venue = 'Outdoor'";
        $this->db->query($query);
        
        if($this->db->execute()) {
            $blockedDates = $this->db->resultSet();
            
           
            foreach ($blockedDates as $blockedDate) {
                
                $exists = false;
                foreach ($confirmedDates as $confirmedDate) {
                    if ($confirmedDate->date === $blockedDate->date) {
                        $exists = true;
                        break;
                    }
                }
                
               
                if (!$exists) {
                    $confirmedDates[] = $blockedDate;
                }
            }
        }
        
        
        $query = "SELECT date, startTime FROM blockedslots WHERE venue = 'Outdoor'";
        $this->db->query($query);
        $blockedSlots = [];
        
        if($this->db->execute()) {
            $blockedSlots = $this->db->resultSet();
        }
        
        return [
            'confirmedDates' => $confirmedDates,
            'blockedSlots' => $blockedSlots
        ];
    }
    
    

    public function updateStatusToRefunded($eventId, $cancelReason = '') {
        $currentDate = date('Y-m-d');
        
        $this->db->query("UPDATE event SET status = :status, cancel_date = :cancel_date, cancel_reason = :cancel_reason 
                          WHERE eventId = :eventId AND pay_status = 'paid'");
        
        $this->db->bind(':status', 'cancel');
        $this->db->bind(':cancel_date', $currentDate);
        $this->db->bind(':cancel_reason', $cancelReason);
        $this->db->bind(':eventId', $eventId);
        
        return $this->db->execute();
    }
    
    
    

    
    public function updatePaymentStatus($eventId, $status) {
       
        $currentDate = date('Y-m-d');
        
      
        $query = "UPDATE event SET pay_status = :status, paid_date = :paid_date WHERE eventId = :eventId";
        
        $this->db->query($query);
        $this->db->bind(':status', $status);
        $this->db->bind(':paid_date', $currentDate);
        $this->db->bind(':eventId', $eventId);
        
        return $this->db->execute();
    }
    
    
    public function getEventById($eventId) {
        $query = "SELECT * FROM event WHERE eventId = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        return $this->db->single();
    }
    
    public function updateCancellationDate($eventId) {
        $currentDate = date('Y-m-d');
        $this->db->query("UPDATE event SET cancel_date = :cancel_date WHERE eventId = :eventId AND pay_status = 'paid'");
        $this->db->bind(':cancel_date', $currentDate);
        $this->db->bind(':eventId', $eventId);
        return $this->db->execute();
    }
    

public function getBookingDetailsByDate($date) {
    $query = "SELECT event_type, time_from, time_to FROM event 
              WHERE date = :date AND status = 'confirmed'";
    $this->db->query($query);
    $this->db->bind(':date', $date);
    $this->db->execute();
    return $this->db->resultSet();
}

public function checkBlockedSlotOverlap($date, $time_from, $time_to) {
   
    $query = "SELECT * FROM blockedslots 
              WHERE venue = 'Outdoor' 
              AND date = :date 
              AND (
                  (startTime <= :time_from AND DATE_ADD(startTime, INTERVAL 1 HOUR) > :time_from) OR
                  (startTime < :time_to AND DATE_ADD(startTime, INTERVAL 1 HOUR) >= :time_to) OR
                  (startTime >= :time_from AND DATE_ADD(startTime, INTERVAL 1 HOUR) <= :time_to)
              )";
    
    $this->db->query($query);
    $this->db->bind(':date', $date);
    $this->db->bind(':time_from', $time_from);
    $this->db->bind(':time_to', $time_to);
    $this->db->execute();
    
    
    return $this->db->rowCount() > 0;
}

public function getHourlyRates() {
    $rates = [
        'Normal' => 1000,
        'Executive' => 2000
    ];
    
    
    $this->db->query("SELECT rate_name, Price_per_hour FROM EventHourlyRate WHERE rate_name IN ('Normal', 'Executive')");
    
    if ($this->db->execute()) {
        $results = $this->db->resultSet();
        
        foreach ($results as $result) {
            if ($result->rate_name === 'Normal') {
                $rates['Normal'] = $result->Price_per_hour;
            } else if ($result->rate_name === 'Executive') {
                $rates['Executive'] = $result->Price_per_hour;
            }
        }
    }
    
    return $rates;
}

    
    }

    