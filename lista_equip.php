<?php
require_once 'config/auth.php';

require 'conexao.php';

$sql = "SELECT e.id_equip, e.bmp, e.sn, e.descricao, c.nome_cat, f.nome_fornecedor, e.valor 
        FROM Equipamento e
        JOIN Categoria c ON e.id_cat = c.id_categoria
        JOIN Fornecedor f ON e.id_fornecedor = f.id_fornecedor";

$stmt = $pdo->query($sql);
$equipamentos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Lista de Equipamentos</title>
</head>
<body>
    <h2>Equipamentos Cadastrados</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>BMP</th>
            <th>S/N</th>
            <th>Descrição</th>
            <th>Categoria</th>
            <th>Fornecedor</th>
            <th>Valor</th>
        </tr>
        <?php foreach ($equipamentos as $eq): ?>
        <tr>
            <td><?= $eq['id_equip'] ?></td>
            <td><?= $eq['bmp'] ?></td>
            <td><?= $eq['sn'] ?></td>
            <td><?= htmlspecialchars($eq['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $eq['nome_cat'] ?></td>
            <td><?= $eq['nome_fornecedor'] ?></td>
            <td>R$ <?= number_format($eq['valor'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
