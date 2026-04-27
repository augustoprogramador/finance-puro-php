<?php

require_once 'config/database.php';

echo "Hello, World!<br/>";
echo "<br/>";
echo "These are your transactions!<br/>";

$conn = new Conexao();
$db = $conn->conectar();

$query = $db->query("SELECT * FROM transactions");
$transactions = $query->fetchAll(PDO::FETCH_ASSOC);

echo '<pre>';
print_r($transactions);
