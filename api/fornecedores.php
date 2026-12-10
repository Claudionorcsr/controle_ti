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
exigir_acesso_api('fornecedores', $method);

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo_ti->query("SELECT id_fornecedor, nome_fornecedor FROM Fornecedor ORDER BY id_fornecedor DESC");
            $fornecedores = $stmt->fetchAll();
            
            http_response_code(200);
            echo json_encode($fornecedores);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API fornecedores GET', 'Não foi possível carregar os fornecedores.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_fornecedor']) || empty($dados['nome_fornecedor'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome do Fornecedor são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Fornecedor (id_fornecedor, nome_fornecedor) VALUES (:id, :nome)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'   => $dados['id_fornecedor'],
                ':nome' => $dados['nome_fornecedor']
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Fornecedor cadastrado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API fornecedores POST', 'Não foi possível salvar o fornecedor.');
        }
        break;
		
	 case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_fornecedor']) || empty($dados['nome_fornecedor'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome são obrigatórios para edição."]);
            break;
        }
        
        try {
            $sql = "UPDATE Fornecedor SET nome_fornecedor = :nome WHERE id_fornecedor = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome_fornecedor'],
                ':id'   => $dados['id_fornecedor']
            ]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "Fornecedor atualizado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API fornecedores PUT', 'Não foi possível atualizar o fornecedor.');
        }
        break;


    case 'DELETE':
        // Pega o ID enviado pela URL (ex: api/fornecedores.php?id=1)
        $id = $_GET['id'] ?? null;
        
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID do fornecedor não fornecido."]);
            break;
        }
        
        try {
            $sql = "DELETE FROM Fornecedor WHERE id_fornecedor = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "Fornecedor removido com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Não é possível excluir. Verifique se existem equipamentos vinculados a este fornecedor."]);
        }
        break;
    case 'OPTIONS':
        http_response_code(200);
        break;

    default:
        http_response_code(405);
        echo json_encode(["mensagem" => "Método não permitido."]);
        break;
}
