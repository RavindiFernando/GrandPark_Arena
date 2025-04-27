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

    public function getVenues() {
        $this->db->query("SELECT * FROM Venue WHERE name LIKE :pattern ORDER BY id");
        $this->db->bind(':pattern', 'Net%');
        return $this->db->resultSet();
    }
    
    public function getBookedSlotsByVenue($venue) {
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
        
        if (!empty($venue)) {
            $query .= ' AND venue = :venue';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        $bookedSlots = [];
        if ($this->db->execute()) {
            $bookedSlots = $this->db->resultSet();
        }
        
        $blockedSlotsQuery = 'SELECT 
                                date, 
                                startTime,
                                venue
                              FROM blockedSlots 
                              WHERE venue != "Outdoor"';
                              
        // Add venue filter if venue is provided
        if (!empty($venue)) {
            $blockedSlotsQuery .= ' AND venue = :venue';
        }
        
        $this->db->query($blockedSlotsQuery);
        
        // Bind venue parameter if venue is provided
        if (!empty($venue)) {
            $this->db->bind(':venue', $venue);
        }
        
        $blockedSlots = [];
        if ($this->db->execute()) {
            $blockedSlots = $this->db->resultSet();
            
            // Convert blocked slots to the same format as booked slots
            foreach ($blockedSlots as $slot) {
                $bookedSlot = (object)[
                    'privateSessionId' => null,
                    'date' => $slot->date,
                    'startTime' => $slot->startTime,
                    'endTime' => date('H:i:s', strtotime($slot->startTime) + 3600), // Add 1 hour
                    'venue' => $slot->venue,
                    'sessionType' => 'Blocked',
                    'status' => 'Blocked'
                ];
                
                $bookedSlots[] = $bookedSlot;
            }
        }
        
        return $bookedSlots;
    }


    public function getBlockedSlots($venue = null)
    {
        $query = 'SELECT * FROM blockedSlots WHERE venue != "Outdoor"';
        
        if (!empty($venue)) {
            $query .= ' AND venue = :venue';
        }
        
        $this->db->query($query);
        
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
        
        if (!empty($date)) {
            $query .= ' AND date = :date';
        }
        
        $query .= ' ORDER BY date, startTime';
        
        $this->db->query($query);
        
        $this->db->bind(':coachId', $coachId);
        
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

    public function addPrivateSession($booking, $transactionId = null)
    {
        $bookingRef = 'REF-' . uniqid() . '-' . rand(1000, 9999);
        
        try {
            $this->db->beginTransaction();
            
            $query = 'INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type, totalAmount, amountPaid, referenceCode) 
                     VALUES (:coachId, :playerId, :date, :startTime, :venue, :status, :type, :totalAmount, :amountPaid, :referenceCode)';
            
            $this->db->query($query);
            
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
            
            $result = $this->db->execute();
            if (!$result) {
                throw new Exception("Failed to insert private session");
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
                
                $paymentQuery = 'INSERT INTO sessionPayment (paymentId, privateSessionId, playerId, amount, paymentDate, paymentStatus, transactionId) 
                            VALUES (:paymentId, :privateSessionId, :playerId, :amount, now(), :paymentStatus, :transactionId)';
                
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