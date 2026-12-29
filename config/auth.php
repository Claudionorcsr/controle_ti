<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auditoria.php';

function normalizar_perfil($permissao)
{
    $permissao = strtolower(trim((string) $permissao));
    $permissao = strtr($permissao, [
        'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
        'Á' => 'a', 'À' => 'a', 'Ã' => 'a', 'Â' => 'a',
        'é' => 'e', 'ê' => 'e', 'É' => 'e', 'Ê' => 'e',
        'í' => 'i', 'Í' => 'i',
        'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
        'Ó' => 'o', 'Ô' => 'o', 'Õ' => 'o',
        'ú' => 'u', 'Ú' => 'u', 'ç' => 'c', 'Ç' => 'c'
    ]);
    $permissao = preg_replace('/[^a-z0-9]/', '', $permissao);

    if (in_array($permissao, ['administrador', 'admin'], true)) {
        return 'administrador';
    }
    if ($permissao === 'tecnico') {
        return 'tecnico';
    }
    if ($permissao === 'usuario') {
        return 'usuario';
    }

    return null;
}

function perfil_atual()
{
    return isset($_SESSION['usuario_perfil']) ? $_SESSION['usuario_perfil'] : null;
}

function exigir_perfil(array $perfis)
{
    if (!in_array(perfil_atual(), $perfis, true)) {
        http_response_code(403);
        exit('Acesso negado: seu perfil não permite esta operação.');
    }
}

function exigir_acesso_api($recurso, $metodo)
{
    if ($metodo === 'OPTIONS') {
        return;
    }

    header('Content-Type: application/json; charset=UTF-8');

    if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
        http_response_code(401);
        echo json_encode(['erro' => 'Acesso não autorizado.']);
        exit;
    }

    $perfil = perfil_atual();
    if (!in_array($perfil, ['administrador', 'tecnico', 'usuario'], true)) {
        http_response_code(403);
        echo json_encode(['erro' => 'Perfil de acesso inválido.']);
        exit;
    }

    $permitido = $perfil === 'administrador'
        || $metodo === 'GET'
        || ($perfil !== null && $recurso === 'log_acesso' && $metodo === 'POST')
        || ($perfil === 'tecnico'
            && $metodo === 'POST'
            && in_array($recurso, ['manutencoes', 'descartes'], true));

    if (!$permitido) {
        http_response_code(403);
        echo json_encode(['erro' => 'Seu perfil não permite esta operação.']);
        exit;
    }

    if (
        $recurso !== 'log_acesso'
        && in_array($metodo, ['POST', 'PUT', 'DELETE'], true)
        && !($recurso === 'usuarios' && $metodo === 'DELETE')
    ) {
        $camposId = [
            'categorias' => 'id_categoria',
            'departamentos' => 'id_depart',
            'descartes' => 'id_descarte',
            'equipamentos' => 'id_equip',
            'fornecedores' => 'id_fornecedor',
            'historicos' => 'id_historico',
            'manutencoes' => 'id_manutencao',
            'oms' => 'id_om',
            'permissoes' => 'id_permissao',
            'regionais' => 'id_regional',
            'subdepartamentos' => 'id_subdepart',
            'usuarios' => 'id_usuario'
        ];
        $registroId = $_GET['id'] ?? null;

        if ($registroId === null && isset($camposId[$recurso])) {
            $dadosRequisicao = json_decode(file_get_contents('php://input'), true);
            if (is_array($dadosRequisicao)) {
                $registroId = $dadosRequisicao[$camposId[$recurso]] ?? null;
            }
        }

        $acoes = [
            'POST' => 'insercao',
            'PUT' => 'atualizacao',
            'DELETE' => 'exclusao'
        ];
        $usuarioId = $_SESSION['usuario_id'] ?? null;
        $nomeGuerra = $_SESSION['usuario_nome'] ?? null;

        register_shutdown_function(function () use ($recurso, $metodo, $registroId, $usuarioId, $nomeGuerra, $acoes) {
            global $pdo_ti;
            if (!isset($pdo_ti) || !$pdo_ti instanceof PDO) {
                error_log('Auditoria: conexão com o banco TI indisponível para registrar uma operação.');
                return;
            }

            $codigoHttp = http_response_code();
            if ($codigoHttp === false) {
                $codigoHttp = 200;
            }
            $resultado = $codigoHttp >= 200 && $codigoHttp < 300 ? 'sucesso' : 'falha';

            try {
                registrar_log_sistema(
                    $pdo_ti,
                    $usuarioId,
                    $nomeGuerra,
                    $acoes[$metodo],
                    $recurso,
                    $resultado,
                    $codigoHttp,
                    $registroId
                );
            } catch (PDOException $erro) {
                error_log('Auditoria: falha ao registrar operação: ' . $erro->getMessage());
            }
        });
    }
}

$scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
$isApiRequest = basename(dirname($scriptName)) === 'api';

if (!$isApiRequest) {
    if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
        $loginPath = basename(dirname($scriptName)) === 'public'
            ? '../api/login.php'
            : 'api/login.php';
        header('Location: ' . $loginPath);
        exit;
    }

    if (!in_array(perfil_atual(), ['administrador', 'tecnico', 'usuario'], true)) {
        http_response_code(403);
        exit('Perfil de acesso inválido. Solicite a revisão do seu cadastro.');
    }
}
