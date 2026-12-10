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
exigir_acesso_api('departamentos', $method);

switch ($method) {
    case 'GET':
        try {
            // Traz o departamento junto com o nome da OM relacionada
            $sql = "SELECT d.id_depart, d.nome, d.id_om, o.nome AS nome_om 
                    FROM Departamento d
                    LEFT JOIN OM o ON d.id_om = o.id_om
                    ORDER BY d.id_depart DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API departamentos GET', 'Não foi possível carregar os departamentos.');
        }
        break;

    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['id_depart']) || empty($dados['nome']) || empty($dados['id_om'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome e vínculo com a OM são obrigatórios para edição."]);
            break;
        }

        try {
            $stmt = $pdo_ti->prepare("UPDATE Departamento SET nome = :nome, id_om = :id_om WHERE id_depart = :id");
            $stmt->execute([
                ':nome' => $dados['nome'],
                ':id_om' => $dados['id_om'],
                ':id' => $dados['id_depart']
            ]);
            echo json_encode(["mensagem" => "Departamento atualizado com sucesso."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar departamento."]);
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_depart']) || empty($dados['nome']) || empty($dados['id_om'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome e vínculo com a OM são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Departamento (id_depart, nome, id_om) VALUES (:id, :nome, :id_om)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'    => $dados['id_depart'],
                ':nome'  => $dados['nome'],
                ':id_om' => $dados['id_om']
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Departamento cadastrado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API departamentos POST', 'Não foi possível salvar o departamento.');
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
