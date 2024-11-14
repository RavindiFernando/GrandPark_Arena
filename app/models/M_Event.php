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

    // Add a new event booking to the database
    public function addBooking($data)
    {
        // Prepare the SQL query
        $this->db->query('INSERT INTO `event` ( name, event_type, date, time_from, time_to, contact, email, payment, pay_status, status)
                          VALUES (:eventId, :name, :event_type, :date, :time_from, :time_to, :contact, :email, :payment, :pay_status, :status)');
    
        // Bind the data
        //$this->db->bind(':eventId', $data['eventId']); // Fixed the case to match the key in controller
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':event_type', $data['event_type']);
        $this->db->bind(':date', $data['date']);
        $this->db->bind(':time_from', $data['time_from']);
        $this->db->bind(':time_to', $data['time_to']);
        $this->db->bind(':contact', $data['contact']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':payment', isset($data['payment']) ? $data['payment'] : 'pending');
        $this->db->bind(':pay_status', isset($data['pay_status']) ? $data['pay_status'] : 'pending');
        $this->db->bind(':status', isset($data['status']) ? $data['status'] : 'pending');
    
        // Execute the query and check for errors
        if ($this->db->execute()) {
            return true;
        } else {
            // Optionally, you can log the error here or return detailed messages for debugging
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
    public function getAllBookings()
    {
        $this->db->query('SELECT * FROM `event`');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " . $this->db->error());
        }
    
    }

    public function deleteEventById($eventId) {
        $query = "DELETE FROM event WHERE eventId = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
    }
   

    public function checkAvailableSlot($date, $time_from, $time_to) {
        // Construct the SQL query directly
        $sql = "SELECT * FROM bookings 
                WHERE date = '$date' 
                AND (time_from < '$time_to' AND time_to > '$time_from')
                AND (status = 'confirm' OR pay_status = 'confirm')";
        
        // Execute the query directly
        $this->db->query($sql);
        
        // Execute and check if there are any results
        if ($this->db->execute()) {
            // Return true if no overlapping bookings are found (meaning the slot is available)
            return $this->db->rowCount() === 0;
        } 
        
    }
    
    
    


    }


