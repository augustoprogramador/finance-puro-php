<?php

require_once '/../config/database.php';

class TransactionRepository
{
    private $db;

    public function __construct()
    {
        $conn = new Conexao();
        $this->db = $conn->conectar();
    }

    public function getAll()
    {
        $query = $this->db->query("SELECT * FROM transactions");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare("INSERT INTO transactions (description, type, value, date) VALUES (:description, :type, :value, :date)");
        // $stmt->bindParam(':description', $description);
        // $stmt->bindParam(':type', $type);
        // $stmt->bindParam(':value', $value);
        // $stmt->bindParam(':date', $date);
        return $stmt->execute([
            ':description' => $data['description'],
            ':type' => $data['type'],
            ':value' => $data['value'],
            ':date' => $data['date'] ?? date('Y-m-d H:i:s')
        ]);
    }
}
