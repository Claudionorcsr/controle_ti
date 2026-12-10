<?php
require_once '../config/auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';
require_once '../config/api_errors.php';

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('permissoes', $method);

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo_ti->query("SELECT id_permissao, permissao, descricao FROM Permissao ORDER BY id_permissao ASC");
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API permissões GET', 'Não foi possível carregar os perfis.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_permissao']) || empty($dados['permissao'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome do Nível de Permissão são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Permissao (id_permissao, permissao, descricao) VALUES (:id, :permissao, :descricao)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'        => $dados['id_permissao'],
                ':permissao'  => $dados['permissao'],
                ':descricao' => !empty($dados['descricao']) ? $dados['descricao'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Perfil de permissão cadastrado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API permissões POST', 'Não foi possível salvar o perfil.');
        }
        break;

    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['id_permissao']) || empty($dados['permissao'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome do Nível de Permissão são obrigatórios para edição."]);
            break;
        }

        try {
            $sql = "UPDATE Permissao SET permissao = :permissao, descricao = :descricao WHERE id_permissao = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':permissao' => $dados['permissao'],
                ':descricao' => !empty($dados['descricao']) ? $dados['descricao'] : null,
                ':id' => $dados['id_permissao']
            ]);
            echo json_encode(["mensagem" => "Perfil de permissão atualizado com sucesso."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar perfil de permissão."]);
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
