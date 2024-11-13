<?php
// Assuming that you have a Database class included here or defined somewhere in the project.
require_once '../libraries/Database.php';
require_once '../libraries/Controller.php';
require_once '../config/config.php';

class M_Event
{
    private $db;

    // Constructor to initialize Database
    public function __construct()
    {
        echo "Initializing M_Event..."; // Debug message
        $this->db = new Database(); // Initialize Database connection
        echo "Database instance created."; // Debug message
        if(empty($this->db->query('SELECT * FROM event')))
        {
            echo 'yes';
        }
        else{
            echo 'no';
            
        }
        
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
        $this->db->query('INSERT INTO event ( name, event_type, date, time_from, time_to, contact, email, payment, pay_status, status)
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
        return $this->db->resultSet(); // Assuming resultSet() fetches multiple rows
    }

    // Get all bookings
    public function getAllBookings()
    {
        $this->db->query('SELECT * FROM event ORDER BY date DESC');
        return $this->db->resultSet(); // Assuming resultSet() fetches multiple rows
    }

    public function deleteEventById($eventId) {
        $query = "DELETE FROM event WHERE eventId = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
    }


    }

$event = new M_Event();
