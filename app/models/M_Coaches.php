<?php
class M_Coaches
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getCoaches()
    {
        $this->db->query('SELECT * FROM coach');
        if ($this->db->execute()) {
            return $this->db->resultSet();
        } else {
            die("Database query failed: " );
        }
    }

    public function addCoach($data) {
        try {
            $this->db->beginTransaction();

            // Insert coach details into the Coach table
            $this->db->query('INSERT INTO Coach (name, specialties, credentials, chargePerHour, description, contactNumber, profileImage) 
                              VALUES (:name, :specialties, :credentials, :chargePerHour, :description, :contactNumber, :profileImage)');
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':specialties', $data['specialties']);
            $this->db->bind(':credentials', $data['credentials']);
            $this->db->bind(':chargePerHour', $data['chargePerHour']);
            $this->db->bind(':description', $data['description']);
            $this->db->bind(':contactNumber', $data['contactNumber']);
            $this->db->bind(':profileImage', $data['profileImage']);

            if ($this->db->execute()) {
                $this->db->query('SELECT coachId FROM Coach ORDER BY coachId DESC LIMIT 1');
                $lastInsertedRow = $this->db->single();
                $lastInsertedCoachId = $lastInsertedRow->coachId;

                // Insert into Users table
                $this->db->query('INSERT INTO Users (userId, email, password, userType) 
                                  VALUES (:userId, :email, :password, :userType)');
                $this->db->bind(':userId', $lastInsertedCoachId);
                $this->db->bind(':email', $data['email']);
                $this->db->bind(':password', $data['password']);
                $this->db->bind(':userType', 'Coach');
                $this->db->execute();

                $this->db->commit();
                return $lastInsertedCoachId;
            } else {
                $this->db->rollback();
                return false;
            }
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);
        return $this->db->rowCount() > 0;
    }
}