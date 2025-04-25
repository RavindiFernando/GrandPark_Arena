<?php
// Assuming that you have a Database class included here or defined somewhere in the project.
//require_once '../libraries/Database.php';
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';

class M_Event2
{
    private $db;

    // Constructor to initialize Database
    public function __construct()
    {
        //echo "Initializing M_Event..."; // Debug message
        $this->db = new Database(); // Initialize Database connection
        
    }


    


    // Get all bookings
    public function getAllBookings()
    {
        $this->db->query('SELECT * FROM `event` ORDER BY date ASC');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    }
    


    public function deleteEventBy($eventId) {
        $query = "DELETE FROM `event` WHERE eventId = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
    }

 /*
    public function deleteEventById($eventId) {
        $currentDate = date('Y-m-d');
        $query = "UPDATE `event` SET `status` = 'declined', `cancel_date` = :cancel_date WHERE `eventId` = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':cancel_date', $currentDate);
        $this->db->execute();
    }*/

    public function deleteEventById($eventId, $reason = 'Not provided') {
        $currentDate = date('Y-m-d');
        $query = "UPDATE `event` SET `status` = 'declined', `cancel_date` = :cancel_date, `cancel_reason` = :reason WHERE `eventId` = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':cancel_date', $currentDate);
        $this->db->bind(':reason', $reason);
        $this->db->execute();
    }
    

    /*
    public function UpdateEventById($eventId){
        $currentDate = date('Y-m-d'); // Get only current date without time
        $query = "UPDATE `event` SET `status` = 'confirmed', `confirmed_date` = :confirmed_date WHERE `eventId` = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':confirmed_date', $currentDate);
        return $this->db->execute();
    }*/

    public function UpdateEventById($eventId){
        $currentDate = date('Y-m-d'); // Get only current date without time
        $query = "UPDATE `event` SET `status` = 'confirmed', `confirmed_date` = :confirmed_date WHERE `eventId` = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':confirmed_date', $currentDate);
        return $this->db->execute();
    }
    
    public function deleteOverlappingEvents($eventId) {
        // First get the details of the accepted event
        $this->db->query("SELECT `date`, `time_from`, `time_to` FROM `event` WHERE `eventId` = :eventId");
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
        $acceptedEvent = $this->db->single();
        
        if (!$acceptedEvent) {
            return ['success' => false, 'overlappingEvents' => []];
        }
        
        // Get all overlapping events before updating them
        $this->db->query("SELECT * FROM `event` 
                         WHERE `eventId` != :eventId
                         AND `date` = :date
                         AND `status` = 'pending'
                         AND (
                             (`time_from` < :time_to AND `time_to` > :time_from)
                         )");
        
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':date', $acceptedEvent->date);
        $this->db->bind(':time_from', $acceptedEvent->time_from);
        $this->db->bind(':time_to', $acceptedEvent->time_to);
        
        $this->db->execute();
        $overlappingEvents = $this->db->resultSet();
        
        // Now update the overlapping events
        $this->db->query("UPDATE `event` SET `status` = 'declined', `cancel_reason` = 'Time slot already booked' 
                         WHERE `eventId` != :eventId
                         AND `date` = :date
                         AND `status` = 'pending'
                         AND (
                             (`time_from` < :time_to AND `time_to` > :time_from)
                         )");
        
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':date', $acceptedEvent->date);
        $this->db->bind(':time_from', $acceptedEvent->time_from);
        $this->db->bind(':time_to', $acceptedEvent->time_to);
        
        $updateResult = $this->db->execute();
        
        // Return both the update result and the list of affected events
        return [
            'success' => $updateResult,
            'overlappingEvents' => $overlappingEvents
        ];
    }
    
    
    // Add a new method to get user details for multiple events
    public function getUserDetailsForEvents($eventIds) {
        if (empty($eventIds)) {
            return [];
        }
        
        // Create placeholders for the IN clause
        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));
        
        // Make sure the join is correct - check your actual table structure
        $this->db->query("SELECT e.*, u.email FROM `event` e 
                         JOIN `users` u ON e.userId = u.userId 
                         WHERE e.eventId IN ($placeholders)");
        
        // Bind all event IDs to the query
        foreach ($eventIds as $index => $id) {
            $this->db->bind($index + 1, $id);
        }
        
        $this->db->execute();
        return $this->db->resultSet();
    }
    
    
    
    
    public function UpdateEventById3($eventId){
        // First get the date from the specified event
        $dateQuery = "SELECT `date` FROM `event` WHERE `eventId` = :eventId";
        $this->db->query($dateQuery);
        $this->db->bind(':eventId', $eventId);
        $eventDate = $this->db->single()->date;
    
        // Then update all other events with the same date
        $updateQuery = "UPDATE `event` SET `status` = 'declined' 
                       WHERE `eventId` != :eventId 
                       AND `date` = :date";
        $this->db->query($updateQuery);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':date', $eventDate);
        
        return $this->db->execute();
    }
    
    

    public function getConfirmedBookings()
    {
        $currentDate = date('Y-m-d');
        $this->db->query('SELECT * FROM `event` WHERE status = "cancel" AND date >= :currentDate');
        $this->db->bind(':currentDate', $currentDate);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    }
    
    public function getManualPaymentBookings() {
        $this->db->query('SELECT * FROM `event` WHERE status = "confirmed"');
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    }
    
    
    public function UpdateEventById4($eventId) {
        $currentDate = date('Y-m-d');
        $query = "UPDATE `event` 
                  SET `pay_status` = 'paid',
                      `paid_date` = :paid_date 
                  WHERE `eventId` = :eventId";
    
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->bind(':paid_date', $currentDate);
        
        return $this->db->execute();
    }

    public function getUpcomingEvents() {
        $currentDate = date('Y-m-d');
        $this->db->query('SELECT * FROM `event` WHERE date >= :currentDate AND status = "confirmed" ORDER BY date ASC LIMIT 2');
        $this->db->bind(':currentDate', $currentDate);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    }
    
    public function addNotification($data)
    {
        try {
            $query = "INSERT INTO manage_Notification (role, description, image) VALUES (:role, :description, :image)";
            $this->db->query($query);
            $this->db->bind(':role', $data['role']);
            $this->db->bind(':description', $data['description']);
            $this->db->bind(':image', $data['image']);
    
            return $this->db->execute();
        } catch (Exception $e) {
            // Log the error
            error_log('Error adding notification: ' . $e->getMessage());
            return false;
        }
    }
    
    

    public function getAllNotifications() {
        $this->db->query('SELECT * FROM manage_Notification ORDER BY id DESC');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        }
        return [];
    }

    public function deleteNotification($id) {
        $this->db->query('DELETE FROM manage_Notification WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
      }
    
      public function updateNotification($id, $data) {
        $query = "UPDATE manage_Notification 
                  SET role = :role, 
                      description = :description";
        
        // Only update image if provided
        if ($data['image']) {
            $query .= ", image = :image";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind(':id', $id);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':description', $data['description']);
        
        if ($data['image']) {
            $this->db->bind(':image', $data['image']);
        }
        
        return $this->db->execute();
    }
    
    public function getEventById($eventId) {
        $this->db->query('SELECT * FROM `event` WHERE eventId = :eventId');
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
        return $this->db->single();
    }
    
    public function getUserDetailsByEventId($eventId) {
        $this->db->query('SELECT e.*, u.email FROM `event` e 
                         JOIN `users` u ON e.userId = u.userId 
                         WHERE e.eventId = :eventId');
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
        return $this->db->single();
    }
    
    
    

    }


