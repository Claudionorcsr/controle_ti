<?php

// Configurações do Banco Efetivo
$host_efetivo = 'localhost';
$db_efetivo   = 'efetivo';
$user_efetivo = 'root';
$pass_efetivo = '';

// Configurações do Banco Equipamento TI
$host_ti = 'localhost';
$db_ti   = 'controle_ti';
$user_ti = 'root';
$pass_ti = '';


$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Conexão 1: Banco Efetivo
    $pdo_efetivo = new PDO(
        "mysql:host=$host_efetivo;dbname=$db_efetivo;charset=utf8mb4",
        $user_efetivo,
        $pass_efetivo,
        $options
    );

    // Conexão 2: Banco Equipamento TI
    $pdo_ti = new PDO(
        "mysql:host=$host_ti;dbname=$db_ti;charset=utf8mb4",
        $user_ti,
        $pass_ti,
        $options
    );

} catch (PDOException $e) {
    error_log('Falha ao conectar aos bancos de dados: ' . $e->getMessage());
    http_response_code(500);

    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    if (basename(dirname($scriptName)) === 'api') {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['erro' => 'Não foi possível conectar ao banco de dados.']);
    } else {
        echo 'Não foi possível conectar ao banco de dados.';
    }
    exit;
}
?>

