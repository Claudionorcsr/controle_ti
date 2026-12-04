<?php
require_once '../config/auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('usuarios', $method);

switch ($method) {
    case 'GET':
        try {
            if (isset($_GET['atual'])) {
                $stmt = $pdo_ti->prepare(
                    "SELECT nome_guerra FROM Usuario WHERE id_usuario = :id_usuario LIMIT 1"
                );
                $stmt->execute([':id_usuario' => $_SESSION['usuario_id']]);
                $nomeGuerra = $stmt->fetchColumn();

                if ($nomeGuerra === false) {
                    http_response_code(404);
                    echo json_encode(["erro" => "Usuário logado não encontrado."]);
                    break;
                }

                $_SESSION['usuario_nome'] = $nomeGuerra;
                echo json_encode(["nome_guerra" => $nomeGuerra]);
                break;
            }

            // JOIN ajustado para trazer o SubDepartamento e o Departamento correspondente
            $sql = "SELECT u.id_usuario, u.nome_guerra, u.id_subdepart, u.id_permissao,
                           sd.nome AS nome_subdepart, p.permissao
                    FROM Usuario u
                    LEFT JOIN SubDepartamento sd ON u.id_subdepart = sd.id_subdepart
                    LEFT JOIN Permissao p ON u.id_permissao = p.id_permissao
                    ORDER BY u.id_usuario DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => $e->getMessage()]);
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_usuario']) || empty($dados['nome_guerra'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome de Guerra são obrigatórios."]);
            break;
        }
        
        try {
            // SQL corrigido para usar id_subdepart
            $sql = "INSERT INTO Usuario (id_usuario, nome_guerra, id_subdepart, id_permissao) 
                    VALUES (:id, :nome, :id_subdepart, :id_perm)";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'           => $dados['id_usuario'],
                ':nome'         => $dados['nome_guerra'],
                ':id_subdepart' => !empty($dados['id_subdepart']) ? $dados['id_subdepart'] : null,
                ':id_perm'      => !empty($dados['id_permissao']) ? $dados['id_permissao'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Usuário cadastrado com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao salvar usuário: " . $e->getMessage()]);
        }
        break;
		
			 case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_usuario']) || empty($dados['nome_guerra'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID e Nome são obrigatórios para edição."]);
            break;
        }
        
        try {
            $sql = "UPDATE Usuario
                    SET nome_guerra = :nome, id_subdepart = :id_subdepart, id_permissao = :id_permissao
                    WHERE id_usuario = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome_guerra'],
                ':id_subdepart' => !empty($dados['id_subdepart']) ? $dados['id_subdepart'] : null,
                ':id_permissao' => !empty($dados['id_permissao']) ? $dados['id_permissao'] : null,
                ':id'   => $dados['id_usuario']
            ]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "Usuário atualizado com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar: " . $e->getMessage()]);
        }
        break;


	case 'DELETE':
        // Pega o ID enviado pela URL (ex: api/usuarios.php?id=1)
        $id = $_GET['id'] ?? null;
        
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID do Usuário não fornecido."]);
            break;
        }
        
        try {
            $sql = "DELETE FROM Usuario WHERE id_usuario = :id";
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            http_response_code(200);
            echo json_encode(["mensagem" => "Usuário removido com sucesso!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Não é possível excluir. Verifique se existem equipamentos vinculados a este Usuário."]);
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
