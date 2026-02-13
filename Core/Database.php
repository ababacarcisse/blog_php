<?php
namespace Core;
use PDO;
class Database {

    private $host = "localhost";
    private $dbname = "test";
    private $username = "root";
    private $port = 3306;
    private $password = "";
    public $connection;

    public function __construct() {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";

        $this->connection = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public function query($sql, $params = []) {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        // Si c’est un SELECT → on retourne les résultats
        if (stripos($sql, "SELECT") === 0) {
            return $stmt->fetchAll();
        }

        // Sinon (INSERT, UPDATE, DELETE)
        return true;
    }
}
