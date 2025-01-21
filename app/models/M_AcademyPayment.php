<?php
class M_AcademyPayment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPaymentsByMonth($month) {
        $this->db->query("SELECT p.firstName, p.lastName, 
                          a.player_id, a.payment_date, a.amount, 
                          a.payment_method, a.transaction_id, a.payment_status
                          FROM academy_fee_payments a 
                          JOIN player p ON a.player_id = p.playerId 
                          WHERE a.payment_month = :month 
                          AND a.payment_status = 'Completed'
                          ORDER BY a.payment_date DESC");
        $this->db->bind(':month', $month);
        return $this->db->resultSet();
    }
    
    public function getPendingPayments($month) {
        $this->db->query("SELECT p.firstName, p.lastName, 
                          a.player_id, a.payment_date, a.amount,
                          a.payment_method, a.transaction_id, a.payment_status
                          FROM academy_fee_payments a 
                          JOIN player p ON a.player_id = p.playerId 
                          WHERE a.payment_month = :month 
                          AND a.payment_status = 'Pending'
                          ORDER BY a.payment_date DESC");
        $this->db->bind(':month', $month);
        return $this->db->resultSet();
    }
}    
