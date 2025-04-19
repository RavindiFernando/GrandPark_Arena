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
        // Generate a unique reference code
        $bookingRef = 'NET-' . uniqid() . '-' . rand(1000, 9999);
        
        try {
            // Start a transaction
            $this->db->beginTransaction();
            
            // 1. Insert the private session (net booking)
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
            
            // 2. Get the generated session ID
            $this->db->query('SELECT privateSessionId FROM privateSession WHERE referenceCode = :referenceCode');
            $this->db->bind(':referenceCode', $bookingRef);
            $this->db->execute();
            $result = $this->db->single();
            
            if (!$result || !isset($result->privateSessionId)) {
                throw new Exception("Failed to retrieve session ID");
            }
            
            $privateSessionId = $result->privateSessionId;
            
            // 3. If a transaction ID is provided, create a payment record
            if ($transactionId && $privateSessionId) {
                // Get highest payment ID
                $this->db->query('SELECT MAX(CAST(SUBSTRING(paymentId, 4) AS UNSIGNED)) as maxId FROM sessionPayment');
                $this->db->execute();
                $maxResult = $this->db->single();
                
                // Generate next payment ID
                $nextId = 1;
                if ($maxResult && isset($maxResult->maxId) && $maxResult->maxId > 0) {
                    $nextId = $maxResult->maxId + 1;
                }
                
                // Format with leading zeros
                $paymentId = 'PAY' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
                
                // Insert payment with explicit ID
                $paymentQuery = 'INSERT INTO sessionPayment (
                    paymentId, privateSessionId, playerId, amount, paymentDate, paymentStatus, transactionId
                ) VALUES (
                    :paymentId, :privateSessionId, :playerId, :amount, :paymentDate, :paymentStatus, :transactionId
                )';
                
                $this->db->query($paymentQuery);
                
                $this->db->bind(':paymentId', $paymentId);
                $this->db->bind(':privateSessionId', $privateSessionId);
                $this->db->bind(':playerId', $booking['playerId']);
                $this->db->bind(':amount', $booking['totalAmount']);
                $this->db->bind(':paymentDate', date('Y-m-d H:i:s'));
                $this->db->bind(':paymentStatus', 'Completed');
                $this->db->bind(':transactionId', $transactionId);
                
                $paymentResult = $this->db->execute();
                if (!$paymentResult) {
                    throw new Exception("Failed to insert payment record");
                }
            }
            
            // Commit the transaction
            $this->db->commit();
            
            return $privateSessionId;
        } catch (Exception $e) {
            // Something went wrong, rollback
            if ($this->db->inTransaction()) {
                $this->db->rollback();
            }
            return false;
        }
    }
}