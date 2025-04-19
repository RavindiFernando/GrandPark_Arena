<?php
class M_CoachSessions
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPendingCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, p.firstName, p.lastName
                                FROM privateSession ps
                                JOIN player p ON ps.playerId = p.playerId
                                WHERE ps.status = "Pending"
                                AND ps.coachId = :coachId
                                ORDER BY ps.date, ps.startTime;
                                ');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed.");
        }
    }

        // Add a method for getting upcoming sessions
    public function getUpcomingCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, ps.status, p.firstName, p.lastName,  ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE ps.status NOT IN ("Pending", "Completed", "Cancelled")
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date, ps.startTime;
                                    ');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    // Add a method for getting completed sessions
    public function getCompletedCoachSessions($coachId)
    {
        $this->db->query('SELECT ps.privateSessionId,ps.date, ps.startTime, ps.venue, p.firstName, p.lastName, ps.totalAmount, ps.amountPaid
                                    FROM privateSession ps
                                    JOIN player p ON ps.playerId = p.playerId
                                    WHERE ps.status = "Completed"
                                    AND ps.coachId = :coachId
                                    ORDER BY ps.date DESC, ps.startTime DESC');

        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }

    

    public function getCancelledCoachSessions($coachId)
        {
            $this->db->query('SELECT ps.privateSessionId, ps.date, ps.startTime, ps.venue, ps.status, 
                            p.firstName, p.lastName,  ps.type, ps.totalAmount, ps.amountPaid,
                            sc.reason, sc.cancelledBy, sc.cancelledAt, sc.refundAmount, sc.refundStatus, sc.refundCollectedAt
                     FROM privateSession ps
                     JOIN player p ON ps.playerId = p.playerId
                     LEFT JOIN sessionCancellation sc ON ps.privateSessionId = sc.privateSessionId
                     WHERE ps.status = "Cancelled"
                     AND ps.coachId = :coachId
                     ORDER BY ps.date DESC, ps.startTime DESC');
        $this->db->bind(':coachId', $coachId);

        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: ");
        }
    }
        /* public function deletePendingSession($sessionId)
        {
            $this->db->query('DELETE FROM privateSession WHERE privateSessionId = :sessionId');
            $this->db->bind(':sessionId', $sessionId);

            if ($this->db->execute()) {
                return true;
            } else {
                die("Database query failed.");
            }
        } */
    /* public function updateSessionStatus($sessionId, $status)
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
    } */

    public function getSessionById($sessionId) {
        $this->db->query('SELECT ps.*, p.firstName, p.lastName, p.playerId, u.email , c.name 
                         FROM privateSession ps
                         JOIN player p ON ps.playerId = p.playerId
                         JOIN users u ON p.playerId = u.userId
                         JOIN coach c ON ps.coachId = c.coachId
                         WHERE ps.privateSessionId = :sessionId');
        $this->db->bind(':sessionId', $sessionId);
        return $this->db->single();
    }

    public function getAmountPaid($sessionId) {
        $this->db->query('SELECT amountPaid FROM privateSession WHERE privateSessionId = :sessionId');
        $this->db->bind(':sessionId', $sessionId);
        $row = $this->db->single();
        return $row ? $row->amountPaid : 0; // Return refund amount or 0 if not found
    }

    public function cancelSessionWithReason($sessionId, $reason, $user_id) {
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
            $cancelledAt = date("Y-m-d H:i:s");
            $refundAmount = $this->getAmountPaid($sessionId);
            $refundStatus = 'To be Collected';
            $insertQuery = "INSERT INTO sessionCancellation 
                             (privateSessionId, cancelledAt, cancelledBy, reason, refundAmount, refundStatus, refundCollectedAt) 
                             VALUES (:privateSessionId, :cancelledAt, :cancelledBy, :reason, :refundAmount, :refundStatus, NULL)";
    
            $this->db->query($insertQuery);
            $this->db->bind(':privateSessionId', $sessionId);
            $this->db->bind(':cancelledAt', $cancelledAt);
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