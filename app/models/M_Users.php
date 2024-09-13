<?php 
  class M_Users {
    private $db;
    public function __construct(){
        $this->db = new Database();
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
        $this->db->query('SELECT * FROM Users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if(password_verify($password, $row->password)) {
            return $row;
        }
        else {
            return false;
        }
    } 
}
?>