<?php

require_once 'config/database.php';

class Transaction
{
    private $db;
    private $id;
    private $description;
    private $type;
    private $value;
    private $date;

    public function __construct()
    {
        $this->db = (new Conexao())->conectar();
    }

    public function index()
    {
        $query = $this->db->query("SELECT * FROM transactions");
        $transactions = $query->fetchAll(PDO::FETCH_ASSOC);

        return $transactions;
    }
}
