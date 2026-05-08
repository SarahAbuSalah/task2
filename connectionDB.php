<?php

class ConnectionDB {
    public $host = "localhost";
    public $username = "root";
    public $password = "";

    public $conn;

    public function __construct($db_name)
    {
        $this->conn = mysqli_connect($this->host , $this->username , $this->password , $db_name);

        // if($this->conn){
        //     echo $db_name . "Database Connection Successful";
        // }else{
        //     echo "Connection Faild";
        // }
        
    }
    
    public function getConnection(){
        return $this->conn;
    }
}

$conn1 = new ConnectionDB("department");
$conn1->getConnection(); echo "<br>" ;

?>