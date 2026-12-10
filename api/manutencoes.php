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
exigir_acesso_api('manutencoes', $method);

switch ($method) {
    case 'GET':
        try {
            // Traz as manutenções com o BMP e S/N do equipamento relacionado
            $sql = "SELECT m.*, e.bmp, e.sn 
                    FROM Manutencao m
                    JOIN Equipamento e ON m.id_equipamento = e.id_equip
                    ORDER BY m.id_manutencao DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API manutenções GET', 'Não foi possível carregar as manutenções.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_manutencao']) || empty($dados['id_equipamento']) || empty($dados['data_recebido'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID de Manutenção, Equipamento e Data de Recebimento são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Manutencao (id_manutencao, id_equipamento, data_recebido, data_devolucao, 
                                            descricao_problema, servico_realizado, acionado_garantia, descricao_acionado) 
                    VALUES (:id_manutencao, :id_equipamento, :data_recebido, :data_devolucao, 
                            :descricao_problema, :servico_realizado, :acionado_garantia, :descricao_acionado)";
            
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id_manutencao'      => $dados['id_manutencao'],
                ':id_equipamento'      => $dados['id_equipamento'],
                ':data_recebido'       => $dados['data_recebido'],
                ':data_devolucao'      => !empty($dados['data_devolucao']) ? $dados['data_devolucao'] : null,
                ':descricao_problema'  => !empty($dados['descricao_problema']) ? $dados['descricao_problema'] : null,
                ':servico_realizado'   => !empty($dados['servico_realizado']) ? $dados['servico_realizado'] : null,
                ':acionado_garantia'   => isset($dados['acionado_garantia']) ? (int)$dados['acionado_garantia'] : 0,
                ':descricao_acionado'  => !empty($dados['descricao_acionado']) ? $dados['descricao_acionado'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Ordem de manutenção registrada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API manutenções POST', 'Não foi possível salvar a manutenção.');
        }
        break;

    case 'PUT':
        $dados = json_decode(file_get_contents("php://input"), true);

        if (empty($dados['id_manutencao']) || empty($dados['id_equipamento']) || empty($dados['data_recebido'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID de Manutenção, Equipamento e Data de Recebimento são obrigatórios."]);
            break;
        }

        try {
            $sql = "UPDATE Manutencao
                    SET id_equipamento = :id_equipamento,
                        data_recebido = :data_recebido,
                        data_devolucao = :data_devolucao,
                        descricao_problema = :descricao_problema,
                        servico_realizado = :servico_realizado,
                        acionado_garantia = :acionado_garantia,
                        descricao_acionado = :descricao_acionado
                    WHERE id_manutencao = :id_manutencao";

            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id_manutencao' => $dados['id_manutencao'],
                ':id_equipamento' => $dados['id_equipamento'],
                ':data_recebido' => $dados['data_recebido'],
                ':data_devolucao' => !empty($dados['data_devolucao']) ? $dados['data_devolucao'] : null,
                ':descricao_problema' => !empty($dados['descricao_problema']) ? $dados['descricao_problema'] : null,
                ':servico_realizado' => !empty($dados['servico_realizado']) ? $dados['servico_realizado'] : null,
                ':acionado_garantia' => isset($dados['acionado_garantia']) ? (int)$dados['acionado_garantia'] : 0,
                ':descricao_acionado' => !empty($dados['descricao_acionado']) ? $dados['descricao_acionado'] : null
            ]);

            echo json_encode(["mensagem" => "Manutenção atualizada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API manutenções PUT', 'Não foi possível atualizar a manutenção.');
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
