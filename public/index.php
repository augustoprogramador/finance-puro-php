<?php

require_once 'src/Controllers/TransactionController.php';

$controller = new TransactionController();
$transactions = $controller->index();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Tracker - Puro</title>
</head>

<body>
    <table border="1">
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
                    <td><?php $transaction['id'] ?></td>
                    <td><?php $transaction['description'] ?></td>
                    <td><?php $transaction['type'] ?></td>
                    <td><?php $transaction['value'] ?></td>
                    <td><?php $transaction['data'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>