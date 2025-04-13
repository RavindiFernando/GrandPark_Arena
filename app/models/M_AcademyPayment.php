<?php
class M_AcademyPayment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addPayment($data) {
        $this->db->query('INSERT INTO academy_payments (player_id, payment_month, amount, payment_date, payment_method, transaction_id, payment_status) 
                          VALUES (:player_id, :payment_month, :amount, :payment_date, :payment_method, :transaction_id, :payment_status)');
        
        $this->db->bind(':player_id', $data['player_id']);
        $this->db->bind(':payment_month', $data['payment_month']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':payment_date', $data['payment_date']);
        $this->db->bind(':payment_method', $data['payment_method']);
        $this->db->bind(':transaction_id', $data['transaction_id']);
        $this->db->bind(':payment_status', $data['payment_status']);

        return $this->db->execute();
    }

    public function getPlayerAgeCategory($playerId) {
        try {
            // Use the exact column name 'ageCategory' as shown in your database
            $this->db->query('SELECT ageCategory  FROM academyplayer WHERE playerId = :player_id');
            $this->db->bind(':player_id', $playerId);
            
            $row = $this->db->single();
            
            if ($row && $row->ageCategory) {
                return $row->ageCategory;
            }
            
            // If no age category found, log it and return null
            error_log("No age category found for player ID: $playerId");
            return null;
        } catch (Exception $e) {
            error_log("Database error in getPlayerAgeCategory: " . $e->getMessage());
            return null;
        }
    }
    
    public function getFeeAmountByCategory($ageCategory) {
        // Define fee amounts for each age category based on your actual database values
        $feeStructure = [
            'Under 13' => 1000,
            'Under 15' => 1200,
            'Under 17' => 1500,
            'Under 19' => 1800,
            'Senior' => 2000
        ];
        
        if (!isset($feeStructure[$ageCategory])) {
            return null; // Return null if category not found
        }
        
        return $feeStructure[$ageCategory];
    }
    
    
}
