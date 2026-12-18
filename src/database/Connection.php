<?php
namespace Christianerita\EsJournalingAi\database;

use PDO;

class Connection{ 
    private array $db;

    private ?PDO $pdo = null;

    public function __construct(array $db) {
        $this->db = $db;
    }

    public function getConnection(): PDO {
        if(!$this->pdo){
            $dsn = 'mysql:host=' . $this->db['database']['host'] . ';port=' . $this->db['database']['port'] . ';dbname=' . $this->db['database']['name'] . ';charset=utf8mb4';

            $pdo = new PDO($dsn, $this->db['database']['user'], $this->db['database']['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);

            $this->pdo = $pdo;
        }

        return $this->pdo;
    }
}