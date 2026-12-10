<?php
class Database {
    private $socket = '/Applications/MAMP/tmp/mysql/mysql.sock';
    private $dbname = 'location';
    private $user = 'root';
    private $pass = 'root';
    private $pdo;

    public function connect() {
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:unix_socket={$this->socket};dbname={$this->dbname};charset=utf8mb4";
                $this->pdo = new PDO($dsn, $this->user, $this->pass);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }

        return $this->pdo;
    }
}
