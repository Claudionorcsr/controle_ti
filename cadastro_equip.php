<?php
require_once 'config/auth.php';
exigir_perfil(['administrador']);

require 'conexao.php';

// Simulação de dados vindos de um formulário POST
$bmp = 12345678;
$sn = 'SN987654321';
$id_cat = 1;
$id_fornecedor = 2;
$dt_recebimento = '2026-11-19';
$nr_gmm = 456;
$garantia = '2027-11-19';
$valor = 1500.00;

$sql = "INSERT INTO Equipamento (id_equip, bmp, sn, id_cat, id_fornecedor, dt_recebimento, nr_gmm, garantia, valor) 
        VALUES (:id_equip, :bmp, :sn, :id_cat, :id_fornecedor, :dt_recebimento, :nr_gmm, :garantia, :valor)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_equip' => 1, // Se não estiver usando AUTO_INCREMENT, precisa passar o ID manualmente
    ':bmp' => $bmp,
    ':sn' => $sn,
    ':id_cat' => $id_cat,
    ':id_fornecedor' => $id_fornecedor,
    ':dt_recebimento' => $dt_recebimento,
    ':nr_gmm' => $nr_gmm,
    ':garantia' => $garantia,
    ':valor' => $valor
]);

echo "Equipamento cadastrado com sucesso!";
