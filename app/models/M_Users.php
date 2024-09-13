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
  }
?>
<!-- whenever this page is called , need to instantiate this database class here.Need to connect this model with the pages controller -->


public function construct() {
$this->db = new Database();

// Register the user
public function register($data) { "

// Find the user
public function findUserByEmail($email) {
$this->db->query('SELECT * FROM Users WHERE email = :email');
$this->db->bind(':email', $email);

$row = $this->db->single();

if($this->db->rowCount() > 0) {
return true;

else {
return false;

?>

// Login the user
public function login(semailp
[e] Semail