<?php
class Payment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPaidPayments($month) {
        // Convert month name to month number (1-12)
        $monthNumber = date('m', strtotime("1 $month 2024"));
        
        $this->db->query('SELECT ap.*, p.firstName, p.lastName 
                         FROM academy_payments ap 
                         JOIN player p ON ap.playerId = p.playerId 
                         WHERE MONTH(ap.payment_date) = :month 
                         AND ap.payment_status = "Completed"');  // Changed from "paid" to "Completed"
        $this->db->bind(':month', $monthNumber);
        return $this->db->resultSet();
    }
    
    public function getPendingPayments($month) {
        $monthNumber = date('m', strtotime("1 $month 2024"));
        
        $this->db->query('SELECT p.playerId, p.firstName, p.lastName, 2500.00 as amount, 
                            LAST_DAY(:month_date) as payment_date, "Pending" as payment_status
                         FROM player p 
                         WHERE p.playerType = "Academy" 
                         AND p.playerId NOT IN (
                            SELECT playerId 
                            FROM academy_payments 
                            WHERE MONTH(payment_date) = :month 
                            AND payment_status = "Completed"
                         )');
                         
        $this->db->bind(':month', $monthNumber);
        $this->db->bind(':month_date', date('Y-m-d', strtotime("1 $month 2024")));
        
        return $this->db->resultSet();
    }
    
    
    
}
