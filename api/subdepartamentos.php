<?php
require_once '../config/auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';
require_once '../config/api_errors.php';

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('subdepartamentos', $method);

switch ($method) {
    case 'GET':
        try {
            // Traz o subdepartamento com o nome do departamento pai associado
            $sql = "SELECT s.id_subdepart, s.nome, s.descricao_subdepart, s.id_depart, d.nome AS nome_departamento 
                    FROM SubDepartamento s
                    JOIN Departamento d ON s.id_depart = d.id_depart
                    ORDER BY s.id_subdepart DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API subdepartamentos GET', 'Não foi possível carregar os subdepartamentos.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_subdepart']) || empty($dados['nome']) || empty($dados['id_depart'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome e Departamento Pai são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO SubDepartamento (id_subdepart, nome, descricao_subdepart, id_depart) 
                    VALUES (:id, :nome, :descricao, :id_depart)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'        => $dados['id_subdepart'],
                ':nome'      => $dados['nome'],
                ':descricao' => !empty($dados['descricao_subdepart']) ? $dados['descricao_subdepart'] : null,
                ':id_depart' => $dados['id_depart']
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "SubDepartamento cadastrado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API subdepartamentos POST', 'Não foi possível salvar o subdepartamento.');
        }
        break;
		
 case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_subdepart']) || empty($dados['nome']) || empty($dados['id_depart'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, Nome e Departamento são obrigatórios para edição."]);
            break;
        }
        
        try {
            $sql = "UPDATE SubDepartamento
                    SET nome = :nome, descricao_subdepart = :descricao, id_depart = :id_depart
                    WHERE id_subdepart = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome'],
                ':id'   => $dados['id_subdepart'],
                ':descricao' => !empty($dados['descricao_subdepart']) ? $dados['descricao_subdepart'] : null,
                ':id_depart' => $dados['id_depart']
            ]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "SubDepartamento atualizado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API subdepartamentos PUT', 'Não foi possível atualizar o subdepartamento.');
        }
        break;


	case 'DELETE':
        // Pega o ID enviado pela URL (ex: api/subdepartamentos.php?id=1)
        $id = $_GET['id'] ?? null;
        
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID do SubDepartamento não fornecido."]);
            break;
        }
        
        try {
            $sql = "DELETE FROM SubDepartamento WHERE id_subdepart = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "SubDepartamento removido com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Não é possível excluir. Verifique se existem equipamentos vinculados a este SubDepartamento."]);
        }
        break;		

    case 'OPTIONS':
        http_response_code(200);
        break;
}
