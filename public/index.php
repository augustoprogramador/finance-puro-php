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
echo '</pre>';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Tracker - Puro</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $transaction) : ?>
                <tr>
                    <td><?php $transaction->id ?></td>
                    <td><?php $transaction->description ?></td>
                    <td><?php $transaction->type ?></td>
                    <td><?php $transaction->value ?></td>
                    <td><?php $transaction->data ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>