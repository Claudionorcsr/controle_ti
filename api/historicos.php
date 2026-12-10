<?php
require_once '../config/auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';
require_once '../config/api_errors.php';

$method = $_SERVER['REQUEST_METHOD'];
exigir_acesso_api('historicos', $method);

switch ($method) {
    case 'GET':
        try {
            // Traz também os dados do equipamento e do subdepartamento para a listagem.
            $sql = "SELECT h.*, e.bmp, e.sn, u.nome AS nome 
                    FROM Historico_status h
                    LEFT JOIN Equipamento e ON h.id_equipamento = e.id_equip
                    LEFT JOIN SubDepartamento u ON h.id_subdepart = u.id_subdepart
                    ORDER BY h.data_alter DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API históricos GET', 'Não foi possível carregar o histórico.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_historico']) || empty($dados['id_equipamento']) || empty($dados['status_novo']) || empty($dados['id_subdepart'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID Histórico, Equipamento, Novo Status e Subdepartamento são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Historico_status (id_historico, id_equipamento, status_ant, status_novo, motivo_alter, id_subdepart)
                    VALUES (:id_historico, :id_equipamento, :status_ant, :status_novo, :motivo_alter, :id_subdepart)";
            
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id_historico'  => $dados['id_historico'],
                ':id_equipamento'=> $dados['id_equipamento'],
                ':status_ant'    => !empty($dados['status_ant']) ? $dados['status_ant'] : null,
                ':status_novo'   => $dados['status_novo'],
                ':motivo_alter'  => !empty($dados['motivo_alter']) ? $dados['motivo_alter'] : null,
                ':id_subdepart'   => !empty($dados['id_subdepart']) ? $dados['id_subdepart'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Alteração de status registrada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API históricos POST', 'Não foi possível salvar o histórico.');
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
