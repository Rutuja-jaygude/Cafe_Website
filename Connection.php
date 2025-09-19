<?php
class Connection {
    private $host = "localhost";
    private $username = "root";
    private $password = "root";
    private $database = "coffee_shop"; 
    public $conn;

    public function __construct() {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
         echo "Connected successfully"; 
    }

    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
