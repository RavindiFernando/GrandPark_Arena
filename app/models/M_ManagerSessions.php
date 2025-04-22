<?php
class M_ManagerSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getSessionById($sessionId) {
        $this->db->query('SELECT 
            ps.*, 
            p.firstName, 
            p.lastName, 
            u_player.email AS playerEmail,
            c.name AS coachName,
            u_coach.email AS coachEmail
            FROM privateSession ps
            LEFT JOIN player p ON ps.playerId = p.playerId
            LEFT JOIN users u_player ON ps.playerId = u_player.userId
            LEFT JOIN coach c ON ps.coachId = c.coachId
            LEFT JOIN users u_coach ON c.coachId = u_coach.userId
            WHERE ps.privateSessionId = :sessionId');
        $this->db->bind(':sessionId', $sessionId);
        return $this->db->single();
    }

    
    public function getUpcomingManagerSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid, sp.paymentDate, sp.transactionId
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    LEFT JOIN coach c ON ps.coachId = c.coachId
                                    LEFT JOIN sessionPayment sp ON ps.privateSessionId = sp.privateSessionId
                                    WHERE ps.status NOT IN ("Completed", "Cancelled")
                                    ORDER BY ps.date, ps.startTime;
                                    ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    // Add a method for getting completed sessions
    public function getCompletedManagerSessions()
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid, sp.paymentDate, sp.transactionId
                                FROM privateSession ps
                                JOIN player p ON ps.playerId = p.playerId
                                LEFT JOIN coach c ON ps.coachId = c.coachId
                                LEFT JOIN sessionPayment sp ON ps.privateSessionId = sp.privateSessionId
                                WHERE ps.status = "Completed"
                                ORDER BY ps.date DESC, ps.startTime DESC
                                ');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    public function getCancelledManagerSessions()
    {
        $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, ps.status, 
                            p.firstName, p.lastName, c.name, ps.type, ps.totalAmount, ps.amountPaid,
                            sc.reason, sc.cancelledBy, sc.cancelledAt, sc.refundAmount, sc.refundStatus, sc.refundCollectedAt, sp.paymentDate, sp.transactionId
                     FROM privateSession ps
                     JOIN player p ON ps.playerId = p.playerId
                     LEFT JOIN coach c ON ps.coachId = c.coachId
                     LEFT JOIN sessionCancellation sc ON ps.privateSessionId = sc.privateSessionId
                    LEFT JOIN sessionPayment sp ON ps.privateSessionId = sp.privateSessionId
                     WHERE ps.status = "Cancelled"
                     ORDER BY ps.date DESC, ps.startTime DESC');


        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    public function updateSessionStatus($sessionId, $status)
    {
        $this->db->query('UPDATE privateSession
                                SET status = :status
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':status', $status);
        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }

    public function updateAmountPaid($sessionId)
    {
        $this->db->query('UPDATE privateSession
                                SET amountPaid = totalAmount
                                WHERE privateSessionId = :sessionId;
                                ');

        $this->db->bind(':sessionId', $sessionId);

        if ($this->db->execute()) {
            return true;
        } else {
            die("Database query failed.");
        }
    }

    public function updateRefundStatus($sessionId)
        {
            $this->db->query('UPDATE sessionCancellation
                            SET refundStatus = "Collected", 
                                refundCollectedAt = NOW()
                            WHERE privateSessionId = :sessionId');

            $this->db->bind(':sessionId', $sessionId);

            if ($this->db->execute()) {
                return true;
            } else {
                die("Database query failed.");
            }
        }

        public function getAmountPaid($sessionId) {
            $this->db->query('SELECT amountPaid FROM privateSession WHERE privateSessionId = :sessionId');
            $this->db->bind(':sessionId', $sessionId);
            $row = $this->db->single();
            return $row ? $row->amountPaid : 0; // Return refund amount or 0 if not found
        }

        public function cancelSessionWithReason($sessionId, $reason, $user_id, $refundRate) {
            try {
                $this->db->beginTransaction(); // Start transaction
        
                // 1. Update session status
                $updateQuery = "UPDATE privateSession SET status = 'Cancelled' WHERE privateSessionId = :sessionId";
                $this->db->query($updateQuery);
                $this->db->bind(':sessionId', $sessionId);
        
                if (!$this->db->execute()) {
                    $this->db->rollBack(); // Rollback if update fails
                    return ['success' => false, 'error' => 'Failed to update session status'];
                }
        
                // 2. Insert cancellation record
                /* $cancelledAt = date("Y-m-d H:i:s"); */
                $refundAmount = $this->getAmountPaid($sessionId)*$refundRate;
        
                if ($refundRate == 0) {
                    $refundStatus = 'No Refund'; // No refund, so refundStatus is NULL
                } else {
                    $refundStatus = 'To be Collected'; // Default refund status when there's a refund
                }

                $insertQuery = "INSERT INTO sessionCancellation 
                                 (privateSessionId, cancelledAt, cancelledBy, reason, refundAmount, refundStatus, refundCollectedAt) 
                                 VALUES (:privateSessionId, NOW(), :cancelledBy, :reason, :refundAmount, :refundStatus, NULL)";
        
                $this->db->query($insertQuery);
                $this->db->bind(':privateSessionId', $sessionId);
                $this->db->bind(':cancelledBy', $user_id);
                $this->db->bind(':reason', $reason);
                $this->db->bind(':refundAmount', $refundAmount);
                $this->db->bind(':refundStatus', $refundStatus);
        
                if (!$this->db->execute()) {
                    $this->db->rollBack(); // Rollback if insert fails
                    return ['success' => false, 'error' => 'Failed to insert cancellation record'];
                }
        
                $this->db->commit(); // Commit transaction if both succeed
                return ['success' => true];
            } catch (Exception $e) {
                $this->db->rollBack(); // Rollback on error
                return ['success' => false, 'error' => $e->getMessage()];
            }
        }
        
    
}
