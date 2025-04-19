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
        
        $this->db->query('INSERT INTO academy_payments (paymentId, playerId, payment_month,payment_year, amount, payment_date, payment_method, transaction_id, payment_status) 
                         VALUES (:payment_id, :player_id, :payment_month,:payment_year, :amount, :payment_date, :payment_method, :transaction_id, :payment_status)');
    
        $this->db->bind(':payment_id', $paymentId);
        $this->db->bind(':player_id', $paymentData['player_id']);
        $this->db->bind(':payment_month', $paymentData['payment_month']);
        $this->db->bind(':payment_year', $paymentData['payment_year']);
        $this->db->bind(':amount', $paymentData['amount']);
        $this->db->bind(':payment_date', $paymentData['payment_date']);
        $this->db->bind(':payment_method', $paymentData['payment_method']);
        $this->db->bind(':transaction_id', $paymentData['transaction_id']);
        $this->db->bind(':payment_status', 'Completed');
    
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
            'Under 10' => 2000,
            'Under 13' => 2500,
            'Under 15' => 2800,
            'Under 17' => 3000,
            'Under 19' => 3200,
            'Open Category(Above 19)' => 3500
        ];
        
        if (!isset($feeStructure[$ageCategory])) {
            return null; // Return null if category not found
        }
        
        return $feeStructure[$ageCategory];
    }
    
    public function getPaidMonths($playerId, $year) {
        $this->db->query('SELECT payment_month FROM academy_payments 
                         WHERE playerId = :player_id 
                         AND payment_year = :year 
                         AND payment_status = "Completed"');
        
        $this->db->bind(':player_id', $playerId);
        $this->db->bind(':year', $year);
        
        $results = $this->db->resultSet();
        
        $paidMonths = [];
        foreach ($results as $row) {
            $paidMonths[] = strtolower($row->payment_month);
        }
        
        return $paidMonths;
    }
    

    public function getPaidPaymentsByMonthYear($month, $year) {
        // SQL query to get paid payments for the specified month and year
        $this->db->query("SELECT p.*, pp.firstName, pp.lastName 
                         FROM academy_payments p
                         JOIN player pp ON p.playerId = pp.playerId
                         WHERE LOWER(p.payment_month) = LOWER(:month) 
                         AND p.payment_year = :year
                         AND p.payment_status = 'Completed'");
        
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);
        
        return $this->db->resultSet();
    }
    
    public function getPendingPaymentsByMonthYear($month, $year) {
        // This query finds academy players who haven't made a payment for the specified month and year
        $this->db->query("SELECT ap.playerId, p.firstName, p.lastName, 
                                ac.amount, :month as payment_month, :year as payment_year,
                                CURRENT_DATE() as payment_date, 'Pending' as payment_status
                         FROM academyplayer ap
                         JOIN player p ON ap.playerId = p.playerId
                         JOIN (
                             SELECT ageCategory, amount FROM (
                                 SELECT 'Under 10' as ageCategory, 2000 as amount UNION
                                 SELECT 'Under 13' as ageCategory, 2500 as amount UNION
                                 SELECT 'Under 15' as ageCategory, 2800 as amount UNION
                                 SELECT 'Under 17' as ageCategory, 3000 as amount UNION
                                 SELECT 'Under 19' as ageCategory, 3200 as amount UNION
                                 SELECT 'Open Category(Above 19)' as ageCategory, 3500 as amount
                             ) as fee_structure
                         ) ac ON ap.ageCategory = ac.ageCategory
                         WHERE ap.playerId NOT IN (
                             SELECT playerId FROM academy_payments 
                             WHERE LOWER(payment_month) = LOWER(:month) 
                             AND payment_year = :year
                         )");
        
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);
        
        return $this->db->resultSet();
    }
    
// for academy player pay fee
public function getPendingPayments($playerId, $currentYear, $currentMonth) {
    // Get all months up to current month
    $months = [
        'january', 'february', 'march', 'april', 'may', 'june',
        'july', 'august', 'september', 'october', 'november', 'december'
    ];
    
    // Get paid months for current year
    $paidMonths = $this->getPaidMonths($playerId, $currentYear);
    
    $pendingPayments = [];
    
    // Check each month up to current month
    for ($i = 0; $i < $currentMonth; $i++) {
        $month = $months[$i];
        if (!in_array($month, $paidMonths)) {
            $pendingPayments[] = [
                'month' => ucfirst($month),
                'year' => $currentYear,
                'status' => 'Pending'
            ];
        }
    }
    
    // Also check for previous year's pending payments (optional)
    $previousYear = $currentYear - 1;
    $paidMonthsPrevYear = $this->getPaidMonths($playerId, $previousYear);
    
    // Add all 12 months for previous year if they're not paid
    foreach ($months as $month) {
        if (!in_array($month, $paidMonthsPrevYear)) {
            $pendingPayments[] = [
                'month' => ucfirst($month),
                'year' => $previousYear,
                'status' => 'Pending'
            ];
        }
    }
    
    return $pendingPayments;
}


}
