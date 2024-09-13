<!-- PDO -PHP Data Object  -->
 <?php
     class Database {
        private $host = DB_HOST;
        private $user = DB_USER;
        private $password = DB_PASSWORD;
        private $dbname = DB_NAME;
        private $dbh;
        private $statement; //statements like insert, update
        private $error;
        public function __construct() {
           $dsn = 'mysql:host='.$this->host.';dbname='.$this->dbname;
           $options = array (        //INSTANtiate php data object
            PDO::ATTR_PERSISTENT => true,  
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
           );

           //Instantiate PDO
           try {
               $this->dbh = new PDO($dsn,$this->user,$this->password,$options);
           }
           catch(PDOException $e) {
            $this->error=$e->getMessage();
            echo $this->error;
           }
        }
        //prepared statement
        public function query($sql) {
            $this->statement = $this->dbh->prepare($sql);  
        }
         //universal statement for binding parameters
         public function bind($param, $value, $type = NULL) {
            if(is_null($type))
            {
                switch (true) {
                    case is_int($value):
                        $type = PDO::PARAM_INT;
                        break;
                    case is_bool($value):
                        $type = PDO::PARAM_BOOL;
                        break;
                    case is_null($value):
                        $type = PDO::PARAM_NULL;
                        break;
                    default:
                         $type= PDO::PARAM_STR;
                 }
            }
            $this->statement->bindValue($param,$value,$type);
         }
         //execute the prepared statement. result can be single record or multiple record
         public function execute() {
            if ($this->statement->execute()) {
                return true;
            } else {
                print_r($this->statement->errorInfo()); // Print SQL error information
                return false;
            }
        }
        

         //get multiple record as the result
         public function resultSet() {
            $this->execute();
            return $this->statement->fetchAll(PDO::FETCH_OBJ);
         }
         //get single record as single result 
         public function single() {
            $this->execute();
            return $this->statement->fetch(PDO::FETCH_OBJ);
         }

         //checking record count
         public function rowCount() {
            return $this->statement->rowCount();
         }
    }
 ?>
<!--  binding value, parameters search and study -->