<?php 
  class M_Users {
    private $db;
    public function __construct(){
        $this->db = new Database();
    } 

   //Register the user
    public function register($data) {
        $this->db->query('INSERT INTO Users ( userId,email,password,userType) VALUES(:userId, :email, :password, :userType)') ;
        $this->db->bind(':userId', $data['userId']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':userType', $data['userType']);

        if($this->db->execute()) {
            return true;
        }
        else{
            return false;
        }
    }

    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if($this->db->rowCount() > 0) {
            return true;
        }
        else {
            return false;
        }
    }

    // Login the user
    public function login($email, $password) {
        // Query the user by email
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);
    
        // Fetch the single row for the user
        $row = $this->db->single();
    
        // Check if the plain text password matches the one in the database
        if($row && password_verify($password, $row->password)) {
            // Password matches, return the user object
            return $row;
        } else {
            // Password does not match
            return false;
        }
    }
    
}
