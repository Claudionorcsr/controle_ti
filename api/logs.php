<?php
require_once '../config/auth.php';

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

require_once '../config/conexao.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    exigir_acesso_api('logs', $method);
    if (perfil_atual() !== 'administrador') {
        http_response_code(403);
        echo json_encode(["erro" => "Somente administradores podem consultar os logs."]);
        exit;
    }

    try {
        $stmt = $pdo_ti->query(
            "SELECT id_log, usuario_id, nome_guerra, acao, recurso, registro_id,
                    resultado, codigo_http, ip, criado_em
             FROM LogSistema
             WHERE acao IN ('login', 'logout', 'insercao', 'atualizacao', 'exclusao', 'cadastro', 'edicao')
             ORDER BY id_log DESC
             LIMIT 500"
        );
        echo json_encode($stmt->fetchAll());
    } catch (PDOException $erro) {
        http_response_code(500);
        echo json_encode(["erro" => "Não foi possível carregar os logs."]);
        error_log('Auditoria: falha ao consultar logs: ' . $erro->getMessage());
    }
    exit;
}

if ($method === 'POST') {
    exigir_acesso_api('log_acesso', $method);
    $dados = json_decode(file_get_contents("php://input"), true);
    $evento = is_array($dados) ? ($dados['evento'] ?? '') : '';
    if ($evento !== 'logout') {
        http_response_code(400);
        echo json_encode(["erro" => "Evento de auditoria inválido."]);
        exit;
    }

    try {
        $usuarioId = $_SESSION['usuario_id'] ?? null;
        $nomeGuerra = $_SESSION['usuario_nome'] ?? null;
        if ($nomeGuerra === null && $usuarioId !== null) {
            $stmt = $pdo_ti->prepare(
                "SELECT nome_guerra FROM Usuario WHERE id_usuario = :id_usuario LIMIT 1"
            );
            $stmt->execute([':id_usuario' => $usuarioId]);
            $nomeGuerra = $stmt->fetchColumn();
            if ($nomeGuerra !== false) {
                $_SESSION['usuario_nome'] = $nomeGuerra;
            } else {
                $nomeGuerra = null;
            }
        }

        registrar_log_sistema(
            $pdo_ti,
            $usuarioId,
            $nomeGuerra,
            $evento,
            'autenticacao',
            'sucesso',
            201
        );
        http_response_code(201);
        echo json_encode(["mensagem" => "Atividade registrada."]);
    } catch (PDOException $erro) {
        http_response_code(500);
        echo json_encode(["erro" => "Não foi possível registrar a atividade."]);
        error_log('Auditoria: falha ao registrar acesso: ' . $erro->getMessage());
    }
    exit;
}

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

http_response_code(405);
echo json_encode(["erro" => "Método não permitido."]);
