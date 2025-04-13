<?php
class M_PrivateCoaching
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }


    public function getCoachDetails() {
        $this->db->query('SELECT coachId, name, chargePerHour,specialties,image FROM coach');
        return $this->db->resultSet();
    }
    
    public function getBookedSlotsByVenue($venue) {
        // Base query to get all active sessions
        $query = 'SELECT 
                    privateSessionId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime,
                    venue,
                    type as sessionType,
                    status
                  FROM privateSession 
                  WHERE status NOT IN ("Completed", "Cancelled")';
        
        // Add venue filter if venue is provided
        if (!empty($venue)) {
            $query .= ' AND venue = :venue';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        // Bind venue parameter if venue is provided
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }

    public function getCoachAvailability($coachId, $date = null) {
        // Base query to get coach availability
        $query = 'SELECT 
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime
                  FROM coachAvailability 
                  WHERE coachId = :coachId';
        
        // Add date filter if provided
        if (!empty($date)) {
            $query .= ' AND date = :date';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        // Bind coachId parameter
        $this->db->bind(':coachId', $coachId);
        
        // Bind date parameter if provided
        if (!empty($date)) {
            $this->db->bind(':date', $date);
        }
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
    
    public function getMonthlyAvailability($coachId, $fromDate, $toDate) {
        $query = 'SELECT 
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime
                  FROM coachAvailability 
                  WHERE coachId = :coachId
                  AND date BETWEEN :fromDate AND :toDate
                  ORDER BY date, startTime';
        
        $this->db->query($query);
        $this->db->bind(':coachId', $coachId);
        $this->db->bind(':fromDate', $fromDate);
        $this->db->bind(':toDate', $toDate);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
    
    public function getCoachBookedSessions($coachId, $date) {
        $query = 'SELECT 
                    privateSessionId,
                    coachId,
                    date, 
                    startTime,
                    ADDTIME(startTime, "01:00:00") as endTime,
                    venue,
                    type as sessionType,
                    status
                  FROM privateSession 
                  WHERE coachId = :coachId
                  AND date = :date
                  AND status NOT IN ("Completed", "Cancelled")
                  ORDER BY date, startTime';
        
        $this->db->query($query);
        $this->db->bind(':coachId', $coachId);
        $this->db->bind(':date', $date);
        
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            return [];
        }
    }
    public function addPrivateSession($booking, $transactionId = null) {
        error_log('Starting addPrivateSession with data: ' . print_r($booking, true));
        error_log('Transaction ID: ' . ($transactionId ? $transactionId : 'null'));
        
        // Generate a unique reference code for this specific booking
        $bookingRef = 'REF-' . uniqid() . '-' . rand(1000, 9999);
        
        // Start a transaction to ensure both operations succeed or fail together
        $this->db->beginTransaction();
        error_log('Database transaction started');
        
        try {
            // 1. First insert the private session with a unique reference code
            $query = 'INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type, totalAmount, amountPaid, referenceCode) 
                     VALUES (:coachId, :playerId, :date, :startTime, :venue, :status, :type, :totalAmount, :amountPaid, :referenceCode)';
            
            error_log('Preparing query: ' . $query);
            $this->db->query($query);
        
            // Bind the parameters
            $this->db->bind(':coachId', $booking['coachId']);
            $this->db->bind(':playerId', $booking['playerId']);
            $this->db->bind(':date', $booking['date']);
            $this->db->bind(':startTime', $booking['startTime']);
            $this->db->bind(':venue', $booking['venue']);
            $this->db->bind(':status', $booking['status']);
            $this->db->bind(':type', $booking['type']);
            $this->db->bind(':totalAmount', $booking['totalAmount']);
            $this->db->bind(':amountPaid', $booking['amountPaid']);
            $this->db->bind(':referenceCode', $bookingRef);
            
            error_log('Parameters bound: coachId=' . $booking['coachId'] . 
                      ', playerId=' . $booking['playerId'] . 
                      ', date=' . $booking['date'] . 
                      ', startTime=' . $booking['startTime'] . 
                      ', referenceCode=' . $bookingRef);
        
            $result = $this->db->execute();
            if (!$result) {
                error_log('Failed to execute private session insert');
                throw new Exception("Failed to insert private session");
            } else {
                error_log('Private session insert executed successfully');
            }
        
            // Get the ID using the unique reference code we just created
            $this->db->query('SELECT privateSessionId FROM privateSession WHERE referenceCode = :referenceCode');
            $this->db->bind(':referenceCode', $bookingRef);
            
            $this->db->execute();
            $result = $this->db->single();
            
            if (!$result || !isset($result->privateSessionId)) {
                error_log('Failed to retrieve newly created session ID');
                throw new Exception("Failed to retrieve newly created session ID");
            }
            
            $privateSessionId = $result->privateSessionId;
            error_log('Retrieved privateSessionId: ' . $privateSessionId . ' using referenceCode: ' . $bookingRef);
        
            // If a transaction ID is provided, also create a payment record
            if ($transactionId && $privateSessionId) {
                error_log('Adding payment record for session ID: ' . $privateSessionId);
                
                $paymentQuery = 'INSERT INTO sessionPayment (privateSessionId, playerId, amount, paymentDate, paymentStatus, transactionId) 
                            VALUES (:privateSessionId, :playerId, :amount, :paymentDate, :paymentStatus, :transactionId)';
                            
                error_log('Preparing payment query: ' . $paymentQuery);
                $this->db->query($paymentQuery);
                
                $this->db->bind(':privateSessionId', $privateSessionId);
                $this->db->bind(':playerId', $booking['playerId']);
                $this->db->bind(':amount', $booking['totalAmount']);
                $this->db->bind(':paymentDate', date('Y-m-d H:i:s'));
                $this->db->bind(':paymentStatus', 'Completed');
                $this->db->bind(':transactionId', $transactionId);
                
                $paymentResult = $this->db->execute();
                if (!$paymentResult) {
                    error_log('Failed to execute payment record insert');
                    throw new Exception("Failed to insert payment record");
                } else {
                    error_log('Payment record insert executed successfully');
                }
            }
            
            // If we've made it this far, commit the transaction
            error_log('Committing transaction');
            $this->db->commit();
            
            error_log('Session created successfully with ID: ' . $privateSessionId);
            return $privateSessionId;
        } catch (Exception $e) {
            // Something went wrong, rollback the transaction
            error_log('Exception caught in addPrivateSession: ' . $e->getMessage());
            error_log('Rolling back transaction');
            $this->db->rollback();
            error_log('Transaction rolled back');
            return false;
        }
    }
    
}