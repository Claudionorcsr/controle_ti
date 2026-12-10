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
exigir_acesso_api('regionais', $method);

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo_ti->query("SELECT id_regional, nome, descricao FROM Regional ORDER BY id_regional DESC");
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API regionais GET', 'Não foi possível carregar as regionais.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_regional']) || empty($dados['nome'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome da Regional são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Regional (id_regional, nome, descricao) VALUES (:id, :nome, :descricao)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'        => $dados['id_regional'],
                ':nome'      => $dados['nome'],
                ':descricao' => !empty($dados['descricao']) ? $dados['descricao'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Regional cadastrada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API regionais POST', 'Não foi possível salvar a regional.');
        }
        break;

    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['id_regional']) || empty($dados['nome'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome da Regional são obrigatórios para edição."]);
            break;
        }

        try {
            $sql = "UPDATE Regional SET nome = :nome, descricao = :descricao WHERE id_regional = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome'],
                ':descricao' => !empty($dados['descricao']) ? $dados['descricao'] : null,
                ':id' => $dados['id_regional']
            ]);
            echo json_encode(["mensagem" => "Regional atualizada com sucesso."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar regional."]);
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
