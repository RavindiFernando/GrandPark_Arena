<?php
// Assuming that you have a Database class included here or defined somewhere in the project.

require_once '../libraries/Database.php';
require_once '../libraries/Controller.php';
require_once '../config/config.php';
require_once '../models/M_Event.php';

class M_Event
{
    private $db;

    // Constructor to initialize Database
    public function __construct()
    {
        
        echo "Initializing M_Event..."; // Debug message
        $this->db = new Database(); // Initialize Database connection
        echo "Database instance created."; // Debug message
        $result =$this->db->query('SELECT * FROM events_form ORDER BY date DESC');
        echo $result;
    
        if ($this->db) {
            die("Database connection success.");
        } else {
            die("Database connection fail.");
        }
        
    }

    
    // Add a new event booking to the database
    public function addBooking($data)
    {
        
        // Prepare the SQL query
        $this->db->query('INSERT INTO events_form (session_id, name, event_type, date, time_from, time_to, contact, email, payment, pay_status, status)
                          VALUES (:session_id, :name, :event_type, :date, :time_from, :time_to, :contact, :email, :payment, :pay_status, :status)');
    
        // Bind the data
        $this->db->bind(':session_id', $data['session_id']);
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
            // Print out the last query and error information for debugging
            echo "Error executing query: ";
            return false;
        }
    }
    

    // Get the event associated with the session ID
    public function getSessionEvent($sessionId)
    {
        // SQL query to fetch the event associated with the session ID
        $this->db->query('SELECT * FROM events_form WHERE session_id = :session_id ORDER BY id DESC LIMIT 1');
        $this->db->bind(':session_id', $sessionId);
        return $this->db->single();
    }

    public function getAllBookings()
    {
        $this->db->query('SELECT * FROM events_form ORDER BY date DESC');
        return $this->db->resultSet();
    }

}


$event = new M_Event();