<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'mvc_db';
    private $username = 'root';
    private $password = '';

    public function Connect() {
        try {
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
?>