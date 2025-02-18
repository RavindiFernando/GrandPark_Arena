<?php 
class M_AcademyPayment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    private function generatePaymentId() {
        return 'PAY' . date('Ymd') . rand(1000, 9999);
    }

    public function addPayment($paymentData) {
        $paymentId = $this->generatePaymentId();
        
        $this->db->query('INSERT INTO academy_payments (paymentId, playerId, payment_month, amount, payment_date, payment_method, transaction_id, payment_status) 
                         VALUES (:payment_id, :player_id, :payment_month, :amount, :payment_date, :payment_method, :transaction_id, :payment_status)');
    
        $this->db->bind(':payment_id', $paymentId);
        $this->db->bind(':player_id', $paymentData['player_id']);
        $this->db->bind(':payment_month', $paymentData['payment_month']);
        $this->db->bind(':amount', $paymentData['amount']);
        $this->db->bind(':payment_date', $paymentData['payment_date']);
        $this->db->bind(':payment_method', $paymentData['payment_method']);
        $this->db->bind(':transaction_id', $paymentData['transaction_id']);
        $this->db->bind(':payment_status', 'Completed');
    
        return $this->db->execute();
    }
}
