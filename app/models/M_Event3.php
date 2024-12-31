<?php
class M_Event3
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getConfirmedBookings()
    {
        $this->db->query('SELECT * FROM `event` WHERE status = "confirmed"');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " );
        }
    }

    public function updateRefundStatus($eventId) {
        $query = "UPDATE `event` SET `refund_status` = 'refunded' WHERE `eventId` = :eventId";
        $this->db->query($query);
        $this->db->bind(':eventId', $eventId);
        $this->db->execute();
    }
}
