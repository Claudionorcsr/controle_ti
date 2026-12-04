<?php
require_once '../config/auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('categorias', $method);

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo_ti->query("SELECT id_categoria, nome_cat, descricao_cat FROM Categoria ORDER BY id_categoria DESC");
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => $e->getMessage()]);
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_categoria']) || empty($dados['nome_cat'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome da Categoria são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Categoria (id_categoria, nome_cat, descricao_cat) VALUES (:id, :nome, :descricao)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'        => $dados['id_categoria'],
                ':nome'      => $dados['nome_cat'],
                ':descricao' => !empty($dados['descricao_cat']) ? $dados['descricao_cat'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Categoria cadastrada com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao salvar categoria: " . $e->getMessage()]);
        }
        break;
		
	case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_categoria']) || empty($dados['nome_cat'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome são obrigatórios para edição."]);
            break;
        }
        
        try {
            $sql = "UPDATE Categoria SET nome_cat = :nome, descricao_cat = :descricao WHERE id_categoria = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome_cat'],
                ':descricao' => !empty($dados['descricao_cat']) ? $dados['descricao_cat'] : null,
                ':id'   => $dados['id_categoria']
            ]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "Categoria atualizado com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar: " . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID da Categoria não fornecido."]);
            break;
        }

        try {
            $stmt = $pdo_ti->prepare("DELETE FROM Categoria WHERE id_categoria = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(["mensagem" => "Categoria removida com sucesso."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Não é possível excluir a categoria. Verifique se há equipamentos vinculados a ela."]);
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
