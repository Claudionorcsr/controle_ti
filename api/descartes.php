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
exigir_acesso_api('descartes', $method);

switch ($method) {
    case 'GET':
        try {
            // Consulta para trazer as baixas relacionando com BMP e S/N do equipamento
            $sql = "SELECT d.*, e.bmp, e.sn 
                    FROM Descarte d
                    JOIN Equipamento e ON d.id_equipamento = e.id_equip
                    ORDER BY d.data_descarte DESC";
            $stmt = $pdo_ti->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (\Exception $e) {
            responder_erro_api($e, 'API descartes GET', 'Não foi possível carregar os descartes.');
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (empty($dados['id_descarte']) || empty($dados['id_equipamento']) || empty($dados['data_descarte'])) {
            http_response_code(400);
            echo json_encode(["mensagem" => "ID Descarte, Equipamento e Data de Descarte são obrigatórios."]);
            break;
        }
        
        try {
            $sql = "INSERT INTO Descarte (id_descarte, id_equipamento, data_descarte, tipo_descarte, sanitizacao, destino_descarte, documento) 
                    VALUES (:id_descarte, :id_equipamento, :data_descarte, :tipo_descarte, :sanitizacao, :destino_descarte, :documento)";
            
            $stmt = $pdo_ti->prepare($sql);
            $stmt->execute([
                ':id_descarte'       => $dados['id_descarte'],
                ':id_equipamento'    => $dados['id_equipamento'],
                ':data_descarte'     => $dados['data_descarte'],
                ':tipo_descarte'     => !empty($dados['tipo_descarte']) ? $dados['tipo_descarte'] : null,
                ':sanitizacao'       => !empty($dados['sanitizacao']) ? $dados['sanitizacao'] : null,
                ':destino_descarte'  => !empty($dados['destino_descarte']) ? $dados['destino_descarte'] : null,
                ':documento'         => !empty($dados['documento']) ? $dados['documento'] : null
            ]);
            
            http_response_code(201);
            echo json_encode(["mensagem" => "Baixa por descarte realizada com sucesso!"]);
        } catch (\Exception $e) {
            responder_erro_api($e, 'API descartes POST', 'Não foi possível registrar o descarte.');
        }
        break;

    case 'OPTIONS':
        http_response_code(200);
        break;
}
