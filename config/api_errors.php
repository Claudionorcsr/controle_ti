<?php

function responder_erro_api(Throwable $erro, $contexto, $mensagem)
{
    error_log($contexto . ': ' . $erro->getMessage());
    http_response_code(500);
    echo json_encode(['erro' => $mensagem], JSON_UNESCAPED_UNICODE);
}
