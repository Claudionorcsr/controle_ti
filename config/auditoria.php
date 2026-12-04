<?php

function registrar_log_sistema(
    PDO $pdo,
    $usuarioId,
    $nomeGuerra,
    $acao,
    $recurso,
    $resultado,
    $codigoHttp = null,
    $registroId = null
) {
    $sql = "INSERT INTO LogSistema
                (usuario_id, nome_guerra, acao, recurso, registro_id, resultado, codigo_http, ip, user_agent)
            VALUES
                (:usuario_id, :nome_guerra, :acao, :recurso, :registro_id, :resultado, :codigo_http, :ip, :user_agent)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario_id' => $usuarioId !== null ? substr((string) $usuarioId, 0, 32) : null,
        ':nome_guerra' => $nomeGuerra,
        ':acao' => $acao,
        ':recurso' => $recurso,
        ':registro_id' => $registroId !== null ? substr((string) $registroId, 0, 64) : null,
        ':resultado' => $resultado,
        ':codigo_http' => $codigoHttp,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent' => isset($_SERVER['HTTP_USER_AGENT'])
            ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255)
            : null
    ]);
}
