<?php
class M_NetBooking {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }
    
    /* public function getUpcomingPrivateSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime,  ps.status  
                                    FROM privateSession ps
                                    WHERE ps.status NOT IN ( "Completed", "Cancelled")
                                    ORDER BY ps.date, ps.startTime;
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    } */
    public function getVenues() {
        $this->db->query("SELECT * FROM venue WHERE name LIKE :pattern ORDER BY id");
        $this->db->bind(':pattern', 'Net%');
        return $this->db->resultSet();
    }
    public function getBookedSlotsByVenue($venue) {
        // Get active private sessions first
        $this->db->query('
            SELECT 
                privateSessionId,
                date, 
                startTime,
                ADDTIME(startTime, "01:00:00") as endTime,
                venue,
                type as sessionType,
                status
            FROM privateSession 
            WHERE status NOT IN ("Completed", "Cancelled")
            ' . (!empty($venue) ? ' AND venue = :venue' : '') . '
        ');
        
        // Bind venue parameter if venue is provided
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        if (!$this->db->execute()) {
            return [];
        }
        
        $bookedSlots = $this->db->resultSet();
        
        // Now get blocked slots from blocked_slots table
        $this->db->query('
            SELECT 
                NULL as privateSessionId,
                date, 
                startTime,
                ADDTIME(startTime, "01:00:00") as endTime,
                venue,
                "Blocked" as sessionType,
                "Blocked" as status,
                reason
            FROM blockedSlots
            ' . (!empty($venue) ? ' WHERE venue = :venue' : '') . '
        ');
        
        // Bind venue parameter if venue is provided
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        if ($this->db->execute()) {
            $blockedSlots = $this->db->resultSet();
            // Merge booked slots with blocked slots
            return array_merge($bookedSlots, $blockedSlots);
        }
        
        // If query fails, just return the booked slots
        return $bookedSlots;
    }
   
    public function addNetBooking($booking, $transactionId = null) {

        $bookingRef = 'NET-' . uniqid() . '-' . rand(1000, 9999);
        
        try {

            $this->db->beginTransaction();
            
            $query = 'INSERT INTO privateSession (
                playerId, date, startTime, venue, status, type, totalAmount, amountPaid, referenceCode
            ) VALUES (
                :playerId, :date, :startTime, :venue, :status, :type, :totalAmount, :amountPaid, :referenceCode
            )';
        
            $this->db->query($query);
            
            // Bind parameters
            $this->db->bind(':playerId', $booking['playerId']);
            $this->db->bind(':date', $booking['date']);
            $this->db->bind(':startTime', $booking['startTime']);
            $this->db->bind(':venue', $booking['venue']);
            $this->db->bind(':status', $booking['status']);
            $this->db->bind(':type', 'Net Booking'); // Set type explicitly
            $this->db->bind(':totalAmount', $booking['totalAmount']);
            $this->db->bind(':amountPaid', $booking['amountPaid']);
            $this->db->bind(':referenceCode', $bookingRef);
            
            $result = $this->db->execute();
            if (!$result) {
                throw new Exception("Failed to insert net booking session");
            }
            
            $this->db->query('SELECT privateSessionId FROM privateSession WHERE referenceCode = :referenceCode');
            $this->db->bind(':referenceCode', $bookingRef);
            $this->db->execute();
            $result = $this->db->single();
            
            if (!$result || !isset($result->privateSessionId)) {
                throw new Exception("Failed to retrieve session ID");
            }
            
            $privateSessionId = $result->privateSessionId;
            
            if ($transactionId && $privateSessionId) {

                $this->db->query('SELECT MAX(CAST(SUBSTRING(paymentId, 4) AS UNSIGNED)) as maxId FROM sessionPayment');
                $this->db->execute();
                $maxResult = $this->db->single();
                
                $nextId = 1;
                if ($maxResult && isset($maxResult->maxId) && $maxResult->maxId > 0) {
                    $nextId = $maxResult->maxId + 1;
                }
                
                $paymentId = 'PAY' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
                
                $paymentQuery = 'INSERT INTO sessionPayment (
                    paymentId, privateSessionId, playerId, amount, paymentDate, paymentStatus, transactionId
                ) VALUES (
                    :paymentId, :privateSessionId, :playerId, :amount, now(), :paymentStatus, :transactionId
                )';
                
                $this->db->query($paymentQuery);
                
                $this->db->bind(':paymentId', $paymentId);
                $this->db->bind(':privateSessionId', $privateSessionId);
                $this->db->bind(':playerId', $booking['playerId']);
                $this->db->bind(':amount', $booking['totalAmount']);
                $this->db->bind(':paymentStatus', 'Completed');
                $this->db->bind(':transactionId', $transactionId);
                
                $paymentResult = $this->db->execute();
                if (!$paymentResult) {
                    throw new Exception("Failed to insert payment record");
                }
            }
            
            $this->db->commit();
            
            return $privateSessionId;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollback();
            }
            return false;
        }
    }
}