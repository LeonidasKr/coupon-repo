<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'api_db';
    private $username = 'root';
    private $password = '';
    
    public  $conn;

    public function getConnection(){
        $this->conn = null;
        try{
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $opts = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            $this->conn = new PDO($dsn, $this->username, $this->password, $opts);
        } catch(PDOException $e){
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'DB connection error', 'message' => $e->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
?>
