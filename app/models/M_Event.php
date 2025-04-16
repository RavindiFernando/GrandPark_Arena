<?php
// Assuming that you have a Database class included here or defined somewhere in the project.
//require_once '../libraries/Database.php';
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';

class M_Event
{
    private $db;

    // Constructor to initialize Database
    public function __construct()
    {
        //echo "Initializing M_Event..."; // Debug message
        $this->db = new Database(); // Initialize Database connection
        
    }
    /*
    public function addBooking($data, $playerId) {
        // First get player name
        $this->db->query('SELECT firstName, lastName FROM player WHERE playerId = :playerId');
        $this->db->bind(':playerId', $playerId);
        $player = $this->db->single();
        
        $fullName = $player->firstName . ' ' . $player->lastName;
    
        // Insert booking with player name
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
    */

    public function addBooking($data, $playerId) {
        // First check if this is a duplicate request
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
        
        // If a duplicate exists, don't create another entry
        if ($result->count > 0) {
            return true; // Return true to indicate "success" without creating duplicate
        }
        
        // Get player name
        $this->db->query('SELECT firstName, lastName FROM player WHERE playerId = :playerId');
        $this->db->bind(':playerId', $playerId);
        $player = $this->db->single();
        
        $fullName = $player->firstName . ' ' . $player->lastName;
    
        // Insert booking with player name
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
    
    
    

    // Get the event associated with the session ID (eventId in session)
    public function getSessionEvent()
    {
        // SQL query to fetch the event associated with the session ID
        $this->db->query('SELECT * FROM event ORDER BY date DESC');
        if($this->db->execute()){
            return $this->db->resultSet();
        }
        else{
            die('cannot find a user that id');
        } 
    }

    // Get all bookings
    public function getAllBookings($playerId)
    {

        // Prepare the query with a WHERE clause to filter by playerId
        $this->db->query('SELECT * FROM event WHERE userId = :playerId ORDER BY date DESC');
        
        // Bind the playerId to prevent SQL injection
        $this->db->bind(':playerId', $playerId);
        
        // Execute the query

        if ($this->db->execute()) {
            // Return the result set
            return $this->db->resultSet();
        } else {
            // Handle errors gracefully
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
   /* 
    public function checkAvailableSlot($date, $time_from, $time_to) {
        // First, check if there are any confirmed bookings for the entire day
        $sqlCheckConfirmed = "SELECT * FROM event WHERE date = :date AND (status = 'confirmed' OR pay_status = 'confirmed')";
    
        // Bind parameters to prevent SQL injection
        $this->db->query($sqlCheckConfirmed);
        $this->db->bind(':date', $date);
        $this->db->execute();
    
        // If there is any confirmed booking for the entire day, deny new booking
        if ($this->db->rowCount() > 0) {
            return false; // Entire day is booked because there is a confirmed booking
        }
    
        // Check for overlapping time slots
        $sqlCheckOverlap = "SELECT * FROM event 
                            WHERE date = :date 
                            AND (time_from < :time_to AND time_to > :time_from) 
                            AND (status != 'declined')"; // Exclude declined status
    
        $this->db->query($sqlCheckOverlap);
        $this->db->bind(':date', $date);
        $this->db->bind(':time_from', $time_from);
        $this->db->bind(':time_to', $time_to);
        $this->db->execute();
    
        // If there are overlapping bookings, deny the new booking
        if ($this->db->rowCount() > 0) {
            return true; // Slot is already booked for this time period
        }
    
        // If no confirmed bookings for the entire day, and no overlap in the requested time slot, allow booking
        return true;
    }*/

    public function checkAvailableSlot($date, $time_from, $time_to) {
        // Check for overlapping time slots with confirmed bookings
        $sqlCheckOverlap = "SELECT * FROM event 
                            WHERE date = :date 
                            AND (time_from < :time_to AND time_to > :time_from) 
                            AND status = 'confirmed'"; // Only check against confirmed bookings
        
        $this->db->query($sqlCheckOverlap);
        $this->db->bind(':date', $date);
        $this->db->bind(':time_from', $time_from);
        $this->db->bind(':time_to', $time_to);
        $this->db->execute();
        
        // If there are overlapping confirmed bookings, deny the new booking
        if ($this->db->rowCount() > 0) {
            return false; // Time slot is already booked
        }
        
        // If no overlap with confirmed bookings, allow booking
        return true;
    }
    
    
    //for the calander
    public function getConfirmedSlots() {
        $query = "SELECT DISTINCT date FROM event WHERE status = 'confirmed'";
        $this->db->query($query);
        if($this->db->execute()) {
            return $this->db->resultSet();
        }
        return [];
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
    
    
    

    // add to payment process
    public function updatePaymentStatus($eventId, $status) {
        // Get current date in Y-m-d format
        $currentDate = date('Y-m-d');
        
        // Update the query to include paid_date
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
    
    // Add this new method to get booking details for a specific date
public function getBookingDetailsByDate($date) {
    $query = "SELECT event_type, time_from, time_to FROM event 
              WHERE date = :date AND status = 'confirmed'";
    $this->db->query($query);
    $this->db->bind(':date', $date);
    $this->db->execute();
    return $this->db->resultSet();
}

    
    }

    