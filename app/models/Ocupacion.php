<?php

require_once __DIR__ . '/../config/Database.php';

class Ocupacion
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM ocupaciones ORDER BY nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}