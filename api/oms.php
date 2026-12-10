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
exigir_acesso_api('oms', $method);

switch ($method) {
    case 'GET':
        try {
            // Busca as OMs trazendo o nome legível da Regional vinculada através do JOIN
            $sql = "SELECT o.id_om, o.nome, o.descricao_om, o.id_regional, r.nome AS nome_regional 
                    FROM OM o
                    LEFT JOIN Regional r ON o.id_regional = r.id_regional
                    ORDER BY o.id_om DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API OMs GET', 'Não foi possível carregar as organizações.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_om']) || empty($dados['nome']) || empty($dados['id_regional'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome da OM e Regional são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO OM (id_om, nome, descricao_om, id_regional) VALUES (:id, :nome, :descricao, :id_regional)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'          => $dados['id_om'],
                ':nome'        => $dados['nome'],
                ':descricao'   => !empty($dados['descricao_om']) ? $dados['descricao_om'] : null,
                ':id_regional' => $dados['id_regional']
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Organização Militar (OM) cadastrada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API OMs POST', 'Não foi possível salvar a organização.');
        }
        break;

    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['id_om']) || empty($dados['nome']) || empty($dados['id_regional'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome da OM e Regional são obrigatórios para edição."]);
            break;
        }

        try {
            $sql = "UPDATE OM
                    SET nome = :nome, descricao_om = :descricao, id_regional = :id_regional
                    WHERE id_om = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome'],
                ':descricao' => !empty($dados['descricao_om']) ? $dados['descricao_om'] : null,
                ':id_regional' => $dados['id_regional'],
                ':id' => $dados['id_om']
            ]);
            echo json_encode(["mensagem" => "Organização Militar atualizada com sucesso."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar a OM."]);
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
