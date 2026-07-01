
<?php

require_once __DIR__ . '/../config/Database.php';

class TipoPlanilla
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM tipos_planilla ORDER BY nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}