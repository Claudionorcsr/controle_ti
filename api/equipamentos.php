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
exigir_acesso_api('equipamentos', $method);

switch ($method) {
    case 'GET':
        try {
            // Consulta avançada que agrupa dados do Equipamento, Fornecedor e Categoria
            $sql = "SELECT e.*, c.nome_cat, f.nome_fornecedor,
                           sd.nome AS localizacao
                    FROM Equipamento e
                    LEFT JOIN Categoria c ON e.id_cat = c.id_categoria
                    LEFT JOIN Fornecedor f ON e.id_fornecedor = f.id_fornecedor
                    LEFT JOIN SubDepartamento sd ON sd.id_subdepart = (
                        SELECT h.id_subdepart
                        FROM Historico_status h
                        WHERE h.id_equipamento = e.id_equip
                        ORDER BY h.data_alter DESC, h.id_historico DESC
                        LIMIT 1
                    )
                    WHERE e.ativo = 1
                    ORDER BY e.id_equip DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API equipamentos GET', 'Não foi possível carregar os equipamentos.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_equip']) || empty($dados['bmp']) || empty($dados['sn'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, BMP e Número de Série (S/N) são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Equipamento (id_equip, bmp, sn, descricao, id_cat, id_fornecedor, dt_recebimento, nr_gmm, garantia, valor) 
                    VALUES (:id, :bmp, :sn, :descricao, :id_cat, :id_fornecedor, :dt_recebimento, :nr_gmm, :garantia, :valor)";
            
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id'             => $dados['id_equip'],
                ':bmp'            => $dados['bmp'],
                ':sn'             => $dados['sn'],
                ':descricao'      => !empty($dados['descricao']) ? $dados['descricao'] : null,
                ':id_cat'         => !empty($dados['id_cat']) ? $dados['id_cat'] : null,
                ':id_fornecedor'  => !empty($dados['id_fornecedor']) ? $dados['id_fornecedor'] : null,
                ':dt_recebimento' => !empty($dados['dt_recebimento']) ? $dados['dt_recebimento'] : null,
                ':nr_gmm'         => !empty($dados['nr_gmm']) ? $dados['nr_gmm'] : null,
                ':garantia'       => !empty($dados['garantia']) ? $dados['garantia'] : null,
                ':valor'          => !empty($dados['valor']) ? $dados['valor'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Equipamento patrimoniado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API equipamentos POST', 'Não foi possível salvar o equipamento.');
        }
        break;
		
// ----------------------------------------------------
    // ALTERAR REGISTRO DE EQUIPAMENTO (PUT)
    // ----------------------------------------------------
    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['id_equip']) || empty($dados['bmp']) || empty($dados['sn'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID, BMP e S/N são obrigatórios para edição."]);
            break;
        }
        try {
            $sql = "UPDATE Equipamento SET 
                        bmp = :bmp, sn = :sn, descricao = :descricao, id_cat = :id_cat, id_fornecedor = :id_fornecedor, 
                        dt_recebimento = :dt_recebimento, nr_gmm = :nr_gmm, garantia = :garantia, valor = :valor 
                    WHERE id_equip = :id";
            $stmt = $pdo_ti ->prepare($sql);
            $stmt->execute([
                ':id'             => $dados['id_equip'],
                ':bmp'            => $dados['bmp'],
                ':sn'             => $dados['sn'],
                ':descricao'      => !empty($dados['descricao']) ? $dados['descricao'] : null,
                ':id_cat'         => !empty($dados['id_cat']) ? $dados['id_cat'] : null,
                ':id_fornecedor'  => !empty($dados['id_fornecedor']) ? $dados['id_fornecedor'] : null,
                ':dt_recebimento' => !empty($dados['dt_recebimento']) ? $dados['dt_recebimento'] : null,
                ':nr_gmm'         => !empty($dados['nr_gmm']) ? $dados['nr_gmm'] : null,
                ':garantia'       => !empty($dados['garantia']) ? $dados['garantia'] : null,
                ':valor'          => !empty($dados['valor']) ? $dados['valor'] : null
            ]);
            http_response_code(200);
            echo json_encode(["mensagem" => "Equipamento atualizado com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API equipamentos PUT', 'Não foi possível atualizar o equipamento.');
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
