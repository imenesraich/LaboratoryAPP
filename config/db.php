<?php
class Database {
    private $host = "localhost";
    private $db_name = "TDW";
    private $username = "root";
     private $password = "";
   // private $password = "li_sraich123";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->db_name.";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Erreur : " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
