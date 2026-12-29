<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';
require_once '../config/id_helper.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('proximo_id', $method);

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($method !== 'GET') {
    http_response_code(405);
    header('Allow: GET, OPTIONS');
    echo json_encode(['erro' => 'Método não permitido.']);
    exit;
}

$recurso = $_GET['recurso'] ?? '';
$mapa = mapa_recursos_id();
if (!is_string($recurso) || !isset($mapa[$recurso])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Recurso inválido para geração de ID.']);
    exit;
}

$perfil = perfil_atual();
$recursosTecnico = ['descartes', 'manutencoes'];
if ($perfil !== 'administrador' && !($perfil === 'tecnico' && in_array($recurso, $recursosTecnico, true))) {
    http_response_code(403);
    echo json_encode(['erro' => 'Seu perfil não pode gerar códigos para este recurso.']);
    exit;
}

try {
    $id = obter_proximo_id($pdo_ti, $recurso);
    echo json_encode([[$mapa[$recurso][1] => $id]]);
} catch (Throwable $erro) {
    error_log('Falha ao consultar próximo ID (' . $recurso . '): ' . $erro->getMessage());
    http_response_code(500);
    echo json_encode(['erro' => 'Não foi possível gerar o próximo código.']);
}
